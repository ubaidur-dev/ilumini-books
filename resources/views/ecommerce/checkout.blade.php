@extends('front.include.app')

@section('title', 'Checkout · Ilumini Books')

@section('content')
    @if ($stripeConfigured)
        <script src="https://js.stripe.com/v3/"></script>
    @endif












    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link href="{{ asset('front/ilumini/css/all.min.css') }}" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>





        .site-head a, .foot a { color: inherit; text-decoration: none; }
        .foot a:hover { text-decoration: underline; }

        .ecom-checkout-section { padding-top: clamp(44px, 6vw, 80px) !important; padding-bottom: clamp(56px, 7vw, 96px) !important; }
        .ecom-checkout-wrap { max-width: 1140px; }
        .ecom-checkout-wrap .ecom-heading {
            font-family: var(--display); font-weight: 700; letter-spacing: -.01em;
            font-size: clamp(32px, 3.6vw, 44px); color: var(--ink); margin-bottom: 28px;
        }
        .ecom-checkout-card {
            background: #fff;
            border: none;
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(20, 48, 59, .1);
            padding: 1.75rem;
        }
        .ecom-checkout-card + .ecom-checkout-card { margin-top: 1.25rem; }
        .ecom-checkout-card h5 { font-family: var(--display); font-weight: 600; font-size: 20px; margin-bottom: 1.1rem; color: var(--ink); }
        .ecom-checkout-wrap label.form-label { font-weight: 600; font-size: .9rem; color: var(--ink-soft); font-family: var(--body); }
        .ecom-checkout-wrap .form-control,
        .ecom-checkout-wrap .form-select,
        .ecom-checkout-wrap #card-element {
            border: 2px solid #d8e6e8;
            border-radius: 16px;
            padding: 12px 16px;
            background: #FFFEF6;
            font: 500 15px/1.4 var(--body);
            color: var(--ink);
            box-shadow: none;
        }
        .ecom-checkout-wrap .form-control:focus,
        .ecom-checkout-wrap .form-select:focus { border-color: var(--sky-deep); box-shadow: none; }
        





        .ecom-checkout-wrap .select2-container--bootstrap-5 .select2-selection--single {
            display: flex; align-items: center; min-height: 46px;
            border: 2px solid #d8e6e8; border-radius: 16px; background-color: #FFFEF6;
            padding-top: 0; padding-bottom: 0; padding-left: 16px;
        }
        .ecom-checkout-wrap .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            font: 500 15px/1.4 var(--body); color: var(--ink); padding: 0; width: 100%;
        }
        


        .ecom-checkout-wrap .select2-container--bootstrap-5 .select2-selection--single .select2-selection__placeholder {
            color: #9aa0a6;
        }
        .ecom-checkout-wrap .select2-container--bootstrap-5.select2-container--focus .select2-selection--single,
        .ecom-checkout-wrap .select2-container--bootstrap-5.select2-container--open .select2-selection--single {
            border-color: var(--sky-deep); box-shadow: none;
        }
        .ecom-checkout-wrap .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
            background: var(--sky); color: var(--ink);
        }
        .ecom-pay-btn {
            border: 0; border-radius: 999px; padding: 16px 1rem; width: 100%; margin-top: 1.25rem;
            font: 700 16px var(--body); letter-spacing: .02em; color: var(--ink); background: var(--sky);
            transition: transform .15s ease, background-color .15s ease;
        }
        .ecom-pay-btn:hover:not(:disabled) { background: var(--sky-soft); transform: translateY(-2px); }
        .ecom-pay-btn:disabled { background: #ece9dd; color: #9aa0a6; }
        .ecom-summary-card {
            background: #fff; border-radius: 24px; box-shadow: 0 12px 30px rgba(20, 48, 59, .1);
            padding: 1.75rem; position: sticky; top: 1.5rem;
        }
        .ecom-summary-card h4 { font-family: var(--display); font-weight: 700; font-size: 20px; color: var(--ink); }
        .ecom-summary-row { color: var(--ink-soft); font-size: .95rem; }
        .ecom-summary-total { font-family: var(--display); font-size: 1.4rem; font-weight: 700; color: var(--ink); }
        .ecom-checkout-wrap hr { border-color: #eee; }
        .ecom-gateway-tabs { display: flex; gap: .6rem; margin-bottom: 1.1rem; }
        .ecom-gateway-tab {
            flex: 1; text-align: center; padding: .7rem .75rem; border: 2px solid #d8e6e8;
            border-radius: 999px; cursor: pointer; font-weight: 600; font-size: .9rem; color: var(--ink-soft);
            background: #FFFEF6; transition: all .15s ease;
        }
        .ecom-gateway-tab.active { border-color: var(--sky-deep); background: var(--sky); color: var(--ink); }
        .ecom-checkout-wrap .alert-warning {
            background: var(--chip); border: none; border-radius: 16px; color: var(--ink);
        }
        .ecom-checkout-wrap .text-danger { color: #c2186f !important; }

        
        .site-head { filter: drop-shadow(0 4px 4px rgba(20,48,59,.07)); }
        .site-head::after { content: ""; position: absolute; left: 0; right: 0; top: calc(100% - 1px); height: 16px; pointer-events: none; background: no-repeat center / 100% 100% url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 16' preserveAspectRatio='none'%3E%3Cpath fill='%23FEFDD7' d='M0 0h1440v6c-60 0-120 8-180 8s-120-8-180-8-120 8-180 8-120-8-180-8-120 8-180 8-120-8-180-8-120 8-180 8S60 6 0 6Z'/%3E%3C/svg%3E"); }
        @media (max-width: 640px) { .site-head::after { height: 11px; } }
        .site-head::before { content: ""; position: absolute; left: 0; right: 0; bottom: calc(100% - 1px); height: 8px; pointer-events: none; background: no-repeat center / 100% 100% url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 16' preserveAspectRatio='none'%3E%3Cpath fill='%23FEFDD7' d='M0 16h1440v-6c-90 0-90-6-180-6s-90 6-180 6s-90-6-180-6s-90 6-180 6s-90-6-180-6s-90 6-180 6s-90-6-180-6s-90 6-180 6Z'/%3E%3C/svg%3E"); }
        @media (max-width: 640px) { .site-head::before { height: 6px; } }
    </style>

    <main id="top">
        <section class="section ecom-checkout-section">
            <div class="wrap ecom-checkout-wrap">
                <h1 class="ecom-heading">Checkout</h1>
                <div class="row g-4">
                    <div class="col-lg-7">
                        <form id="payment-form" action="{{ route('checkout.store') }}" method="POST">
                            @csrf

                            <div class="ecom-checkout-card">
                                <h5>Contact &amp; Shipping Address</h5>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="name" class="form-control" required
                                            value="{{ old('name', $authUser->name ?? '') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" required
                                            maxlength="254"
                                            pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}"
                                            title="Enter a valid email address."
                                            autocomplete="email" inputmode="email"
                                            value="{{ old('email', $authUser->email ?? '') }}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Shipping Address</label>
                                    <textarea name="address" class="form-control" rows="3" required
                                        placeholder="Street address, apartment, city, state, ZIP">{{ old('address') }}</textarea>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" id="checkoutPhone" class="form-control" required
                                        inputmode="tel" autocomplete="tel" maxlength="16"
                                        placeholder="+1 202 555 01…"
                                        pattern="\+?[0-9]{7,15}"
                                        title="Enter a valid phone number (digits only, with an optional leading +)."
                                        value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="ecom-checkout-card">
                                <h5>Shipping Details</h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Country</label>
                                        <select class="form-select ecom-select2" name="country_id" id="checkoutCountry" data-placeholder="Country" required>
                                            <option value=""></option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">State</label>
                                        <select class="form-select ecom-select2" name="state_id" id="checkoutState" data-placeholder="State" disabled>
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">City</label>
                                        <select class="form-select ecom-select2" name="city_id" id="checkoutCity" data-placeholder="City" disabled>
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>
                                <div id="shippingError" class="alert alert-warning mt-3 mb-0 d-none small"></div>
                            </div>

                            <div class="ecom-checkout-card">
                                <h5>Payment Method</h5>

                                @if (!$stripeConfigured && !$paypalConfigured)
                                    <div class="alert alert-warning mb-0">
                                        Payment isn't available right now. Please contact the site owner.
                                    </div>
                                @else
                                    @if ($stripeConfigured && $paypalConfigured)
                                        <div class="ecom-gateway-tabs">
                                            <div class="ecom-gateway-tab active" id="tabStripe" data-method="stripe">
                                                <i class="fab fa-cc-stripe"></i> Card
                                            </div>
                                            <div class="ecom-gateway-tab" id="tabPaypal" data-method="paypal">
                                                <i class="fab fa-paypal"></i> PayPal
                                            </div>
                                        </div>
                                    @endif

                                    @if ($stripeConfigured)
                                        <div id="stripePane">
                                            <div id="card-element"></div>
                                            <div id="card-errors" role="alert" class="text-danger mt-2 small"></div>
                                        </div>
                                    @endif

                                    @if ($paypalConfigured)
                                        <div id="paypalPane" style="{{ $stripeConfigured ? 'display:none;' : '' }}">
                                            <div id="paypalNotice" class="text-muted small mb-2">Select a shipping country above to continue.</div>
                                            <div id="paypal-button-container"></div>
                                            <div id="paypal-errors" role="alert" class="text-danger mt-2 small"></div>
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <input type="hidden" name="payment_method" id="payment_method" value="{{ $stripeConfigured ? 'stripe' : 'paypal' }}">
                            <input type="hidden" name="payment_intent_id" id="payment_intent_id">
                            <input type="hidden" name="paypal_order_id" id="paypal_order_id">

                            @if ($stripeConfigured || $paypalConfigured)
                                <button id="submit-button" class="ecom-pay-btn" disabled>
                                    Select a country to continue
                                </button>
                            @endif
                        </form>
                    </div>

                    <div class="col-lg-5">
                        <div class="ecom-summary-card">
                            <h4 class="mb-3">Order Summary</h4>
                            <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                                <span>Subtotal</span>
                                <span id="summarySubtotal">${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                                <span>Shipping</span>
                                <span id="summaryShipping">—</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                                <span>Tax</span>
                                <span id="summaryTax">—</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold">Total</span>
                                <span class="ecom-summary-total" id="summaryTotal">${{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        
        
        
        
        
        
        
        
        (function () {
            var nameInput = document.querySelector('[name="name"]');
            var emailInput = document.querySelector('[name="email"]');
            var acct = window.ILUMINI_USER;
            if (!acct || !acct.email) return;
            var fullName = [acct.first, acct.last].filter(Boolean).join(' ') || acct.email.split('@')[0]
                .replace(/[._-]+/g, ' ')
                .replace(/\b\w/g, function (c) { return c.toUpperCase(); })
                .trim();
            
            
            
            if (nameInput) nameInput.value = fullName;
            if (emailInput) emailInput.value = acct.email;
        })();

        const _stripeConfigured = @json($stripeConfigured);
        const _paypalConfigured = @json($paypalConfigured);

        let stripe, elements, cardElement;
        if (_stripeConfigured) {
            stripe = Stripe("{{ $stripeKey }}");
            elements = stripe.elements();
            cardElement = elements.create('card');
            cardElement.mount('#card-element');
        }

        const _csrf = "{{ csrf_token() }}";
        const _paymentIntentId = "{{ $paymentIntentId }}";
        const _clientSecret = "{{ $clientSecret }}";
        const _statesByCountryUrl = "{{ route('checkout.states-by-country', ':id') }}";
        const _citiesByStateUrl = "{{ route('checkout.cities-by-state', ':id') }}";
        const _paypalClientIdUrl = "{{ route('checkout.paypal.client-id') }}";
        const _paypalOrderUrl = "{{ route('checkout.paypal.order') }}";
        const _paypalCaptureUrl = "{{ route('checkout.paypal.capture') }}";

        let _calculated = false;
        let _activeMethod = _stripeConfigured ? 'stripe' : 'paypal';
        let _paypalButtonsRendered = false;

        function _fmt(n) {
            return '$' + Number(n).toFixed(2);
        }

        function _showShippingError(message) {
            const el = document.getElementById('shippingError');
            el.textContent = message;
            el.classList.remove('d-none');
        }

        function _hideShippingError() {
            document.getElementById('shippingError').classList.add('d-none');
        }

        function _setSubmitEnabled(enabled, label) {
            const btn = document.getElementById('submit-button');
            if (!btn) return;
            btn.disabled = !enabled;
            btn.textContent = label;
        }

        

        function _selectMethod(method) {
            _activeMethod = method;
            document.getElementById('payment_method').value = method;

            const tabStripe = document.getElementById('tabStripe');
            const tabPaypal = document.getElementById('tabPaypal');
            const stripePane = document.getElementById('stripePane');
            const paypalPane = document.getElementById('paypalPane');

            if (tabStripe) tabStripe.classList.toggle('active', method === 'stripe');
            if (tabPaypal) tabPaypal.classList.toggle('active', method === 'paypal');
            if (stripePane) stripePane.style.display = method === 'stripe' ? 'block' : 'none';
            if (paypalPane) paypalPane.style.display = method === 'paypal' ? 'block' : 'none';

            const paypalNotice = document.getElementById('paypalNotice');

            if (method === 'paypal') {
                if (_calculated) {
                    if (paypalNotice) paypalNotice.style.display = 'none';
                    _renderPaypalButtons();
                    const btn = document.getElementById('submit-button');
                    if (btn) btn.style.display = 'none'; 
                } else {
                    if (paypalNotice) paypalNotice.style.display = 'block';
                    const btn = document.getElementById('submit-button');
                    if (btn) btn.style.display = 'none';
                }
            } else {
                const btn = document.getElementById('submit-button');
                if (btn) btn.style.display = '';
                _setSubmitEnabled(_calculated, _calculated ? 'Pay & Place Order' : 'Select a country to continue');
            }
        }

        document.getElementById('tabStripe')?.addEventListener('click', () => _selectMethod('stripe'));
        document.getElementById('tabPaypal')?.addEventListener('click', () => _selectMethod('paypal'));

        

        async function _renderPaypalButtons() {
            if (_paypalButtonsRendered || !_paypalConfigured) return;

            const res = await fetch(_paypalClientIdUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json().catch(() => null);

            if (!res.ok || !data || data.error) {
                document.getElementById('paypal-errors').textContent = (data && data.error) || 'PayPal is unavailable.';
                return;
            }

            await new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = `https://www.paypal.com/sdk/js?client-id=${data.client_id}&currency=USD`;
                s.onload = resolve;
                s.onerror = reject;
                document.head.appendChild(s);
            });

            _paypalButtonsRendered = true;

            paypal.Buttons({
                createOrder: async () => {
                    let r;
                    try {
                        r = await fetch(_paypalOrderUrl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': _csrf, 'Accept': 'application/json' },
                            body: JSON.stringify({}),
                        });
                    } catch (e) {
                        throw new Error('Could not reach the server. Please check your connection and try again.');
                    }

                    
                    
                    
                    
                    
                    
                    
                    if (r.status === 419) {
                        throw new Error('Your session has expired. Please refresh the page and try again.');
                    }

                    const o = await r.json().catch(() => null);

                    if (!r.ok || !o) {
                        throw new Error((o && o.error) || 'Could not start PayPal checkout. Please try again.');
                    }
                    if (o.error) throw new Error(o.error);
                    if (!o.order_id) {
                        throw new Error('Could not start PayPal checkout. Please try again.');
                    }

                    return o.order_id;
                },
                onApprove: async (orderData) => {
                    let r;
                    try {
                        r = await fetch(_paypalCaptureUrl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': _csrf, 'Accept': 'application/json' },
                            body: JSON.stringify({ order_id: orderData.orderID }),
                        });
                    } catch (e) {
                        document.getElementById('paypal-errors').textContent = 'Could not reach the server to confirm payment. Please try again.';
                        return;
                    }

                    if (r.status === 419) {
                        document.getElementById('paypal-errors').textContent = 'Your session has expired. Please refresh the page and try again.';
                        return;
                    }

                    const c = await r.json().catch(() => null);

                    if (c && c.success) {
                        document.getElementById('paypal_order_id').value = orderData.orderID;
                        document.getElementById('payment-form').submit();
                    } else {
                        document.getElementById('paypal-errors').textContent = (c && c.error) || 'Payment was not completed. Please try again.';
                    }
                },
                onCancel: () => {
                    document.getElementById('paypal-errors').textContent = '';
                },
                onError: (err) => {
                    document.getElementById('paypal-errors').textContent = 'PayPal error: ' + ((err && err.message) || 'Please try again.');
                },
            }).render('#paypal-button-container');
        }

        async function _loadStatesInto(selectId, countryId, selectedStateId = null) {
            const select = document.getElementById(selectId);
            if (!countryId) {
                select.innerHTML = '<option value=""></option>';
                select.disabled = true;
                $(select).trigger('change');
                return;
            }
            select.disabled = true;
            select.innerHTML = '<option value="">Loading…</option>';
            $(select).trigger('change');
            const res = await fetch(_statesByCountryUrl.replace(':id', countryId), {
                headers: { 'Accept': 'application/json' },
            });
            const states = await res.json().catch(() => []);
            select.innerHTML = '<option value=""></option>' +
                states.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
            select.disabled = false;
            if (selectedStateId) {
                select.value = selectedStateId;
            }
            $(select).trigger('change');
        }

        async function _loadCitiesInto(selectId, stateId, selectedCityId = null) {
            const select = document.getElementById(selectId);
            if (!stateId) {
                select.innerHTML = '<option value=""></option>';
                select.disabled = true;
                $(select).trigger('change');
                return;
            }
            select.disabled = true;
            select.innerHTML = '<option value="">Loading…</option>';
            $(select).trigger('change');
            const res = await fetch(_citiesByStateUrl.replace(':id', stateId), {
                headers: { 'Accept': 'application/json' },
            });
            const cities = await res.json().catch(() => []);
            select.innerHTML = '<option value=""></option>' +
                cities.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
            select.disabled = false;
            if (selectedCityId) {
                select.value = selectedCityId;
            }
            $(select).trigger('change');
        }

        async function _calculate() {
            const countryId = document.getElementById('checkoutCountry').value;
            if (!countryId) {
                _calculated = false;
                _setSubmitEnabled(false, 'Select a country to continue');
                return;
            }

            _setSubmitEnabled(false, 'Calculating...');
            _hideShippingError();

            const stateId = document.getElementById('checkoutState').value;
            const cityId = document.getElementById('checkoutCity').value;

            const res = await fetch("{{ route('checkout.calculate') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': _csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    country_id: countryId,
                    state_id: stateId || null,
                    city_id: cityId || null,
                    payment_intent_id: _paymentIntentId || null,
                }),
            });

            const data = await res.json().catch(() => null);

            if (!res.ok || !data || data.error) {
                _calculated = false;
                _showShippingError((data && data.error) || 'Failed to calculate shipping. Please try again.');
                _setSubmitEnabled(false, 'Select a country to continue');
                return;
            }

            document.getElementById('summarySubtotal').textContent = _fmt(data.subtotal);
            document.getElementById('summaryShipping').textContent = _fmt(data.shipping);
            document.getElementById('summaryTax').textContent = _fmt(data.tax);
            document.getElementById('summaryTotal').textContent = _fmt(data.total);

            _calculated = true;
            _selectMethod(_activeMethod);
        }

        
        
        document.getElementById('checkoutPhone').addEventListener('input', function () {
            var hasPlus = this.value.trim().charAt(0) === '+';
            var digits = this.value.replace(/\D/g, '').slice(0, 15);
            this.value = (hasPlus ? '+' : '') + digits;
        });

        
        
        
        
        
        $.fn.select2.amd.require(['select2/dropdown/attachBody'], function (AttachBody) {
            AttachBody.prototype._positionDropdown = function () {
                var $dropdown = this.$dropdown;
                $dropdown.removeClass('select2-dropdown--below select2-dropdown--above');
                this.$dropdownContainer.removeClass('select2-dropdown--below select2-dropdown--above');
                $dropdown.addClass('select2-dropdown--below');
                this.$dropdownContainer.addClass('select2-dropdown--below');

                var offset = this.$container.offset();
                offset.top += this.$container.outerHeight(false);

                var css = { left: offset.left, top: offset.top };
                css.width = this.$container.outerWidth(false) + 'px';
                this.$dropdownContainer.css(css);
            };
        });

        
        
        
        $(function () {
            $('.ecom-select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
            });
        });

        $('#checkoutCountry').on('change', async function () {
            const cityEl = document.getElementById('checkoutCity');
            cityEl.innerHTML = '<option value=""></option>';
            cityEl.disabled = true;
            $(cityEl).trigger('change');
            await _loadStatesInto('checkoutState', this.value);
            await _calculate();
        });

        $('#checkoutState').on('change', async function () {
            await _loadCitiesInto('checkoutCity', this.value);
            await _calculate();
        });

        $('#checkoutCity').on('change', _calculate);

        const form = document.getElementById('payment-form');

        form.addEventListener('submit', async (event) => {
            if (_activeMethod !== 'stripe') {
                
                if (!document.getElementById('paypal_order_id').value) {
                    event.preventDefault();
                }
                return;
            }

            event.preventDefault();

            if (!_calculated) {
                _showShippingError('Please select a country first.');
                return;
            }

            _setSubmitEnabled(false, 'Processing...');

            const {
                paymentIntent,
                error
            } = await stripe.confirmCardPayment(_clientSecret, {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: document.querySelector('[name="name"]').value,
                        email: document.querySelector('[name="email"]').value,
                    }
                }
            });

            if (error) {
                const errorElement = document.getElementById('card-errors');
                errorElement.textContent = error.message;
                _setSubmitEnabled(true, 'Pay & Place Order');
            } else {
                if (paymentIntent.status === 'succeeded') {
                    document.getElementById('payment_intent_id').value = paymentIntent.id;
                    form.submit();
                }
            }
        });
    </script>
    @endpush
@endsection
