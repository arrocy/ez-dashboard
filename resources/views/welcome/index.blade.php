@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.landing')

@section('title', 'Arrocy EZ Dashboard | Your workspace, your way')

@section('content')
<nav class="navbar navbar-expand-lg bg-body py-3 border-bottom">
    <div class="container">
        <a class="d-flex align-items-center gap-2 text-decoration-none text-body fw-bold" href="{{ route('welcome') }}">
            <x-avatar :src="setting('company_avatar')" name="Arrocy EZ Dashboard" />
            <span>Arrocy <span class="fw-normal text-body-secondary">EZ Dashboard</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="siteNav">
            <ul class="navbar-nav mx-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#platform">Platform</a></li>
                <li class="nav-item"><a class="nav-link" href="#pricings">Pricings</a></li>
                <li class="nav-item"><a class="nav-link" href="#plugins">Plugins</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to dashboard <i class="fa-solid fa-arrow-right ms-2"></i></a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-link text-body text-decoration-none">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Create account</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="welcome-page">
    <section class="welcome-hero py-5 py-lg-6">
        <div class="container py-4 py-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="welcome-eyebrow"><span class="welcome-eyebrow-dot"></span> A MODULAR ADMIN WORKSPACE</span>
                    <h1 class="display-4 fw-bold lh-sm mt-4 mb-4">Your tools. Your workflow. <span class="welcome-heading-accent">One dashboard.</span></h1>
                    <p class="lead text-body-secondary mb-4">Arrocy EZ Dashboard brings your day-to-day admin into one clear workspace, with optional plugins you can add as your needs grow.</p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a class="btn btn-primary btn-lg" href="{{ route('dashboard') }}">Open dashboard <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        @else
                            <a class="btn btn-primary btn-lg" href="{{ route('register') }}">Get started <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        @endauth
                        <a class="btn btn-outline-secondary btn-lg" href="#plugins">Explore the plugins</a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 mt-4 small text-body-secondary">
                        <span><i class="fa-solid fa-check text-primary me-2"></i>Start with the essentials</span>
                        <span><i class="fa-solid fa-check text-primary me-2"></i>Add features when you need them</span>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="welcome-dashboard" aria-label="Preview of the Arrocy EZ Dashboard admin panel">
                        <aside class="welcome-dashboard-sidebar">
                            <div class="d-flex align-items-center gap-2 mb-5">
                                <span class="welcome-dashboard-mark"><i class="fa-solid fa-cubes-stacked"></i></span>
                                <span class="fw-semibold">Arrocy <span class="fw-normal text-white-50">EZ</span></span>
                            </div>
                            <div class="welcome-sidebar-label">WORKSPACE</div>
                            <div class="welcome-sidebar-link active"><i class="fa-solid fa-chart-pie"></i>Overview</div>
                            <div class="welcome-sidebar-link"><i class="fa-solid fa-users"></i>Users</div>
                            <div class="welcome-sidebar-label mt-4">ADD-ON PACKAGES</div>
                            <div class="welcome-sidebar-link"><i class="fa-brands fa-whatsapp"></i>WhatsApp</div>
                            <div class="welcome-sidebar-link"><i class="fa-solid fa-address-book"></i>Phonebooks</div>
                            <div class="welcome-sidebar-link"><i class="fa-brands fa-openai"></i>AI Bots</div>
                            <div class="welcome-sidebar-link"><i class="fa-solid fa-file-lines"></i>Templates</div>
                        </aside>
                        <div class="welcome-dashboard-content">
                            <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
                                <div>
                                <div class="small text-body-secondary">ADMIN WORKSPACE</div>
                                    <h2 class="h4 fw-bold mb-0 mt-1">Workspace overview</h2>
                                </div>
                                <span class="welcome-admin-avatar">A</span>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-4">
                                    <div class="welcome-stat">
                                        <span class="welcome-stat-icon"><i class="fa-solid fa-users"></i></span>
                                        <div class="small text-body-secondary mt-3">Team members</div>
                                        <div class="h4 fw-bold mb-0">12</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="welcome-stat">
                                        <span class="welcome-stat-icon welcome-stat-icon-purple"><i class="fa-solid fa-puzzle-piece"></i></span>
                                        <div class="small text-body-secondary mt-3">Plugins</div>
                                        <div class="h4 fw-bold mb-0">04 <span class="small fw-normal text-body-secondary">active</span></div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="welcome-stat">
                                        <span class="welcome-stat-icon welcome-stat-icon-green"><i class="fa-solid fa-circle-check"></i></span>
                                        <div class="small text-body-secondary mt-3">System status</div>
                                        <div class="fw-bold">All good</div>
                                    </div>
                                </div>
                            </div>
                            <div class="welcome-plugin-panel">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="fw-semibold">Your plugins</div>
                                    <span class="small text-primary fw-semibold">Manage plugins <i class="fa-solid fa-arrow-right ms-1"></i></span>
                                </div>
                                <div class="welcome-plugin-row">
                                    <span class="welcome-plugin-icon text-success"><i class="fa-brands fa-whatsapp"></i></span>
                                    <span class="flex-grow-1 fw-medium">WhatsApp</span>
                                    <span class="welcome-plugin-status"><span></span>Active</span>
                                </div>
                                <div class="welcome-plugin-row">
                                    <span class="welcome-plugin-icon text-primary"><i class="fa-solid fa-address-book"></i></span>
                                    <span class="flex-grow-1 fw-medium">Phonebooks</span>
                                    <span class="welcome-plugin-status"><span></span>Active</span>
                                </div>
                                <div class="welcome-plugin-row">
                                    <span class="welcome-plugin-icon text-warning"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
                                    <span class="flex-grow-1 fw-medium">AI Bots</span>
                                    <span class="welcome-plugin-status"><span></span>Active</span>
                                </div>
                                <div class="welcome-plugin-row">
                                    <span class="welcome-plugin-icon text-info"><i class="fa-solid fa-file-lines"></i></span>
                                    <span class="flex-grow-1 fw-medium">Templates</span>
                                    <span class="welcome-plugin-status"><span></span>Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="platform" class="py-5 py-lg-6">
        <div class="container py-4">
            <div class="row align-items-end g-4 mb-5">
                <div class="col-lg-7">
                    <span class="welcome-section-label">A BETTER WAY TO ADMIN</span>
                    <h2 class="display-6 fw-bold mt-2 mb-0">Everything connected. Nothing in the way.</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-body-secondary mb-0">A dependable foundation for managing your platform, with the flexibility to make it your own as you grow.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <article class="welcome-feature-card h-100">
                        <span class="welcome-feature-icon"><i class="fa-solid fa-puzzle-piece"></i></span>
                        <h3 class="h5 fw-bold mt-4">Modular by design</h3>
                        <p class="text-body-secondary mb-0">Keep your workspace focused. Add the packages that fit your operation and leave out the ones you don't need.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4">
                    <article class="welcome-feature-card h-100">
                        <span class="welcome-feature-icon welcome-feature-icon-purple"><i class="fa-solid fa-sliders"></i></span>
                        <h3 class="h5 fw-bold mt-4">One familiar control center</h3>
                        <p class="text-body-secondary mb-0">Manage users, settings, and the tools your team relies on from one consistent admin experience.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4">
                    <article class="welcome-feature-card h-100">
                        <span class="welcome-feature-icon welcome-feature-icon-green"><i class="fa-solid fa-arrow-trend-up"></i></span>
                        <h3 class="h5 fw-bold mt-4">Room to grow</h3>
                        <p class="text-body-secondary mb-0">Begin with the core dashboard, then extend your setup with purpose-built add-ons whenever you're ready.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    @if (class_exists(\Arrocy\Tenancy\TenancyServiceProvider::class))
    <section id="tenancy" class="welcome-tenancy py-5 py-lg-6">
        <div class="container py-4">
            <div class="text-center mx-auto mb-5" style="max-width: 44rem">
                <span class="welcome-section-label">MULTI-TENANCY</span>
                <h2 class="display-6 fw-bold mt-2 mb-3">Manage multiple tenants from one main installation.</h2>
                <p class="text-body-secondary mb-0">Arrocy EZ Tenancy is a multi-tenancy plugin that allows you to manage multiple tenants from one laravel application.</p>
                <p class="text-body-secondary mb-0">Each tenant has its own database and can be managed independently.</p>
                <p class="text-body-secondary mb-0">One installation, multiple websites.</p>
            </div>
        </div>
    @endif

    @if (class_exists(\Arrocy\Product\ProductServiceProvider::class))
    <section id="pricings" class="welcome-pricings py-5 py-lg-6">
        <div class="container py-4">
            <div class="text-center mx-auto mb-5" style="max-width: 44rem">
                <span class="welcome-section-label">TRANSPARENT PRICINGS</span>
                <h2 class="display-6 fw-bold mt-2">The pricings that fit your needs.</h2>
                <p class="text-body-secondary mb-0">Choose from our plans to shape a workspace around your team's needs.</p>
            </div>
            <div class="row row-cols-2 row-cols-lg-3 row-cols-xxl-4 g-3">
                @foreach ($products as $product)
                @if (!$product->enabled) @continue @endif
                <div class="col d-flex">
                    <x-card hover class="h-100 w-100">
                        <div class="d-flex flex-column h-100 text-center">
                            <div class="mb-3">
                                <x-avatar :src="$product->avatar" :name="$product->name" size="5rem" class="mx-auto shadow-sm" />
                            </div>
                            <h2 class="h5 fw-bold mb-2">{{ Str::headline($product->name) }}</h2>
                            <span class="badge rounded-pill text-bg-light border text-body-secondary align-self-center mb-3">
                                {{ Str::headline($product->status) }}
                            </span>
                            <div class="mb-3">
                                <p class="small text-body-secondary mb-0">@lang('Price')</p>
                                <p class="h4 fw-bold mb-0">{{ setting('currency_symbol') }}{{ number_format($product->price, 2) }}</p>
                            </div>
                            @foreach (data_get($product->data, 'features', []) as $key => $value)
                                @php
                                if ($product->category === 'tech-support' && $key === 'duration') {
                                    $key = 'Support Duration';
                                }
                                @endphp
                                <li class="list-group-item px-0 d-flex justify-content-between gap-3">
                                    <span>{{ \Illuminate\Support\Str::headline((string) $key) }}</span>
                                    <span class="fw-semibold text-end">{{ is_scalar($value) ? $value : json_encode($value) }}</span>
                                </li>
                            @endforeach
                            <p class="small text-body-secondary mt-2 mb-3">{{ $product->description }}</p>
                            <div class="d-flex justify-content-center mt-auto pt-2">
                                <x-button variant="secondary" outline type="button" class="w-100" disabled="{{ $product->status !== 'in-stock' ? 'disabled' : '' }}" data-bs-toggle="modal" data-bs-target="#newOrderModal-{{ $product->id }}">@lang('Buy Now')</x-button>
                            </div>
                        </div>
                    </x-card>
                </div>

                <x-modal id="newOrderModal-{{ $product->id }}" title="New Order">
                    <form id="new-order-form-{{ $product->id }}" method="POST" action="{{ route('order.checkout') }}" data-submit-animation-form>
                        @csrf
                        <input name="product_id" value="{{ $product->id }}" type="hidden" />
                        <x-select name="paygate_id" label="Payment Gateways" class="mb-3" required>
                            @forelse($paygates as $paygate)
                                <option value="{{ $paygate->id }}">{{ strtoupper($paygate->name) }}</option>
                            @empty
                                <option value="" disabled selected>No payment gateway available</option>
                            @endforelse
                        </x-select>
                        <x-slot:footer>
                            <x-button variant="light" type="button" data-bs-dismiss="modal">@lang('Cancel')</x-button>
                            <x-button variant="dark" type="submit" form="new-order-form-{{ $product->id }}">@lang('Create Order')</x-button>
                        </x-slot:footer>
                    </form>
                </x-modal>
                @endforeach
            </div>
            <div class="submit-animation-overlay d-none" data-submit-animation-overlay aria-hidden="true">
                <div class="text-center text-white p-4" role="status" aria-live="polite" aria-busy="true">
                    <span class="spinner-border mb-3" aria-hidden="true"></span>
                    <p class="fw-semibold mb-0">@lang('Preparing your secure checkout...')</p>
                    <span class="visually-hidden">@lang('Please wait')</span>
                </div>
            </div>
        </div>
    </section>
    @endif

    <section id="plugins" class="welcome-plugins py-5 py-lg-6">
        <div class="container py-4">
            <div class="text-center mx-auto mb-5" style="max-width: 44rem">
                <span class="welcome-section-label">EXTEND YOUR WORKSPACE</span>
                <h2 class="display-6 fw-bold mt-2">The right plugins for the work you do.</h2>
                <p class="text-body-secondary mb-0">Choose from Arrocy add-ons to shape a workspace around your team's needs.</p>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4">
                    <article class="welcome-plugin-card h-100">
                        <span class="welcome-plugin-icon text-success"><i class="fa-brands fa-whatsapp fa-3x"></i></span>
                        <h3 class="h5 fw-bold mt-4">WhatsApp</h3>
                        <p class="text-body-secondary mb-0">Bring WhatsApp tools into your admin workspace with a dedicated add-on.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <article class="welcome-plugin-card h-100">
                        <span class="welcome-plugin-icon text-primary"><i class="fa-solid fa-address-book fa-3x"></i></span>
                        <h3 class="h5 fw-bold mt-4">Phonebooks</h3>
                        <p class="text-body-secondary mb-0">Keep your contact management close to the rest of your team's workflow.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <article class="welcome-plugin-card h-100">
                        <span class="welcome-plugin-icon text-danger"><i class="fa-solid fa-database fa-3x"></i></span>
                        <h3 class="h5 fw-bold mt-4">Adminer</h3>
                        <p class="text-body-secondary mb-0">Manage databases, run queries, and browse tables and records from your workspace.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <article class="welcome-plugin-card h-100">
                        <span class="welcome-plugin-icon text-warning"><i class="fa-solid fa-wand-magic-sparkles fa-3x"></i></span>
                        <h3 class="h5 fw-bold mt-4">AI Bots</h3>
                        <p class="text-body-secondary mb-0">Extend your setup with AI-powered tools for your platform.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <article class="welcome-plugin-card h-100">
                        <span class="welcome-plugin-icon text-info"><i class="fa-solid fa-file-lines fa-3x"></i></span>
                        <h3 class="h5 fw-bold mt-4">Templates</h3>
                        <p class="text-body-secondary mb-0">Add reusable templates to help standardize your team's setup.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <article class="welcome-plugin-card h-100">
                        <span class="welcome-plugin-icon text-secondary"><i class="fa-solid fa-cloud fa-3x"></i></span>
                        <div class="d-flex align-items-center gap-2 mt-4">
                            <h3 class="h5 fw-bold mb-0">SaaS</h3>
                            <span class="badge rounded-pill text-bg-warning">Paid</span>
                        </div>
                        <p class="text-body-secondary mb-0">Create pricing plans, manage customer subscriptions, and track their orders.</p>
                    </article>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <article class="welcome-plugin-card h-100">
                        <span class="welcome-plugin-icon text-success"><i class="fa-solid fa-building-user fa-3x"></i></span>
                        <div class="d-flex align-items-center gap-2 mt-4">
                            <h3 class="h5 fw-bold mb-0">Tenancy</h3>
                            <span class="badge rounded-pill text-bg-warning">Paid</span>
                        </div>
                        <p class="text-body-secondary mb-0">One installation, multiple websites, each with their own database.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section id="workflow" class="py-5 py-lg-6">
        <div class="container py-4">
            <div class="welcome-cta d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                <div>
                    <span class="welcome-section-label">READY WHEN YOU ARE</span>
                    <h2 class="h2 fw-bold mt-2 mb-2">Build the workspace that works for you.</h2>
                    <p class="text-body-secondary mb-0">Start with Arrocy EZ Dashboard and install plugins on your terms.</p>
                </div>
                <div class="d-flex flex-wrap gap-3 flex-shrink-0">
                    @auth
                        <a class="btn btn-primary btn-lg" href="{{ route('dashboard') }}">Go to dashboard <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    @else
                        <a class="btn btn-primary btn-lg" href="{{ route('register') }}">Create your account <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        <a class="btn btn-outline-secondary btn-lg" href="{{ route('login') }}">Sign in</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="welcome-footer py-4 border-top">
    <div class="container d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <a class="d-flex align-items-center gap-2 text-decoration-none text-body fw-bold" href="{{ route('welcome') }}">
            <x-avatar :src="setting('company_avatar')" name="Arrocy EZ Dashboard" />
            <span>Arrocy EZ Dashboard</span>
        </a>
        <span class="small text-body-secondary">&copy; {{ date('Y') }} Arrocy. A flexible admin workspace.</span>
        <div class="d-flex gap-3 small">
            <a class="text-body-secondary text-decoration-none" href="#platform">Platform</a>
            <a class="text-body-secondary text-decoration-none" href="#plugins">Plugins</a>
            @auth
                <a class="text-body-secondary text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a class="text-body-secondary text-decoration-none" href="{{ route('login') }}">Sign in</a>
            @endauth
        </div>
    </div>
</footer>
@endsection
