@extends('admin.layouts.app')
@section('content')
    @php
        
        
        
        $hasEcommerceShipping = view()->exists('ecommerce::partials.settings-shipping-fields');
        $hasPaymentFields = view()->exists('ecommerce::partials.settings-payment-fields');
        
        
        
        
        $hasServicesPaymentFields = !$hasPaymentFields && view()->exists('services::partials.settings-payment-fields');
        $hasMailgunFields = view()->exists('email-marketing::partials.settings-mailgun-fields');
        $hasServicesWebhook = view()->exists('services::partials.settings-webhook-fields');
        $hasThirdPartyTab = $hasPaymentFields || $hasServicesPaymentFields || $hasMailgunFields || $hasServicesWebhook;
    @endphp
    @include('admin.layouts.partials.topbar')

    <div class="card mb-3">
        <div class="card-body">
            <div class="row flex-between-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Website Settings</h5>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data" id="settingsForm">
        @csrf

        <div class="card">
            <div class="card-header bg-light">
                <ul class="nav nav-tabs card-header-tabs" id="settingsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#dashboard"
                            type="button" role="tab" aria-controls="login" aria-selected="false">
                            <i class="fas fa-user-lock me-1"></i> Admin Settings
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer"
                            type="button" role="tab" aria-controls="footer" aria-selected="false">
                            <i class="fas fa-sitemap me-1"></i> Footer
                        </button>
                    </li>
                    @if ($hasThirdPartyTab)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment"
                            type="button" role="tab" aria-controls="payment" aria-selected="false">
                            <i class="fas fa-key me-1"></i> Third Party Credentials
                        </button>
                    </li>
                    @endif
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="logo-tab" data-bs-toggle="tab" data-bs-target="#logo" type="button"
                            role="tab" aria-controls="logo" aria-selected="false">
                            <i class="fas fa-images me-1"></i> Logo Settings
                        </button>
                    </li>
                    @can('view_featuresetting')
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="features-tab" data-bs-toggle="tab" data-bs-target="#features" type="button"
                            role="tab" aria-controls="features" aria-selected="false">
                            <i class="fas fa-puzzle-piece me-1"></i> Feature Settings
                        </button>
                    </li>
                    @endcan
                    @if ($hasEcommerceShipping)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button"
                            role="tab" aria-controls="shipping" aria-selected="false">
                            <i class="fas fa-shipping-fast me-1"></i> Shipping Setting
                        </button>
                    </li>
                    @endif
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="settingsTabsContent">
                    <div class="tab-pane fade show active" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab"
                         tabindex="0">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dashboard Title</label>
                            <input type="text" class="form-control" name="dashboard_title"
                                   value="{{ \App\Models\Setting::getValue('dashboard_title', 'Dashboard') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dashboard Logo</label>
                            <input type="file" class="form-control" name="dashboard_logo" accept="image/*">
                            @php $dashboardLogo = \App\Models\Setting::where('key','dashboard_logo')->first(); @endphp
                            @if ($dashboardLogo && $dashboardLogo->getFirstMediaUrl('logos'))
                                <img src="{{ $dashboardLogo->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2"
                                     style="max-height:80px;">
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sidebar Background Color</label>
                            <div class="d-flex align-items-center gap-3">
                                <input type="color" class="form-control form-control-color" name="sidebar_bg_color"
                                       id="sidebarColorPicker"
                                       value="{{ \App\Models\Setting::getValue('sidebar_bg_color', '#2c7be5') }}">
                                <div id="sidebarColorPreview" class="rounded d-flex align-items-center justify-content-center px-3 py-2"
                                     style="background-color: {{ \App\Models\Setting::getValue('sidebar_bg_color', '#2c7be5') }}; min-width:160px;">
                                    <span style="color:#fff; font-size:0.8rem; font-weight:600;">Sidebar Preview</span>
                                </div>
                                <span class="text-muted fs-11" id="sidebarColorHex">{{ \App\Models\Setting::getValue('sidebar_bg_color', '#2c7be5') }}</span>
                            </div>
                        </div>




                </div>

                    <div class="tab-pane fade" id="footer" role="tabpanel" aria-labelledby="footer-tab" tabindex="0">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Promo Bar Text <span class="text-muted fw-normal">(shown in the bar above the header, site-wide)</span></label>
                            <input type="text" class="form-control" name="promo_bar_text"
                                value="{{ \App\Models\Setting::getValue('promo_bar_text', 'Buy one kids\' book, get one 15% off with code <b>READ15</b>') }}">
                            <div class="form-text">Wrap text in <code>&lt;b&gt;&lt;/b&gt;</code> to highlight it, like the code in the default text.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Instagram URL <span class="text-muted fw-normal">(the "Follow Us" link in the footer and Contact page, site-wide)</span></label>
                            <input type="text" class="form-control" name="instagram_url"
                                value="{{ \App\Models\Setting::getValue('instagram_url', 'https://www.instagram.com/iluminibooks') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Instagram Handle <span class="text-muted fw-normal">(the @ text shown next to that link, site-wide)</span></label>
                            <input type="text" class="form-control" name="instagram_handle"
                                value="{{ \App\Models\Setting::getValue('instagram_handle', '@iluminibooks') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Website Copyright <span class="text-muted fw-normal">(shown in the footer, site-wide)</span></label>
                            <input type="text" class="form-control" name="website_copyright"
                                value="{{ \App\Models\Setting::getValue('website_copyright', 'Copyright © ' . date('Y') . ', Ilumini Books LLC, All Rights Reserved') }}">
                        </div>

                    </div>

                    @if ($hasThirdPartyTab)
                    <div class="tab-pane fade" id="payment" role="tabpanel" aria-labelledby="payment-tab"
                        tabindex="0">

                        
                        @includeIf('ecommerce::partials.settings-payment-fields')

                        

                        @if ($hasServicesPaymentFields)
                            @include('services::partials.settings-payment-fields')
                        @endif

                        
                        @includeIf('email-marketing::partials.settings-mailgun-fields')

                        
                        @includeIf('services::partials.settings-webhook-fields')

                    </div>
                    @endif
                    <div class="tab-pane fade" id="logo" role="tabpanel" aria-labelledby="logo-tab"
                        tabindex="0">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Website Logo</label>
                            <input type="file" class="form-control" name="website_logo" accept="image/*">
                            @php $websiteLogo = \App\Models\Setting::where('key','website_logo')->first(); @endphp
                            @if ($websiteLogo && $websiteLogo->getFirstMediaUrl('logos'))
                                <img src="{{ $websiteLogo->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2"
                                    style="max-height:80px;">
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Favicon</label>
                            <input type="file" class="form-control" name="favicon" accept="image/png,image/x-icon,image/svg+xml,image/webp,image/jpeg">
                            <div class="form-text">Recommended: 32×32 or 64×64 PNG / ICO. Applied to both admin panel and frontend.</div>
                            @php $faviconSetting = \App\Models\Setting::where('key','favicon')->first(); @endphp
                            @if ($faviconSetting && $faviconSetting->getFirstMediaUrl('logos'))
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <img src="{{ $faviconSetting->getFirstMediaUrl('logos') }}"
                                         style="width:32px;height:32px;object-fit:contain;border:1px solid #dee2e6;border-radius:4px;padding:2px;">
                                    <span class="text-muted fs-11">Current favicon</span>
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="tab-pane fade" id="login" role="tabpanel" aria-labelledby="login-tab"
                        tabindex="0">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Login Form Image</label>
                            <input type="file" class="form-control" name="login_image" accept="image/*">
                            @php $loginImage = \App\Models\Setting::where('key','login_image')->first(); @endphp
                            @if ($loginImage && $loginImage->getFirstMediaUrl('logos'))
                                <img src="{{ $loginImage->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2"
                                    style="max-height:80px;">
                            @endif
                        </div>
                    </div>

                    @can('view_featuresetting')
                    <div class="tab-pane fade" id="features" role="tabpanel" aria-labelledby="features-tab" tabindex="0">

                        @role('developer')
                        @if (view()->exists('multivendor::partials.settings-marketplace-fields'))
                        <h6 class="fw-semibold mb-3 text-700">
                            <i class="fas fa-store me-1 text-success"></i> Multi-Vendor Mode
                        </h6>
                        <p class="text-muted small mb-3">
                            When enabled, the admin role is automatically granted subscription package and vendor subscription permissions. Disabling revokes those permissions from admin.
                        </p>
                        <div class="mb-4 d-flex align-items-center gap-3">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="multiVendorMode"
                                    name="multi_vendor_mode" value="on"
                                    {{ \App\Models\Setting::getValue('multi_vendor_mode', 'off') === 'on' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="multiVendorMode">Enable Multi-Vendor Mode</label>
                            </div>
                        </div>

                        @php
                            $monetizationModel = \App\Models\Setting::getValue('vendor_monetization_model', 'package');
                            $commissionType = \App\Models\Setting::getValue('commission_type', 'percentage');
                        @endphp
                        <div id="vendorMonetizationWrapper"
                            style="{{ \App\Models\Setting::getValue('multi_vendor_mode', 'off') === 'on' ? '' : 'display:none;' }}">
                            <label class="form-label fw-semibold d-block">Vendor Monetization Model</label>
                            <p class="text-muted small mb-2">Choose how vendors are charged. Only one model is active at a time.</p>
                            <div class="d-flex gap-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="vendor_monetization_model"
                                        id="modelPackage" value="package"
                                        {{ $monetizationModel === 'package' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="modelPackage">Subscription Packages</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="vendor_monetization_model"
                                        id="modelCommission" value="commission"
                                        {{ $monetizationModel === 'commission' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="modelCommission">Commission / Payout</label>
                                </div>
                            </div>

                            <div id="commissionFieldsWrapper"
                                style="{{ $monetizationModel === 'commission' ? '' : 'display:none;' }}">
                                <label class="form-label fw-semibold d-block">Default Commission Type</label>
                                <div class="d-flex gap-4 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="commission_type"
                                            id="commissionTypePercentage" value="percentage"
                                            {{ $commissionType === 'percentage' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="commissionTypePercentage">Percentage (%)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="commission_type"
                                            id="commissionTypeFixed" value="fixed"
                                            {{ $commissionType === 'fixed' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="commissionTypeFixed">Fixed Price</label>
                                    </div>
                                </div>
                                <div class="mb-4" style="max-width: 260px;">
                                    <label class="form-label fw-semibold" for="commissionRate">
                                        Default Commission <span id="commissionRateUnit">{{ $commissionType === 'fixed' ? '(fixed price)' : '(%)' }}</span>
                                    </label>
                                    <input type="number" class="form-control" id="commissionRate" name="commission_rate"
                                        min="0" {{ $commissionType === 'fixed' ? '' : 'max="100"' }} step="0.01"
                                        value="{{ \App\Models\Setting::getValue('commission_rate', '') }}"
                                        placeholder="{{ $commissionType === 'fixed' ? 'e.g. 5.00' : 'e.g. 10' }}">
                                    <small class="text-muted">Applied to vendors without their own commission rate.</small>
                                </div>

                                <label class="form-label fw-semibold d-block">Payout Gateways</label>
                                <p class="text-muted small mb-2">Uses the Stripe / PayPal credentials configured under Third Party Credentials. Enable one or both — vendors choose between whichever is enabled.</p>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="payout_stripe_enabled" value="on"
                                        id="payoutStripeEnabled"
                                        {{ \App\Models\Setting::getValue('payout_stripe_enabled', 'off') === 'on' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="payoutStripeEnabled">Allow Stripe Connect Payouts</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="payout_paypal_enabled" value="on"
                                        id="payoutPaypalEnabled"
                                        {{ \App\Models\Setting::getValue('payout_paypal_enabled', 'off') === 'on' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="payoutPaypalEnabled">Allow PayPal Payouts</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        @endif
                        @endrole

                        <h6 class="fw-semibold mb-3 text-700">
                            <i class="fas fa-book-reader me-1 text-primary"></i> Subscription Pricing
                        </h6>
                        <p class="text-muted small mb-3">
                            Controls the "4-Book Subscription" deal shown on the Our Books page and the Personalize
                            page's subscription mode (e.g. "4 books · $26.99 each") — change it here once instead of
                            every book's own listed price.
                        </p>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Books per Subscription</label>
                                <input type="number" min="1" class="form-control" name="subscription_book_count"
                                    value="{{ \App\Models\Setting::getValue('subscription_book_count', 4) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Subscription Hardcover Price (each)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" min="0" class="form-control"
                                        name="subscription_hardcover_price"
                                        value="{{ \App\Models\Setting::getValue('subscription_hardcover_price', 26.99) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Subscription Softcover Price (each)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" min="0" class="form-control"
                                        name="subscription_softcover_price"
                                        value="{{ \App\Models\Setting::getValue('subscription_softcover_price', 21.99) }}">
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-semibold mb-3 text-700">
                            <i class="fas fa-shopping-basket me-1 text-primary"></i> Frequently Bought Together
                        </h6>
                        <p class="text-muted small mb-3">
                            When enabled, product detail pages show a "Frequently Bought Together" widget.
                            Recommendations are generated using <strong>Groq AI</strong> with order co-occurrence as context.
                            If AI is unavailable, falls back to pure co-occurrence. Results are cached — no live inference on page load.
                        </p>

                        <div class="mb-4 d-flex align-items-center gap-3">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="fbtEnabled"
                                    name="fbt_enabled" value="on"
                                    {{ \App\Models\Setting::getValue('fbt_enabled', 'off') === 'on' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="fbtEnabled">Enable Frequently Bought Together</label>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-auto">
                                <div class="border rounded p-3 text-center" style="min-width:140px;">
                                    <div class="fs-4 fw-bold text-primary">
                                        {{ \App\Models\Setting::getValue('fbt_pair_count', '—') }}
                                    </div>
                                    <div class="text-muted small">Recommendation Pairs</div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="border rounded p-3 text-center" style="min-width:200px;">
                                    <div class="fs-6 fw-semibold text-700">
                                        {{ us_date(\App\Models\Setting::getValue('fbt_last_generated'), true, 'Never') }}
                                    </div>
                                    <div class="text-muted small">Last Generated</div>
                                </div>
                            </div>
                            <div class="col-auto">
                                @php $fbtMethod = \App\Models\Setting::getValue('fbt_method'); @endphp
                                <div class="border rounded p-3 text-center" style="min-width:160px;">
                                    @if($fbtMethod === 'ai')
                                        <div class="fs-6 fw-semibold text-success">
                                            <i class="fas fa-robot me-1"></i> AI Enhanced
                                        </div>
                                    @elseif($fbtMethod === 'co-occurrence')
                                        <div class="fs-6 fw-semibold text-warning">
                                            <i class="fas fa-project-diagram me-1"></i> Co-occurrence
                                        </div>
                                    @else
                                        <div class="fs-6 fw-semibold text-muted">—</div>
                                    @endif
                                    <div class="text-muted small">Generation Method</div>
                                </div>
                            </div>
                        </div>

                        @can('update_featuresetting')
                        <form action="{{ route('admin.settings.regenerate-recommendations') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm"
                                onclick="return confirm('Regenerate recommendations using AI + order history?')">
                                <i class="fas fa-sync-alt me-1"></i> Regenerate Now
                            </button>
                        </form>
                        <p class="text-muted small mt-2">
                            Uses Groq AI to generate smarter recommendations using order history as context.
                            Falls back to co-occurrence if AI is unavailable.
                        </p>
                        @endcan

                    </div>
                    @endcan

                    @if ($hasEcommerceShipping)
                    <div class="tab-pane fade" id="shipping" role="tabpanel" aria-labelledby="shipping-tab" tabindex="0">
                        @include('ecommerce::partials.settings-shipping-fields')
                    </div>
                    @endif

                </div>
            </div>

            <div class="card-footer bg-light">
                <div class="row justify-content-between align-items-center">
                    <div class="col-md">
                        <h5 class="mb-2 mb-md-0">Save Settings</h5>
                    </div>
                    <div class="col-auto">
                        <button type="reset" class="btn btn-secondary me-2">Reset</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <style>
        .card.border {
            border-color: #e3e6f0 !important;
        }

        [data-bs-theme=light] .card-header.bg-light {
            background-color: #f8f9fc !important;
        }

        .text-danger {
            color: #e63757 !important;
        }

        .disabled-toggle {
            opacity: 0.6;
            cursor: not-allowed !important;
        }

        .disabled-toggle-label {
            color: #6c757d !important;
        }
    </style>

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            
            

            
            const mailgunEnabled = document.getElementById('mailgunEnabled');
            const mailgunFields  = document.getElementById('mailgunFields');
            if (mailgunEnabled) {
                mailgunEnabled.addEventListener('change', function () {
                    mailgunFields.style.display = this.checked ? 'block' : 'none';
                });
            }

            
            const multiVendorMode = document.getElementById('multiVendorMode');
            const vendorMonetizationWrapper = document.getElementById('vendorMonetizationWrapper');
            if (multiVendorMode && vendorMonetizationWrapper) {
                multiVendorMode.addEventListener('change', function () {
                    vendorMonetizationWrapper.style.display = this.checked ? 'block' : 'none';
                });
            }

            const monetizationModelInputs = document.querySelectorAll('input[name="vendor_monetization_model"]');
            const commissionFieldsWrapper = document.getElementById('commissionFieldsWrapper');
            if (monetizationModelInputs.length && commissionFieldsWrapper) {
                monetizationModelInputs.forEach(el => {
                    el.addEventListener('change', function () {
                        commissionFieldsWrapper.style.display = this.value === 'commission' ? 'block' : 'none';
                    });
                });
            }

            const commissionTypeInputs = document.querySelectorAll('input[name="commission_type"]');
            const commissionRateUnit = document.getElementById('commissionRateUnit');
            const commissionRateInput = document.getElementById('commissionRate');
            if (commissionTypeInputs.length && commissionRateUnit && commissionRateInput) {
                commissionTypeInputs.forEach(el => {
                    el.addEventListener('change', function () {
                        if (this.value === 'fixed') {
                            commissionRateUnit.textContent = '(fixed price)';
                            commissionRateInput.removeAttribute('max');
                            commissionRateInput.placeholder = 'e.g. 5.00';
                        } else {
                            commissionRateUnit.textContent = '(%)';
                            commissionRateInput.setAttribute('max', '100');
                            commissionRateInput.placeholder = 'e.g. 10';
                        }
                    });
                });
            }

            
            document.getElementById('settingsForm').addEventListener('submit', function(e) {
                if (mailgunEnabled && mailgunEnabled.checked) {
                    const apiKey    = document.querySelector('[name="mailgun_api_key"]');
                    const domain    = document.querySelector('[name="mailgun_domain"]');
                    const fromEmail = document.querySelector('[name="mailgun_from_email"]');
                    const missing   = [];
                    if (!apiKey?.value.trim())    missing.push('API Key');
                    if (!domain?.value.trim())    missing.push('Domain');
                    if (!fromEmail?.value.trim()) missing.push('From Email');
                    if (missing.length) {
                        e.preventDefault();
                        alert('Mailgun is enabled but the following fields are required:\n• ' + missing.join('\n• '));
                    }
                }
            });

            
            const colorPicker = document.getElementById('sidebarColorPicker');
            const colorPreview = document.getElementById('sidebarColorPreview');
            const colorHex = document.getElementById('sidebarColorHex');

            if (colorPicker) {
                colorPicker.addEventListener('input', function () {
                    const color = this.value;
                    colorPreview.style.backgroundColor = color;
                    colorHex.textContent = color;
                });
            }
        });
    </script>

    


@endsection
