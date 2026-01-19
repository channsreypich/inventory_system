{{-- resources/views/sales/invoice-pdf.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Invoice {{ $sale->so_no ?? '' }}</title>

  <style>
    @page { margin: 26px 26px; }

    body{
      font-family: "Open Sans", DejaVu Sans, sans-serif;
      font-size: 12px;
      color: #0f172a;
      line-height: 1.35;
    }

    :root{
      --brand: #2563EB;
      --brand2:#6D28D9;
      --accent:#10B981;
      --muted:#64748b;
      --line:#e5e7eb;
      --soft:#f8fafc;
    }

    .muted{ color: var(--muted); }
    .small{ font-size: 10px; }
    .h1{ font-size: 18px; font-weight: 900; margin:0; }
    .h2{ font-size: 11px; font-weight: 800; margin:0; letter-spacing:.09em; text-transform:uppercase; }
    .right{ text-align:right; }
    .center{ text-align:center; }

    .band{
      border-radius: 16px;
      padding: 16px;
      background: linear-gradient(135deg, rgba(37,99,235,.14), rgba(109,40,217,.10));
      border: 1px solid rgba(37,99,235,.18);
      margin-bottom: 12px;
    }

    .pill{
      display:inline-block;
      padding: 7px 11px;
      border-radius: 999px;
      background: rgba(37,99,235,.10);
      border: 1px solid rgba(37,99,235,.18);
      font-weight: 900;
      font-size: 11px;
    }

    .badge{
      display:inline-block;
      padding: 5px 9px;
      border-radius: 999px;
      font-size: 10px;
      font-weight: 900;
      border: 1px solid rgba(16,185,129,.22);
      background: rgba(16,185,129,.10);
      color:#065f46;
      letter-spacing:.06em;
      text-transform: uppercase;
    }

    .card{
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 14px;
      background: #fff;
    }

    .card-soft{
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 14px;
      background: var(--soft);
    }

    table{ border-collapse: collapse; width: 100%; }
    .no-border td{ border:none; }

    .tbl{
      border: 1px solid var(--line);
      border-radius: 14px;
      overflow: hidden;
    }
    th, td{ padding: 9px 8px; border-bottom: 1px solid var(--line); }
    th{
      font-size: 10px;
      font-weight: 900;
      letter-spacing: .09em;
      text-transform: uppercase;
      background: linear-gradient(135deg, rgba(37,99,235,.08), rgba(109,40,217,.06));
      border-bottom: 1px solid rgba(37,99,235,.18);
      color:#334155;
      text-align:left;
    }
    td{ font-size: 11px; }
    .alt td{ background: #fbfdff; }

    .totals td{ border:none; padding: 5px 0; }
    .grand{
      font-size: 13px;
      font-weight: 900;
      border-top: 2px solid #0f172a;
      padding-top: 8px !important;
      margin-top: 6px;
      color: var(--brand2);
    }

    .footer{
      position: fixed;
      bottom: 14px;
      left: 26px;
      right: 26px;
      font-size: 10px;
      color: var(--muted);
    }
  </style>
</head>
<body>

  <div class="band">
    <table class="no-border">
      <tr>
        <td style="vertical-align:top;">
          <div class="pill">{{ config('app.name','ChyZa') }}</div>
          <p class="h1" style="margin-top:10px;">Sales Invoice</p>
          <p class="muted" style="margin:4px 0 0 0;">Invoice for Sale Order</p>
        </td>
        <td class="right" style="vertical-align:top; width:280px;">
          <div style="margin-bottom:8px;">
            <span class="badge">{{ strtoupper($sale->status ?? 'N/A') }}</span>
          </div>
          <div class="card" style="display:inline-block; text-align:left; width:260px;">
            <div class="h2">Invoice No</div>
            <div style="font-size:14px; font-weight:900; margin-top:6px; color: var(--brand);">
              {{ $sale->so_no ?? '-' }}
            </div>
            <div class="muted" style="margin-top:8px;">
              Ordered: <b>{{ $sale->ordered_at?->format('Y-m-d H:i') ?? '-' }}</b><br>
              Invoiced: <b>{{ $sale->invoiced_at?->format('Y-m-d H:i') ?? '-' }}</b>
            </div>
          </div>
        </td>
      </tr>
    </table>
  </div>

  <div class="card">
    <table class="no-border">
      <tr>
        <td style="vertical-align:top; width:60%;">
          <p class="h2">Customer</p>
          <p style="margin:8px 0 0 0; font-weight:900; font-size:13px;">
            {{ $sale->customer?->name ?? '—' }}
          </p>
          <p class="muted" style="margin:6px 0 0 0;">
            Phone: <b style="color:#0f172a;">{{ $sale->customer?->phone ?? '—' }}</b><br>
            Email: <b style="color:#0f172a;">{{ $sale->customer?->email ?? '—' }}</b><br>
            Address: <b style="color:#0f172a;">{{ $sale->customer?->address ?? '—' }}</b>
          </p>
        </td>

        <td style="vertical-align:top; width:40%;">
          <p class="h2">Authorized By</p>
          <p style="margin:8px 0 0 0; font-weight:900; font-size:13px;">
            {{ $sale->creator?->name ?? '—' }}
          </p>

          <div class="card-soft" style="margin-top:10px;">
            <table class="no-border">
              <tr>
                <td class="muted" style="padding:3px 0;">Currency</td>
                <td class="right" style="padding:3px 0; font-weight:900; color: var(--brand);">
                  {{ $sale->currency ?? '—' }}
                </td>
              </tr>
              <tr>
                <td class="muted" style="padding:3px 0;">Items</td>
                <td class="right" style="padding:3px 0; font-weight:900;">
                  {{ $sale->lines?->count() ?? 0 }}
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
    </table>
  </div>

  <div style="height:12px;"></div>

  <div class="tbl">
    <table>
      <thead>
        <tr>
          <th style="width:40px;">#</th>
          <th>Item</th>
          <th style="width:110px;">SKU</th>
          <th class="right" style="width:70px;">Qty</th>
          <th class="right" style="width:90px;">Unit Price</th>
          <th class="right" style="width:100px;">Line Total</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sale->lines as $i => $ln)
          <tr class="{{ $i % 2 === 1 ? 'alt' : '' }}">
            <td>{{ $i + 1 }}</td>
            <td style="font-weight:800;">{{ $ln->item?->name ?? '-' }}</td>
            <td class="muted">{{ $ln->item?->sku ?? '-' }}</td>
            <td class="right">{{ (int)$ln->qty }}</td>
            <td class="right">{{ number_format((float)$ln->unit_price, 2) }}</td>
            <td class="right" style="font-weight:900;">
              {{ number_format((float)$ln->line_total, 2) }}
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="muted center" style="padding:18px;">No items.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div style="height:12px;"></div>

  <table class="no-border">
    <tr>
      <td style="width:55%; vertical-align:top;">
        @if(!empty($sale->note))
          <div class="card">
            <p class="h2">Note</p>
            <div style="margin-top:10px; font-size:11px;">
              {!! nl2br(e($sale->note)) !!}
            </div>
          </div>
        @endif
      </td>

      <td style="width:45%; vertical-align:top;">
        <div class="card">
          <p class="h2">Totals</p>

          <table class="totals" style="margin-top:10px;">
            <tr>
              <td class="muted">Subtotal</td>
              <td class="right" style="font-weight:900;">
                {{ $sale->currency }} {{ number_format((float)$sale->subtotal, 2) }}
              </td>
            </tr>

            <tr>
              <td class="muted">Discount</td>
              <td class="right" style="font-weight:900; color:#b91c1c;">
                - {{ $sale->currency }} {{ number_format((float)$sale->discount_amount, 2) }}
              </td>
            </tr>

            <tr>
              <td class="muted">VAT ({{ number_format((float)$sale->vat_percent, 2) }}%)</td>
              <td class="right" style="font-weight:900; color: var(--accent);">
                {{ $sale->currency }} {{ number_format((float)$sale->vat_amount, 2) }}
              </td>
            </tr>

            <tr>
              <td class="grand">Grand Total</td>
              <td class="right grand">
                {{ $sale->currency }} {{ number_format((float)$sale->grand_total, 2) }}
              </td>
            </tr>
          </table>
        </div>
      </td>
    </tr>
  </table>

  <div class="footer">
    Generated on <b>{{ now()->format('Y-m-d H:i') }}</b> • {{ config('app.name','ChyZa') }}
  </div>

</body>
</html>
