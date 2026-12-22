@extends('layouts.main')

@section('title', __('Dashboard'))
@section('page-heading', __('Dashboard overview'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">@lang('Good to see you, :name', ['name' => auth()->user()->name])</h1>
        <p class="text-body-secondary mb-0">@lang("Here is what\'s happening across your platform.")</p>
    </div>
    <x-badge variant="primary" pill class="px-3 py-2"><i class="fa-solid fa-circle me-1 small"></i>@lang('Platform overview')</x-badge>
</div>

<div class="row row-cols-2 row-cols-lg-3 row-cols-xxl-4 g-3">
    @if (class_exists(\Arrocy\Order\OrderServiceProvider::class))
    <div class="col-md-6">
        <x-card class="h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div><div class="text-body-secondary small mb-2">@lang('My orders')</div><div class="display-6 fw-bold">{{ number_format($totalOrders ?? 0) }}</div></div>
                <span class="stat-icon"><i class="fa-solid fa-cart-shopping"></i></span>
            </div>
            <a href="{{ route('profile.index') }}" class="small">@lang('My Account') <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </x-card>
    </div>
    @endif
    @can('admin')
    <div class="col-md-6">
        <x-card class="h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div><div class="text-body-secondary small mb-2">@lang('Total users')</div><div class="display-6 fw-bold">{{ number_format($totalUsers) }}</div></div>
                <span class="stat-icon"><i class="fa-solid fa-users"></i></span>
            </div>
            <a href="{{ route('user.index') }}" class="small">@lang('Manage users') <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </x-card>
    </div>
    @endcan
    @foreach (config('dashboard.cards', []) as $cardView)
        @include($cardView)
    @endforeach
</div>

@can('admin')
<x-card class="mt-3">
    <h2 class="h5 fw-bold">@lang('Grow your platform')</h2>
    <p class="text-body-secondary mb-3">@lang('Manage accounts and customer workspaces from the navigation. Your platform overview updates as your business grows.')</p>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('user.index') }}" class="btn btn-outline-primary"><i class="fa-solid fa-users me-2"></i>@lang('Manage users')</a>
    </div>
</x-card>
@endcan
@endsection
