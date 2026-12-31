<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:6px;overflow:hidden;">
                    <tr>
                        <td style="padding:24px 32px;">
                            @if ($audience === 'customer')
                                <h2 style="margin:0 0 8px;">Thanks for your order!</h2>
                                <p style="color:#555;margin:0 0 16px;">
                                    Hi {{ $order->user->name ?? 'there' }}, we've received your order
                                    <strong>{{ $order->order_number }}</strong> and it's being processed.
                                </p>
                            @elseif ($audience === 'admin')
                                <h2 style="margin:0 0 8px;">New Order Received</h2>
                                <p style="color:#555;margin:0 0 16px;">
                                    Order <strong>{{ $order->order_number }}</strong> was just placed
                                    by {{ $order->user->name ?? 'a guest' }}
                                    @if ($order->vendor) for vendor <strong>{{ $order->vendor->name }}</strong> @endif.
                                </p>
                            @else
                                <h2 style="margin:0 0 8px;">You Have a New Order</h2>
                                <p style="color:#555;margin:0 0 16px;">
                                    Hi {{ $order->vendor->name ?? 'there' }}, order
                                    <strong>{{ $order->order_number }}</strong> includes {{ $order->items->count() }}
                                    item(s) from your store.
                                </p>
                            @endif

                            <table role="presentation" width="100%" cellpadding="8" cellspacing="0"
                                   style="border-collapse:collapse;margin-bottom:16px;">
                                <thead>
                                    <tr style="background:#f8f9fa;">
                                        <td style="border:1px solid #e9ecef;font-weight:bold;">Product</td>
                                        <td style="border:1px solid #e9ecef;font-weight:bold;">Qty</td>
                                        <td style="border:1px solid #e9ecef;font-weight:bold;">Price</td>
                                        <td style="border:1px solid #e9ecef;font-weight:bold;">Line Total</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td style="border:1px solid #e9ecef;">{{ $item->product_name }}</td>
                                            <td style="border:1px solid #e9ecef;">{{ $item->quantity }}</td>
                                            <td style="border:1px solid #e9ecef;">${{ number_format($item->price, 2) }}</td>
                                            <td style="border:1px solid #e9ecef;">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <p style="font-size:16px;margin:0 0 16px;">
                                <strong>Order Total: ${{ number_format($order->total_amount, 2) }}</strong>
                            </p>

                            <p style="color:#555;font-size:13px;margin:0;">
                                Shipping to: {{ $order->address }} &bull; Phone: {{ $order->phone }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 32px;background:#f8f9fa;border-top:1px solid #e9ecef;font-size:12px;color:#6c757d;">
                            {{ config('app.name') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
