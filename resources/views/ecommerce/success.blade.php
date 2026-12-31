@extends('front.include.app')

@section('title', 'Order Complete · Ilumini Books')

@section('content')
    <style>
        .ecom-result-section { padding-top: clamp(44px, 6vw, 80px) !important; padding-bottom: clamp(56px, 7vw, 96px) !important; }
        .ecom-result-wrap { max-width: 640px; }
        .ecom-result-card {
            background: #fff; border-radius: 24px; box-shadow: 0 12px 30px rgba(20, 48, 59, .1);
            padding: clamp(32px, 5vw, 56px) clamp(24px, 5vw, 48px); text-align: center;
        }
        .ecom-result-icon { color: var(--sky-deep); margin-bottom: 18px; }
        .ecom-result-icon svg { width: 56px; height: 56px; }
        .ecom-result-card h1 {
            font-family: var(--display); font-weight: 700; letter-spacing: -.01em;
            font-size: clamp(26px, 3vw, 34px); color: var(--ink); margin-bottom: 10px;
        }
        .ecom-result-card p { color: var(--ink-soft); font: 500 16px/1.5 var(--body); margin-bottom: 28px; }

        
        .site-head { filter: drop-shadow(0 4px 4px rgba(20,48,59,.07)); }
        .site-head::after { content: ""; position: absolute; left: 0; right: 0; top: calc(100% - 1px); height: 16px; pointer-events: none; background: no-repeat center / 100% 100% url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 16' preserveAspectRatio='none'%3E%3Cpath fill='%23FEFDD7' d='M0 0h1440v6c-60 0-120 8-180 8s-120-8-180-8-120 8-180 8-120-8-180-8-120 8-180 8-120-8-180-8-120 8-180 8S60 6 0 6Z'/%3E%3C/svg%3E"); }
        @media (max-width: 640px) { .site-head::after { height: 11px; } }
        .site-head::before { content: ""; position: absolute; left: 0; right: 0; bottom: calc(100% - 1px); height: 8px; pointer-events: none; background: no-repeat center / 100% 100% url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 16' preserveAspectRatio='none'%3E%3Cpath fill='%23FEFDD7' d='M0 16h1440v-6c-90 0-90-6-180-6s-90 6-180 6s-90-6-180-6s-90 6-180 6s-90-6-180-6s-90 6-180 6s-90-6-180-6s-90 6-180 6Z'/%3E%3C/svg%3E"); }
        @media (max-width: 640px) { .site-head::before { height: 6px; } }
    </style>

    <main id="top">
        <section class="section ecom-result-section">
            <div class="wrap ecom-result-wrap">
                <div class="ecom-result-card">
                    <span class="ecom-result-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m8.5 12.5 2.5 2.5 5-5"/></svg></span>
                    <h1>Thank You for Your Purchase!</h1>
                    <p>Your payment was successful and your order is being processed.</p>
                    <a href="{{ url('/') }}" class="pill">Continue Shopping</a>
                </div>
            </div>
        </section>
    </main>

    



    <script>
        try { localStorage.removeItem('ilumini-cart-v2'); } catch (e) {}
    </script>
@endsection
