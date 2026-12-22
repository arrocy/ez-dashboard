<?php

namespace App\Http\Controllers;

use App\Models\User;
use Arrocy\Order\Models\Order;
use Arrocy\Order\OrderServiceProvider;
use Arrocy\Paygate\Models\Paygate;
use Arrocy\Product\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if (class_exists(OrderServiceProvider::class)) {
            $orders = Order::with(['paygate', 'product', 'user'])
                ->where('user_id', $user->getAuthIdentifier())
                ->orderBy('created_at', 'desc')
                ->paginate(10);
            $paygates = Paygate::where('enabled', true)->get();
            $products = Product::where('enabled', true)
                ->where('status', 'in-stock')
                ->where('name', '!=', 'free')
                ->get();
        }

        return view('profile.index', [
            'user' => $user,
            'orders' => $orders ?? null,
            'paygates' => $paygates ?? null,
            'products' => $products ?? null,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'phone' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'url:http,https'],
            'timezone' => ['nullable', 'string', 'max:255'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::defaults()];
        }

        $validated = $request->validate($rules);

        $emailChanged = $user->email !== $validated['email'];
        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->fill($validated);
        $user->save();

        if ($emailChanged) {
            set_mailer();
            $user->sendEmailVerificationNotification();

            return redirect()->route('verification.notice')->with('info', __('A fresh verification link has been sent to your email address.'));
        }

        return redirect()->route('profile.index')->with('success', __('Profile updated successfully.'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            (bool) setting('user_delete_account_enabled') && ! $user->hasRole('admin'),
            403,
            __('Account deletion is not available for this account.'),
        );

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
            'confirm_deletion' => ['accepted'],
        ]);

        Auth::logout();

        DB::transaction(function () use ($user) {
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            $user->tokens()->delete(); // if using Sanctum
            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', __('Your account and associated data have been permanently deleted.'));
    }

    public function exportOrder(Request $request): StreamedResponse
    {
        if (! class_exists(OrderServiceProvider::class)) {
            abort(404);
        }

        $orders = Order::where('user_id', $request->user()->getAuthIdentifier())->orderBy('created_at', 'desc')->get();

        return \Helper::csvDownload(
            'orders.csv',
            [
                'id',
                'user_id',
                'paygate_id',
                'product_id',
                'price',
                'currency_code',
                'currency_amount',
                'status',
                'data',
                'created_at',
                'updated_at',
            ],
            $orders->map(static fn (Order $order): array => [
                $order->getKey(),
                $order->user_id,
                $order->paygate_id,
                $order->product_id,
                $order->price,
                $order->currency_code,
                $order->currency_amount,
                $order->status,
                $order->data === null ? null : json_encode($order->data),
                $order->created_at?->toDateTimeString(),
                $order->updated_at?->toDateTimeString(),
            ]),
        );
    }

    public function downloadOrder(Request $request, Order $order): BinaryFileResponse
    {
        if (! class_exists(OrderServiceProvider::class)) {
            abort(404);
        }

        abort_unless(
            $order->user_id === $request->user()->getAuthIdentifier(),
            403,
            __('You are not authorized to download this order.'),
        );
        abort_unless($order->status === 'paid', 403, __('This order has not been paid.'));

        $product = $order->product;
        abort_unless($product !== null, 404, __('The product associated with this order could not be found.'));
        abort_unless($product->data['downloadable'] ?? false, 403, __('This product is not downloadable.'));

        $disk = Storage::disk('local');
        $productDirectory = (string) $product->getKey();
        $latestArchive = null;
        $latestVersion = null;

        foreach ($disk->files($productDirectory) as $archive) {
            if (! preg_match('/^(\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?)(?:\.zip)?$/D', basename($archive), $matches)) {
                continue;
            }

            if ($latestVersion === null || version_compare($matches[1], $latestVersion, '>')) {
                $latestArchive = $archive;
                $latestVersion = $matches[1];
            }
        }

        abort_if($latestArchive === null, 404);

        $productName = Str::slug(preg_replace('/\s*\([^)]*\)/', '', $product->name));

        $temporaryArchive = $productDirectory.'/'.$productName.'-'.$order->getKey().'-'.$latestVersion.'.zip';
        if (! $disk->copy($latestArchive, $temporaryArchive)) {
            throw new \RuntimeException('Unable to prepare the order download archive.');
        }

        return response()
            ->download($disk->path($temporaryArchive), basename($temporaryArchive))
            ->deleteFileAfterSend(true);
    }

    public function destroyOrder(Request $request, Order $order): RedirectResponse
    {
        if (! class_exists(OrderServiceProvider::class)) {
            abort(404);
        }

        if ($order->user_id !== $request->user()->getAuthIdentifier()) {
            abort(403, __('You are not authorized to delete this order.'));
        }

        if ($order->status === 'paid') {
            return back()->with('error', __('Paid orders cannot be deleted.'));
        }

        $order->delete();

        return back()->with('success', __('Order deleted successfully.'));
    }

    public function bulkDeleteOrder(Request $request): RedirectResponse
    {
        if (! class_exists(OrderServiceProvider::class)) {
            abort(404);
        }

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct'],
        ]);

        Order::query()
            ->whereIn('id', $validated['ids'])
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->where('status', '!=', 'paid')
            ->delete();

        return back()->with('success', __('Selected orders have been deleted successfully.'));
    }
}
