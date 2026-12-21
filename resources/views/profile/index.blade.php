@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.main')

@section('title', __('Profile'))
@section('page-heading', __('User Profile'))

@section('content')
@if (class_exists(\Arrocy\Order\OrderServiceProvider::class))
    <x-card class="my-3">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-3">
            <h1 class="h3 fw-bold mb-0">@lang('My Orders')</h1>
            <div class="d-flex flex-wrap gap-2">
                <x-button variant="secondary" outline type="button" data-bs-toggle="modal" data-bs-target="#newOrderModal">
                    <i class="fa-solid fa-basket-shopping me-2"></i>@lang('New Order')
                </x-button>
                <a href="{{ route('profile.order.export') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-file-export me-2"></i>@lang('Export')</a>
            </div>
        </div>

        <form action="{{ route('profile.order.bulk-destroy') }}" method="POST" data-bulk-delete-form>
            @csrf
            @method('DELETE')
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-body-secondary">{{ $orders->total() }} @lang('Orders found')</span>
                <x-button variant="danger" outline size="sm" type="submit" data-bulk-delete-button hidden><i class="fa-solid fa-trash-can me-1"></i>@lang('Bulk Delete')</x-button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width:2.5rem"><input class="form-check-input" type="checkbox" aria-label="Select all rows" data-select-all="input[name='ids[]']"></th>
                            <th scope="col">@lang('ID')</th>
                            <th scope="col">@lang('Product')</th>
                            <th scope="col">@lang('Amount')</th>
                            <th scope="col">@lang('Gateway')</th>
                            <th scope="col">@lang('Status')</th>
                            <th scope="col" class="text-end">@lang('Actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td><input class="form-check-input" type="checkbox" name="ids[]" value="{{ $order->getKey() }}" aria-label="Select row"></td>
                                <td class="text-body-secondary">{{ $order->id }}</td>
                                <td class="text-body-secondary">{{ $order->product->name ?? 'N/A' }}</td>
                                <td class="text-body-secondary">{{ $order->currency_code }}{{ number_format((float) $order->currency_amount, $order->currencyDecimalPlaces()) }}</td>
                                <td class="text-body-secondary">{{ $order->paygate->name ?? 'N/A' }}</td>
                                <td class="text-body-secondary">
                                    <span class="badge bg-{{ $order->status === 'paid' ? 'success' : ($order->status === 'failed' ? 'danger' : 'secondary') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    @if ($order->status === 'paid' && data_get($order?->product?->data, 'downloadable', false) === true)
                                    <a href="{{ route('profile.order.download', $order) }}" class="btn btn-outline-success btn-sm" title="@lang('Download') {{ 'v'.($order->product->data['version'] ?? 'N/A') }}" aria-label="@lang('Download')"><i class="fa-solid fa-download"></i></a>
                                    @endif
                                    @if ($order->status !== 'paid')
                                    @if ($order->paygate?->enabled && $order->paygate?->name !== 'manual')
                                    <x-button variant="primary" outline size="sm" type="submit" form="resume-payment-form-{{ $order->getKey() }}" :title="__('Resume payment')" :aria-label="__('Resume payment')"><i class="fa-solid fa-forward me-1"></i></x-button>
                                    @endif
                                    <x-button variant="danger" outline size="sm" type="button" data-bs-toggle="modal" data-bs-target="#delete-profile-order-modal-{{ $order->getKey() }}" title="Delete order" aria-label="Delete order"><i class="fa-solid fa-trash-can"></i></x-button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="No Orders found" description="Try another search or add a new Order." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 border-top pt-3 mt-2">
                <span class="small text-body-secondary">@lang('Showing') {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} @lang('of') {{ $orders->total() }}</span>
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </form>

        @foreach ($orders as $order)
            @if ($order->status !== 'paid' && $order->paygate?->enabled && $order->paygate?->name !== 'manual')
                <form id="resume-payment-form-{{ $order->getKey() }}" class="d-none" method="POST" action="{{ route('order.payment.resume', $order) }}" data-submit-animation-form>
                    @csrf
                </form>
            @endif
        @endforeach
    </x-card>

    <x-modal id="newOrderModal" title="New Order">
        <form id="new-order-form" method="POST" action="{{ route('order.checkout') }}" data-submit-animation-form>
            @csrf
            <x-select name="product_id" label="Product" class="mb-3">
                @foreach($products as $product)
                @if (strtolower($product->name) === 'free') @continue @endif
                    <option value="{{ $product->id }}"><x-avatar :src="$product->avatar" :name="$product->name" />{{ Str::headline($product->name) }} [{{ setting('currency_symbol') }}{{ number_format($product->price) }}] [{{ json_encode(data_get($product->data, 'features', [])) }}]</option>
                @endforeach
            </x-select>
            <x-select name="paygate_id" label="Payment Gateways" class="mb-3" required>
                @forelse($paygates as $paygate)
                    <option value="{{ $paygate->id }}">{{ strtoupper($paygate->name) }}</option>
                @empty
                    <option value="" disabled selected>No payment gateway available</option>
                @endforelse
            </x-select>
            <x-slot:footer>
                <x-button variant="light" type="button" data-bs-dismiss="modal">@lang('Cancel')</x-button>
                <x-button variant="dark" type="submit" form="new-order-form">@lang('Create Order')</x-button>
            </x-slot:footer>
        </form>
    </x-modal>

    <div class="submit-animation-overlay d-none" data-submit-animation-overlay aria-hidden="true">
        <div class="text-center text-white p-4" role="status" aria-live="polite" aria-busy="true">
            <span class="spinner-border mb-3" aria-hidden="true"></span>
            <p class="fw-semibold mb-0">@lang('Preparing your secure checkout...')</p>
            <span class="visually-hidden">@lang('Please wait')</span>
        </div>
    </div>

    @foreach ($orders as $order)
        @if ($order->status === 'paid') @continue @endif
        <x-modal id="delete-profile-order-modal-{{ $order->getKey() }}" title="Delete Order?">
            <form id="delete-profile-order-form-{{ $order->getKey() }}" method="POST" action="{{ route('profile.order.destroy', $order) }}">
                @csrf
                @method('DELETE')
                @lang('Are you sure you want to delete') <strong>{{ $order->id }}</strong>? @lang('This action cannot be undone.')
            </form>
            <x-slot:footer>
                <x-button variant="light" type="button" data-bs-dismiss="modal">@lang('Cancel')</x-button>
                <x-button variant="danger" type="submit" form="delete-profile-order-form-{{ $order->getKey() }}">@lang('Delete Order')</x-button>
            </x-slot:footer>
        </x-modal>
    @endforeach
@endif

<x-card class="my-3">
    <div class="d-flex align-items-center gap-3">
        <x-avatar :src="$user->avatar" :name="$user->name" size="xl" />
        <div><h2 class="h5 fw-bold mb-1">{{ $user->name }} @lang('Profile')</h2><p class="text-body-secondary mb-0">@lang('Update the name and email address associated with your account.')</p></div>
    </div>
    <form method="POST" action="{{ route('profile.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="row row-cols-md-2 row-cols-xl-3 row-cols-xxl-4 g-3 py-4">
            <x-input name="name" :value="$user->name" icon="fa-solid fa-user" autocomplete="name" required />
            <x-input name="email" type="email" hint="{{ $user->hasVerifiedEmail() ? '' : 'Your email address is not verified.' }}" :value="$user->email" icon="fa-solid fa-envelope" autocomplete="email" required />
            <x-input name="phone" type="tel" :value="$user->phone" icon="fa-solid fa-phone" />
            <x-input name="avatar" :value="$user->avatar" icon="fa-solid fa-image" />
            <x-input name="password" type="password" icon="fa-solid fa-lock" placeholder="{{ __('Leave blank to keep current') }}" />
            <x-input name="password_confirmation" type="password" icon="fa-solid fa-lock" />
            <x-select name="timezone" icon="fa-solid fa-clock">
                @foreach (config('app.timezones') as $key => $value)
                <option value="{{ $key }}" {{ $user->timezone === $key ? 'selected' : '' }}>{{ $value }}</option>
                @endforeach
            </x-select>
        </div>
        <x-button variant="dark" type="submit"><i class="fa-regular fa-floppy-disk me-2"></i>@lang('Save changes')</x-button>
    </form>
</x-card>

@if (! $user->hasRole('admin') && setting('user_delete_account_enabled'))
    <x-card class="my-3 border-danger">
        <div class="d-flex align-items-center gap-2 text-danger mb-3">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <h2 class="h5 fw-bold mb-0">@lang('Delete Account')</h2>
        </div>
        <p class="mb-3">
            @lang('Deleting your account permanently removes your wallet or credit balance, orders and payment history, and other data associated with your account from our database.')
            <strong>@lang('This action cannot be undone, and the data cannot be restored.')</strong>
        </p>
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <x-input name="password" type="password" autocomplete="current-password" required />
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input @error('confirm_deletion') is-invalid @enderror" type="checkbox" name="confirm_deletion" id="confirm-deletion" value="1" required>
                        <label class="form-check-label" for="confirm-deletion">
                            @lang('I understand that this deletion is permanent and cannot be reversed.')
                        </label>
                        @error('confirm_deletion')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <x-button variant="danger" type="submit">
                        <i class="fa-solid fa-trash-can me-2"></i>@lang('Permanently delete my account')
                    </x-button>
                </div>
            </div>
        </form>
    </x-card>
@endif
@endsection
