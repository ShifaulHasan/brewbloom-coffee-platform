<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt {{ $order->order_number }}</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 11px; color: #222; margin: 0; }
        h1 { font-size: 20px; margin: 0 0 2px; }
        .muted { color: #777; }
        .rule { border: 0; border-top: 1px solid #ccc; margin: 12px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; color: #777; padding: 4px 0; border-bottom: 1px solid #ccc; }
        td { padding: 6px 0; vertical-align: top; border-bottom: 1px solid #eee; }
        .right { text-align: right; }
        .total td { font-size: 13px; font-weight: bold; border-bottom: 0; padding-top: 10px; }
        .small { font-size: 9px; }
    </style>
</head>
<body>
    <h1>{{ config('app.name') }}</h1>
    <p class="muted" style="margin: 0;">Receipt</p>

    <hr class="rule">

    <table>
        <tr>
            <td style="border: 0; padding: 0;">
                <strong>Order #{{ $order->order_number }}</strong><br>
                <span class="muted">{{ $order->created_at->format('M j, Y, h:i A') }}</span>
            </td>
            <td class="right" style="border: 0; padding: 0;">
                {{ $order->user->name }}<br>
                <span class="muted">{{ $order->user->email }}</span>
            </td>
        </tr>
    </table>

    <hr class="rule">

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="right">Qty</th>
                <th class="right">Price</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>
                        {{ $item->product_name }}
                        @if ($item->size)
                            <br><span class="muted small">{{ collect([$item->size, $item->milk, $item->sugar_level ? $item->sugar_level . ' sugar' : null])->filter()->implode(', ') }}</span>
                        @endif
                    </td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->unit_price) }}</td>
                    <td class="right">{{ number_format($item->line_total) }}</td>
                </tr>
            @endforeach

            <tr class="total">
                <td colspan="3">Total (BDT)</td>
                <td class="right">{{ number_format($order->total) }}</td>
            </tr>
        </tbody>
    </table>

    <hr class="rule">

    <p>
        Payment: {{ $order->paymentMethodLabel() }},
        <strong>{{ $order->payment_status->value === 'paid' ? 'Paid' : 'To be paid at the counter' }}</strong>
    </p>

    @if ($order->points_earned > 0)
        <p>Loyalty points earned: <strong>{{ $order->points_earned }}</strong></p>
    @endif

    <p class="muted small">
        {{ config('app.name') }} is a demonstration project. This receipt is for a demo order and no real payment was taken.
    </p>
</body>
</html>