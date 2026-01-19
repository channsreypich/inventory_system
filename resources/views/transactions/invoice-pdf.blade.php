{{-- resources/views/transactions/invoice-pdf.blade.php --}}
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#111; }
    .muted { color:#666; font-size: 11px; }
    .row { display:flex; justify-content:space-between; gap:16px; }
    .box { border:1px solid #e5e7eb; border-radius:10px; padding:12px; }
    h1 { margin: 0; font-size: 18px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid #e5e7eb; padding: 8px; }
    th { background: #f9fafb; text-align:left; }
    .right { text-align:right; }
    .totals { width: 320px; margin-left:auto; margin-top: 12px; }
    .totals td { border: none; padding: 6px 0; }
    .totals .line { border-top:1px solid #e5e7eb; padding-top:8px; }
  </style>
</head>
<body>
@php
  $currency = $transaction->currency ?? 'USD';
  $fmt = fn($n) => number_format((float)$n, 2);
@endphp

  <div class="row">
    <div>
      <h1>Invoice</h1>
      <div class="muted">Doc: {{ $transaction->doc_no ?? $transaction->id }}</div>
      <div class="muted">Date: {{ $transaction->transacted_at?->format('Y-m-d H:i') }}</div>
      <div class="muted">Created by: {{ $transaction->creator?->name ?? '-' }}</div>
    </div>

    <div class="box" style="min-width:260px;">
      <div class="muted">Customer</div>
      <div style="font-weight:bold; margin-top:4px;">{{ $transaction->customer?->name ?? '-' }}</div>
      @if(!empty($transaction->reference))
        <div class="muted" style="margin-top:8px;">Reference: {{ $transaction->reference }}</div>
      @endif
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>Item</th>
        <th style="width:70px;">Qty</th>
        <th style="width:110px;">Unit Price</th>
        <th style="width:120px;" class="right">Line Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach($transaction->lines as $line)
        @php
          $qty = (int)($line->qty ?? 0);
          $unit = (float)($line->unit_cost ?? 0);
          $lineTotal = (float)($line->line_total ?? ($qty * $unit));
        @endphp
        <tr>
          <td>
            {{ $line->item?->name ?? '-' }}
            @if(!empty($line->item?->sku))
              <span class="muted">({{ $line->item->sku }})</span>
            @endif
          </td>
          <td>{{ $qty }}</td>
          <td>{{ $fmt($unit) }}</td>
          <td class="right">{{ $fmt($lineTotal) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <table class="totals">
    <tr>
      <td class="muted">Subtotal</td>
      <td class="right"><strong>{{ $fmt($transaction->subtotal ?? 0) }} {{ $currency }}</strong></td>
    </tr>
    <tr>
      <td class="muted">
        Discount
        @if(($transaction->discount_type ?? 'amount') === 'percent')
          ({{ $transaction->discount_value ?? 0 }}%)
        @endif
      </td>
      <td class="right"><strong>- {{ $fmt($transaction->discount_amount ?? 0) }} {{ $currency }}</strong></td>
    </tr>
    <tr>
      <td class="muted">VAT ({{ $transaction->vat_percent ?? 0 }}%)</td>
      <td class="right"><strong>{{ $fmt($transaction->vat_amount ?? 0) }} {{ $currency }}</strong></td>
    </tr>
    <tr>
      <td class="line"><strong>Grand Total</strong></td>
      <td class="right line"><strong>{{ $fmt($transaction->grand_total ?? 0) }} {{ $currency }}</strong></td>
    </tr>
  </table>

  @if(!empty($transaction->note))
    <div class="box" style="margin-top:12px;">
      <div class="muted">Memo</div>
      <div style="margin-top:6px;">{{ $transaction->note }}</div>
    </div>
  @endif
</body>
</html>