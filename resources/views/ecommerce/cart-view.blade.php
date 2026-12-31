@extends('front.include.legacy-app')

@section('content')
    <style>
        .ecom-cart-wrap { max-width: 1140px; }
        .ecom-cart-wrap .ecom-heading { font-weight: 700; letter-spacing: -.01em; }
        .ecom-cart-card {
            background: #fff;
            border: 1px solid rgba(0,0,0,.08);
            border-radius: .75rem;
            box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08);
            overflow: hidden;
        }
        .ecom-cart-card .card-body { padding: 1.5rem; }
        .ecom-item-row { padding: 1rem 0; border-bottom: 1px solid rgba(0,0,0,.06); }
        .ecom-item-row:last-child { border-bottom: 0; }
        .ecom-item-thumb {
            width: 72px; height: 72px; object-fit: cover; border-radius: .5rem;
            border: 1px solid rgba(0,0,0,.08);
        }
        .ecom-qty-input { max-width: 80px; }
        .ecom-remove-link {
            color: #adb5bd; transition: color .15s ease;
        }
        .ecom-remove-link:hover { color: #dc3545; }
        .ecom-summary-card {
            background: #fff;
            border: 1px solid rgba(0,0,0,.08);
            border-radius: .75rem;
            box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08);
            padding: 1.75rem;
        }
        .ecom-summary-card h4 { font-weight: 700; }
        .ecom-summary-row { color: #495057; font-size: .95rem; }
        .ecom-summary-total { font-size: 1.35rem; font-weight: 700; }
        .ecom-checkout-btn {
            border: 0; border-radius: .5rem; padding: .75rem 1rem; font-weight: 600;
        }
    </style>

    <div class="container ecom-cart-wrap my-5">
        <h2 class="mb-4 ecom-heading">Your Shopping Cart</h2>
        @if ($cartItems->isEmpty())
            <div class="alert alert-info mb-0">Your cart is empty. <a href="/">Go Shopping</a></div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="ecom-cart-card">
                        <div class="card-body">
                            @foreach ($cartItems as $item)
                                <div class="ecom-item-row d-flex align-items-center gap-3" data-id="{{ $item->id }}">
                                    <img src="{{ $item->attributes->image ?? asset('images/default.jpg') }}"
                                        class="ecom-item-thumb" alt="Product Image">
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $item->name }}</div>
                                        <small class="text-muted">{{ $item->attributes->details }}</small>
                                    </div>
                                    <input type="number" class="form-control ecom-qty-input qty-input"
                                        value="{{ $item->quantity }}" min="1" data-id="{{ $item->id }}">
                                    <div class="fw-semibold text-end" style="min-width:90px;">
                                        ${{ number_format($item->price * $item->quantity, 2) }}
                                    </div>
                                    <a href="{{ route('cart.remove', $item->id) }}" class="ecom-remove-link" title="Remove">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="ecom-summary-card">
                        <h4 class="mb-3">Summary</h4>
                        <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal ?? $cartTotal, 2) }}</span>
                        </div>
                        @isset($shippingCondition)
                            <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                                <span>Shipping</span>
                                <span>${{ number_format($shippingCondition->getCalculatedValue($subtotal), 2) }}</span>
                            </div>
                        @endisset
                        @isset($taxCondition)
                            <div class="d-flex justify-content-between mb-2 ecom-summary-row">
                                <span>Tax</span>
                                <span>${{ number_format($taxCondition->getCalculatedValue($subtotal), 2) }}</span>
                            </div>
                        @endisset
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-semibold">Total</span>
                            <span class="ecom-summary-total">${{ number_format($cartTotal, 2) }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-dark w-100 ecom-checkout-btn">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
    @push('scripts')
        <script>
            $(document).on('change', '.qty-input', function() {
                let id = $(this).data('id');
                let quantity = $(this).val();

                $.ajax({
                    url: "{{ route('cart.update') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        quantity: quantity
                    },
                    success: function(response) {
                        window.location.reload();
                    }
                });
            });
        </script>
    @endpush
@endsection
