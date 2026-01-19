{{-- resources/views/purchases/receipt-pdf.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Receipt {{ $purchase->po_no ?? '' }}</title>

  <style>
    @page { margin: 26px 26px; }

    /* Use ONLY Open Sans (DomPDF usually can’t load Google Fonts). 
       Add OpenSans *.ttf in: storage/fonts/OpenSans-*.ttf
       then set in config/dompdf.php:
         'options' => ['defaultFont' => 'opensans']
       and map font in config/dompdf.php fonts array.
       If not mapped yet, it will fallback safely.
    */
    body{
      font-family: "Open Sans", DejaVu Sans, sans-serif;
      font-size: 12px;
      color: #0f172a;
      line-height: 1.35;
    }

    /* Palette */
    :root{
      --brand: #6D28D9;     /* purple */
      --brand2:#2563EB;     /* blue */
      --accent:#10B981;     /* green */
      --paper:#ffffff;
      --ink:#0f172a;
      --muted:#64748b;
      --line:#e5e7eb;
      --soft:#f8fafc;
      --soft2:#eef2ff;
    }

    .muted{ color: var(--muted); }
    .small{ font-size: 10px; }
    .h1{ font-size: 18px; font-weight: 800; margin:0; }
    .h2{ font-size: 11px; font-weight: 800; margin:0; letter-spacing:.09em; text-transform:uppercase; }
    .italic{ font-style: italic; }
    .right{ text-align:right; }
    .center{ text-align:center; }

    /* Cards */
    .card{
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 14px;
      background: var(--paper);
    }
    .card-soft{
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 14px;
      background: var(--soft);
    }

    /* Top gradient band */
    .band{
      border-radius: 16px;
      padding: 16px;
      background: linear-gradient(135deg, rgba(109,40,217,.14), rgba(37,99,235,.10));
      border: 1px solid rgba(109,40,217,.18);
      margin-bottom: 12px;
    }

    /* Brand pill */
    .brand-pill{
      display:inline-block;
      padding: 7px 11px;
      border-radius: 999px;
      background: linear-gradient(135deg, rgba(109,40,217,.12), rgba(37,99,235,.10));
      border: 1px solid rgba(109,40,217,.18);
      color: var(--ink);
      font-weight: 800;
      font-size: 11px;
    }

    /* Status badge */
    .badge{
      display:inline-block;
      padding: 5px 9px;
      border-radius: 999px;
      font-size: 10px;
      font-weight: 800;
      border: 1px solid;
      letter-spacing: .06em;
      text-transform: uppercase;
    }
    .badge-received{
      background: rgba(16,185,129,.10);
      color: #065f46;
      border-color: rgba(16,185,129,.22);
    }
    .badge-draft{
      background: rgba(148,163,184,.18);
      color: #334155;
      border-color: rgba(148,163,184,.35);
    }

    /* Layout tables */
    table{ border-collapse: collapse; width: 100%; }
    .no-border td{ border:none; }

    /* Items table */
    .tbl-wrap{
      border: 1px solid var(--line);
      border-radius: 14px;
      overflow: hidden;
    }
    th, td{ padding: 9px 8px; border-bottom: 1px solid var(--line); }
    th{
      font-size: 10px;
      color: #334155;
      font-weight: 800;
      letter-spacing: .09em;
      text-transform: uppercase;
      background: linear-gradient(135deg, rgba(109,40,217,.08), rgba(37,99,235,.06));
      border-bottom: 1px solid rgba(109,40,217,.18);
    }
    td{ font-size: 11px; }
    .row-alt td{ background: #fbfdff; }

    /* Totals */
    .totals td{ border:none; padding: 5px 0; }
    .grand{
      font-size: 13px;
      font-weight: 900;
      border-top: 2px solid #0f172a;
      padding-top: 8px !important;
      margin-top: 6px;
    }

    /* Note */
    .note{
      margin-top: 10px;
      border-top: 1px dashed #cbd5e1;
      padding-top: 10px;
      font-size: 11px;
      color: #0f172a;
    }

    /* Footer */
    .footer{
      position: fixed;
      bottom: 14px;
      left: 26px;
      right: 26px;
      font-size: 10px;
      color: var(--muted);
    }

    /* Signature */
    .sig{
      margin-top: 12px;
      border-top: 1px dashed #cbd5e1;
      padding-top: 10px;
    }
    .sigline{
      border-top: 1px solid #94a3b8;
      margin-top: 24px;
    }
  </style>
</head>
<body>

  {{-- TOP BAND --}}
  <div class="band">
    <table class="no-border" style="width:100%;">
      <tr>
        <td style="vertical-align:top;">
          <div class="brand-pill">{{ config('app.name', 'ChyZa') }}</div>
          <p class="h1" style="margin-top:10px;">Goods Receipt</p>
          <p class="muted" style="margin:4px 0 0 0;">
            Receipt for Purchase Order <span class="italic">({{ $purchase->po_no ?? '-' }})</span>
          </p>
        </td>

        <td class="right" style="vertical-align:top; width: 280px;">
          @php($st = $purchase->status ?? '')
          <div style="margin-bottom:8px;">
            <span class="badge {{ $st === 'received' ? 'badge-received' : 'badge-draft' }}">
              {{ strtoupper($st ?: 'N/A') }}
            </span>
          </div>

          <div class="card" style="display:inline-block; text-align:left; width: 260px;">
            <div class="h2">Receipt No</div>
            <div style="font-size:14px; font-weight:900; margin-top:6px; color: var(--brand);">
              {{ $purchase->po_no ?? '-' }}
            </div>
            <div class="muted" style="margin-top:8px;">
              Ordered: <b>{{ $purchase->ordered_at?->format('Y-m-d H:i') ?? '-' }}</b><br>
              Received: <b>{{ $purchase->received_at?->format('Y-m-d H:i') ?? '-' }}</b>
            </div>
          </div>
        </td>
      </tr>
    </table>
  </div>

  {{-- PARTIES --}}
  <div class="card">
    <table class="no-border" style="width:100%;">
      <tr>
        <td style="vertical-align:top; width:60%;">
          <p class="h2">Supplier</p>
          <p style="margin:8px 0 0 0; font-weight:900; font-size:13px; color:#111827;">
            {{ $purchase->supplier?->name ?? '—' }}
          </p>
          <p class="muted" style="margin:6px 0 0 0;">
            Phone: <b style="color:#0f172a;">{{ $purchase->supplier?->phone ?? '—' }}</b><br>
            Email: <b style="color:#0f172a;">{{ $purchase->supplier?->email ?? '—' }}</b><br>
            Address: <b style="color:#0f172a;">{{ $purchase->supplier?->address ?? '—' }}</b>
          </p>
        </td>

        <td style="vertical-align:top; width:40%;">
          <p class="h2">Authorized By</p>
          <p style="margin:8px 0 0 0; font-weight:900; font-size:13px;">
            {{ $purchase->creator?->name ?? '—' }}
          </p>

          <div class="card-soft" style="margin-top:10px;">
            <table class="no-border" style="width:100%;">
              <tr>
                <td class="muted" style="padding:3px 0;">Currency</td>
                <td class="right" style="padding:3px 0; font-weight:900; color: var(--brand2);">
                  {{ $purchase->currency ?? '—' }}
                </td>
              </tr>
              <tr>
                <td class="muted" style="padding:3px 0;">Items</td>
                <td class="right" style="padding:3px 0; font-weight:900;">
                  {{ $purchase->lines?->count() ?? 0 }}
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
    </table>
  </div>

  {{-- ITEMS TABLE --}}
  <div style="height:12px;"></div>

  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th style="width:40px;">#</th>
          <th>Item</th>
          <th style="width:110px;">SKU</th>
          <th class="right" style="width:70px;">Qty</th>
          <th class="right" style="width:90px;">Unit Cost</th>
          <th class="right" style="width:100px;">Line Total</th>
        </tr>
      </thead>
      <tbody>
        @forelse($purchase->lines as $i => $ln)
          <tr class="{{ $i % 2 === 1 ? 'row-alt' : '' }}">
            <td>{{ $i + 1 }}</td>
            <td style="font-weight:800;">
              {{ $ln->item?->name ?? '-' }}
            </td>
            <td class="muted">{{ $ln->item?->sku ?? '-' }}</td>
            <td class="right">{{ (int)$ln->qty }}</td>
            <td class="right">{{ number_format((float)$ln->unit_cost, 2) }}</td>
            <td class="right" style="font-weight:900; color:#111827;">
              {{ number_format((float)$ln->line_total, 2) }}
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="muted center" style="padding:18px;">
              No items.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- TOTALS + NOTE --}}
  <div style="height:12px;"></div>

  <table class="no-border" style="width:100%;">
    <tr>
      <td style="width:55%; vertical-align:top;">
        @if(!empty($purchase->note))
          <div class="card">
            <p class="h2">Note</p>
            <div class="note">
              {!! nl2br(e($purchase->note)) !!}
            </div>
          </div>
        @endif

        <div class="card" style="margin-top:12px;">
          <p class="h2">Signatures</p>
          <table class="no-border" style="margin-top:8px;">
            <tr>
              <td style="width:50%; padding-right:12px; vertical-align:top;">
                <div class="muted small">Received by</div>
                <div class="sigline"></div>
              </td>
              <td style="width:50%; padding-left:12px; vertical-align:top;">
                <div class="muted small">Approved by</div>
                <div class="sigline"></div>
              </td>
            </tr>
          </table>
          <div class="muted small" style="margin-top:8px;">
            Tip: Sign and stamp for official record.
          </div>
        </div>
      </td>

      <td style="width:45%; vertical-align:top;">
        <div class="card">
          <p class="h2">Totals</p>

          <table class="totals" style="margin-top:10px; width:100%;">
            <tr>
              <td class="muted">Subtotal</td>
              <td class="right" style="font-weight:900;">
                {{ $purchase->currency }} {{ number_format((float)$purchase->subtotal, 2) }}
              </td>
            </tr>

            <tr>
              <td class="muted">
                Discount
                @if(($purchase->discount_type ?? null) === 'percent')
                  ({{ number_format((float)$purchase->discount_value, 2) }}%)
                @endif
              </td>
              <td class="right" style="font-weight:900; color:#b91c1c;">
                - {{ $purchase->currency }} {{ number_format((float)$purchase->discount_amount, 2) }}
              </td>
            </tr>

            <tr>
              <td class="muted">
                VAT ({{ number_format((float)$purchase->vat_percent, 2) }}%)
              </td>
              <td class="right" style="font-weight:900; color: var(--accent);">
                {{ $purchase->currency }} {{ number_format((float)$purchase->vat_amount, 2) }}
              </td>
            </tr>

            <tr>
              <td class="grand">Grand Total</td>
              <td class="right grand" style="color: var(--brand);">
                {{ $purchase->currency }} {{ number_format((float)$purchase->grand_total, 2) }}
              </td>
            </tr>
          </table>

          <div class="card-soft" style="margin-top:10px;">
            <div class="muted small">
              Thank you for your business.
            </div>
          </div>
        </div>
      </td>
    </tr>
  </table>

  <div class="footer">
    Generated on <b>{{ now()->format('Y-m-d H:i') }}</b>
    <span style="opacity:.5;">•</span>
    {{ config('app.name', 'ChyZa') }}
  </div>

</body>
</html>
