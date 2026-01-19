@extends('layouts.app')
@section('title', 'New Transaction')
@section('subtitle', 'Purchase / Sale / Adjust')

@section('content')
@php
  // ✅ safety defaults (avoid undefined)
  $tabs = $tabs ?? ['purchase' => 'Purchase', 'sale' => 'Sale', 'adjust' => 'Adjust'];
  $tab = $tab ?? request('tab','purchase');
  if(!array_key_exists($tab,$tabs)) $tab = 'purchase';

  $purchaseModules = $purchaseModules ?? ['purchase_order','purchase_receive','purchase_return'];
  $saleModules = $saleModules ?? ['sale_order','pos','sale_return'];
  $adjustModules = $adjustModules ?? ['adjust_stock'];

  $moduleList = $moduleList ?? ($tab === 'purchase' ? $purchaseModules : ($tab === 'sale' ? $saleModules : $adjustModules));
  $selectedModule = $selectedModule ?? ($moduleList[0] ?? 'purchase_order');

  // Currency list
  $currencies = $currencies ?? [
    'USD' => 'USD ($)',
    'KHR' => 'KHR (៛)',
    'THB' => 'THB (฿)',
    'VND' => 'VND (₫)',
  ];

  // initial show/hide
  $initialModule = old('module', $selectedModule);
  $showSupplier = in_array($initialModule, $purchaseModules) || $initialModule === 'adjust_stock';
  $showCustomer = in_array($initialModule, $saleModules) || $initialModule === 'adjust_stock';
  $showDirection = $initialModule === 'adjust_stock';

  // If validation fails, old('lines') returns array; otherwise start with 1 line.
  $oldLines = old('lines');
  $lines = (is_array($oldLines) && count($oldLines))
      ? $oldLines
      : [['item_id' => null, 'qty' => 1, 'unit_cost' => null]];
@endphp

<div class="card rounded-[2rem] overflow-hidden">
  <div class="p-6 border-b border-black/10">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-xl font-semibold text-slate-900">Create Transaction</h1>
        <p class="mt-1 text-sm text-slate-600">
          Choose Purchase / Sale / Adjust tab, then select module.
        </p>
      </div>

      <a href="{{ route('transactions.index', ['tab' => $tab]) }}"
         class="rounded-2xl bg-black/[0.03] px-5 py-2.5 text-sm ring-1 ring-black/10 hover:bg-black/[0.06]">
        Back
      </a>
    </div>

    {{-- Tabs --}}
    <div class="mt-5 flex flex-wrap gap-2">
      @foreach($tabs as $key => $label)
        <a href="{{ route('transactions.create', ['tab' => $key]) }}"
           class="rounded-full px-4 py-2 text-sm font-semibold ring-1
            {{ $tab === $key
              ? 'bg-[color:var(--brand)] text-white ring-black/10'
              : 'bg-black/[0.03] text-slate-800 ring-black/10 hover:bg-black/[0.06]' }}">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </div>

  <form method="POST" action="{{ route('transactions.store') }}" class="p-6 space-y-6">
    @csrf

    @if($errors->any())
      <div class="rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 px-4 py-3 text-rose-800">
        <ul class="list-disc ml-5">
          @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

      {{-- Module --}}
      <div>
        <label class="text-sm text-slate-700">Module</label>
        <select id="module" name="module"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
          @foreach($moduleList as $m)
            <option value="{{ $m }}" @selected(old('module', $selectedModule)===$m)>
              {{ str_replace('_',' ', strtoupper($m)) }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Doc No --}}
      <div>
        <label class="text-sm text-slate-700">Document No</label>
        <input name="doc_no" value="{{ old('doc_no') }}" placeholder="Auto generate if empty"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
      </div>

      {{-- Currency --}}
      <div>
        <label class="text-sm text-slate-700">Currency</label>
        <select id="currency" name="currency"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
          @foreach($currencies as $code => $label)
            <option value="{{ $code }}" @selected(old('currency','USD')===$code)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      {{-- Supplier --}}
      <div id="supplierWrap" class="{{ $showSupplier ? '' : 'hidden' }}">
        <label class="text-sm text-slate-700">Vendor / Supplier</label>
        <select name="supplier_id"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
          <option value="">Select vendor</option>
          @foreach($suppliers as $s)
            <option value="{{ $s->id }}" @selected(old('supplier_id')==$s->id)>
              {{ $s->name }} {{ $s->code ? "({$s->code})" : "" }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Customer --}}
      <div id="customerWrap" class="{{ $showCustomer ? '' : 'hidden' }}">
        <label class="text-sm text-slate-700">Customer</label>
        <select name="customer_id"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
          <option value="">Select customer</option>
          @foreach($customers as $c)
            <option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>
              {{ $c->name }} {{ $c->code ? "({$c->code})" : "" }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Adjust direction --}}
      <div id="directionWrap" class="{{ $showDirection ? '' : 'hidden' }}">
        <label class="text-sm text-slate-700">Adjust Direction</label>
        <select name="direction"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
          <option value="in" @selected(old('direction','in')==='in')>IN (Add Stock)</option>
          <option value="out" @selected(old('direction')==='out')>OUT (Remove Stock)</option>
        </select>
      </div>

      {{-- Date --}}
      <div>
        <label class="text-sm text-slate-700">Date</label>
        <input type="datetime-local" name="transacted_at" value="{{ old('transacted_at') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
      </div>

      {{-- Reference --}}
      <div>
        <label class="text-sm text-slate-700">Reference</label>
        <input name="reference" value="{{ old('reference') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
      </div>

      {{-- Memo --}}
      <div class="lg:col-span-3">
        <label class="text-sm text-slate-700">Memo</label>
        <textarea name="note" rows="3"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">{{ old('note') }}</textarea>
      </div>
    </div>

    {{-- Detail (multi-items) --}}
    <div class="rounded-[2rem] bg-white/50 ring-1 ring-black/10 overflow-hidden">
      <div class="px-6 py-4 border-b border-black/10 flex items-center justify-between">
        <div>
          <h3 class="text-sm font-semibold text-slate-900">Transaction Detail</h3>
          <p class="text-xs text-slate-500">
            Add multiple items per transaction.
            <span class="ml-1 font-semibold">(Sale price auto-lock)</span>
          </p>
        </div>

        <button type="button" id="btnAddLine"
          class="rounded-2xl bg-[color:var(--brand)] px-4 py-2 text-xs font-semibold text-white hover:opacity-90">
          + Add Item
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-600">
            <tr class="border-b border-black/10">
              <th class="px-6 py-4 font-semibold">Item</th>
              <th class="px-6 py-4 font-semibold">Qty</th>
              <th class="px-6 py-4 font-semibold">Unit Price / Cost</th>
              <th class="px-6 py-4 font-semibold">Line Total</th>
              <th class="px-6 py-4 font-semibold text-right">Action</th>
            </tr>
          </thead>

          <tbody id="linesBody" class="divide-y divide-black/10">
            @foreach($lines as $idx => $line)
              <tr class="line-row" data-index="{{ $idx }}">
                <td class="px-6 py-4">
                  <select name="lines[{{ $idx }}][item_id]"
                    class="line-item w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
                    @foreach($items as $i)
                      <option value="{{ $i->id }}"
                        data-price="{{ (float)($i->unit_price ?? $i->price ?? $i->cost ?? 0) }}"
                        @selected(($line['item_id'] ?? null) == $i->id)>
                        {{ $i->name }} ({{ $i->sku }}) — stock: {{ $i->qty }}
                      </option>
                    @endforeach
                  </select>
                </td>

                <td class="px-6 py-4">
                  <input type="number" min="1" name="lines[{{ $idx }}][qty]" value="{{ $line['qty'] ?? 1 }}"
                    class="line-qty w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
                </td>

                <td class="px-6 py-4">
                  <input type="number" step="0.01" min="0" name="lines[{{ $idx }}][unit_cost]"
                    value="{{ $line['unit_cost'] ?? '' }}" placeholder="0"
                    class="line-unit w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
                </td>

                <td class="px-6 py-4 font-semibold text-slate-900">
                  <span class="line-total">0.00</span>
                </td>

                <td class="px-6 py-4 text-right">
                  <button type="button"
                    class="btnRemoveLine rounded-2xl bg-rose-500/10 text-rose-700 ring-1 ring-rose-500/20 px-3 py-2 text-xs hover:bg-rose-500/15">
                    Remove
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    {{-- Template row --}}
    <template id="lineRowTemplate">
      <tr class="line-row" data-index="__INDEX__">
        <td class="px-6 py-4">
          <select name="lines[__INDEX__][item_id]"
            class="line-item w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
            @foreach($items as $i)
              <option value="{{ $i->id }}"
                data-price="{{ (float)($i->unit_price ?? $i->price ?? $i->cost ?? 0) }}">
                {{ $i->name }} ({{ $i->sku }}) — stock: {{ $i->qty }}
              </option>
            @endforeach
          </select>
        </td>

        <td class="px-6 py-4">
          <input type="number" min="1" name="lines[__INDEX__][qty]" value="1"
            class="line-qty w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
        </td>

        <td class="px-6 py-4">
          <input type="number" step="0.01" min="0" name="lines[__INDEX__][unit_cost]" value=""
            placeholder="0"
            class="line-unit w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
        </td>

        <td class="px-6 py-4 font-semibold text-slate-900">
          <span class="line-total">0.00</span>
        </td>

        <td class="px-6 py-4 text-right">
          <button type="button"
            class="btnRemoveLine rounded-2xl bg-rose-500/10 text-rose-700 ring-1 ring-rose-500/20 px-3 py-2 text-xs hover:bg-rose-500/15">
            Remove
          </button>
        </td>
      </tr>
    </template>


    {{-- Discount + VAT --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      <div>
        <label class="text-sm text-slate-700">Discount Type</label>
        <select id="discount_type" name="discount_type"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
          <option value="amount" @selected(old('discount_type','amount')==='amount')>Amount</option>
          <option value="percent" @selected(old('discount_type')==='percent')>Percent (%)</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-slate-700">Discount Value</label>
        <input id="discount_value" type="number" step="0.01" min="0" name="discount_value"
          value="{{ old('discount_value') }}" placeholder="0"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
      </div>

      <div>
        <label class="text-sm text-slate-700">VAT %</label>
        <input id="vat_percent" type="number" step="0.01" min="0" name="vat_percent"
          value="{{ old('vat_percent') }}" placeholder="0"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
        <p class="mt-1 text-xs text-slate-500">User can input VAT percent.</p>
      </div>
    </div>

    {{-- Live totals --}}
    <div class="flex justify-end">
      <div class="w-full sm:w-[420px] rounded-[2rem] bg-black/[0.03] ring-1 ring-black/10 p-5">
        <div class="flex items-center justify-between text-sm">
          <span class="text-slate-600">Subtotal</span>
          <span class="font-semibold text-slate-900"><span id="ui_subtotal">0.00</span></span>
        </div>
        <div class="mt-2 flex items-center justify-between text-sm">
          <span class="text-slate-600">Discount</span>
          <span class="font-semibold text-slate-900">- <span id="ui_discount">0.00</span></span>
        </div>
        <div class="mt-2 flex items-center justify-between text-sm">
          <span class="text-slate-600">VAT</span>
          <span class="font-semibold text-slate-900"><span id="ui_vat">0.00</span></span>
        </div>
        <div class="mt-3 pt-3 border-t border-black/10 flex items-center justify-between">
          <span class="text-slate-900 font-semibold">Grand Total</span>
          <span class="text-slate-900 font-bold text-lg"><span id="ui_grand">0.00</span></span>
        </div>
      </div>
    </div>

    <div class="flex items-center justify-end gap-2">
      <a href="{{ route('transactions.index', ['tab' => $tab]) }}"
         class="rounded-2xl bg-black/[0.03] px-5 py-3 text-sm ring-1 ring-black/10 hover:bg-black/[0.06]">
        Cancel
      </a>

      <button class="rounded-2xl bg-[color:var(--brand)] px-6 py-3 text-sm font-semibold text-white hover:opacity-90">
        Save & View
      </button>
    </div>
  </form>
</div>

<script>
  // ---------- helpers ----------
  function n(v){ v = parseFloat(v); return isNaN(v) ? 0 : v; }
  function fmt(v){ return (Math.round(v * 100) / 100).toFixed(2); }

  // ---------- module logic ----------
  const moduleEl = document.getElementById('module');
  const supplierWrap = document.getElementById('supplierWrap');
  const customerWrap = document.getElementById('customerWrap');
  const directionWrap = document.getElementById('directionWrap');

  const purchaseModules = @json($purchaseModules);
  const saleModules = @json($saleModules);

  function isSaleModule(){
    return saleModules.includes(moduleEl.value);
  }

  function refreshByModule(){
    const m = moduleEl.value;
    const isPurchase = purchaseModules.includes(m);
    const isSale = saleModules.includes(m);
    const isAdjust = (m === 'adjust_stock');

    supplierWrap.classList.toggle('hidden', !(isPurchase || isAdjust));
    customerWrap.classList.toggle('hidden', !(isSale || isAdjust));
    directionWrap.classList.toggle('hidden', !isAdjust);

    applyPricingRulesToAllRows();
    calc();
  }
  moduleEl?.addEventListener('change', refreshByModule);

  // ---------- rows add/remove ----------
  const linesBody = document.getElementById('linesBody');
  const btnAddLine = document.getElementById('btnAddLine');
  const tpl = document.getElementById('lineRowTemplate');

  function getNextIndex(){
    const rows = linesBody.querySelectorAll('tr.line-row');
    let max = -1;
    rows.forEach(r=>{
      const idx = parseInt(r.dataset.index || '0', 10);
      if(!isNaN(idx)) max = Math.max(max, idx);
    });
    return max + 1;
  }

  function renumberRows(){
    const rows = linesBody.querySelectorAll('tr.line-row');
    rows.forEach((row, newIndex)=>{
      row.dataset.index = String(newIndex);
      // update all name="lines[OLD][x]"
      row.querySelectorAll('select, input').forEach(el=>{
        const name = el.getAttribute('name');
        if(!name) return;
        el.setAttribute('name', name.replace(/lines\[\d+\]/, `lines[${newIndex}]`));
      });
    });
  }

  function addLine(){
    const idx = getNextIndex();
    const html = tpl.innerHTML.replaceAll('__INDEX__', String(idx));
    const tmp = document.createElement('tbody');
    tmp.innerHTML = html.trim();
    const row = tmp.firstElementChild;
    linesBody.appendChild(row);

    applyPricingRulesToRow(row);
    calc();
  }

  btnAddLine?.addEventListener('click', addLine);

  linesBody.addEventListener('click', (e)=>{
    const btn = e.target.closest('.btnRemoveLine');
    if(!btn) return;

    const rows = linesBody.querySelectorAll('tr.line-row');
    if(rows.length <= 1){
      // keep at least one line
      return;
    }
    btn.closest('tr.line-row')?.remove();
    renumberRows();
    calc();
  });

  // ---------- pricing rules ----------
  function getSelectedItemPrice(selectEl){
    const opt = selectEl?.selectedOptions?.[0];
    return opt ? n(opt.dataset.price) : 0;
  }

  function applyPricingRulesToRow(row){
    if(!row) return;
    const itemEl = row.querySelector('.line-item');
    const unitEl = row.querySelector('.line-unit');

    if(!itemEl || !unitEl) return;

    if(isSaleModule()){
      const p = getSelectedItemPrice(itemEl);
      unitEl.value = p > 0 ? String(p) : '0';
      unitEl.setAttribute('readonly', 'readonly');
      unitEl.setAttribute('tabindex', '-1');
      unitEl.classList.add('opacity-70');
    }else{
      unitEl.removeAttribute('readonly');
      unitEl.removeAttribute('tabindex');
      unitEl.classList.remove('opacity-70');

      // if empty, default to 0 for display
      if((unitEl.value ?? '').toString().trim() === ''){
        unitEl.value = '0';
      }
    }
  }

  function applyPricingRulesToAllRows(){
    linesBody.querySelectorAll('tr.line-row').forEach(row=>{
      applyPricingRulesToRow(row);
    });
  }

  // when item changes, update price for sale module
  linesBody.addEventListener('change', (e)=>{
    const itemEl = e.target.closest('.line-item');
    if(itemEl){
      const row = itemEl.closest('tr.line-row');
      applyPricingRulesToRow(row);
      calc();
    }
  });

  // ---------- discount/vat strip leading zeros ----------
  const discountTypeEl = document.getElementById('discount_type');
  const discountValueEl = document.getElementById('discount_value');
  const vatPercentEl = document.getElementById('vat_percent');

  function stripLeadingZeros(el){
    if(!el) return;
    let v = (el.value ?? '').toString();
    if(v === '') return;
    if(v.startsWith('0.')) return;
    if(/^0+\d+/.test(v)){
      el.value = String(Number(v));
    }
  }

  [discountValueEl, vatPercentEl].forEach(el=>{
    el?.addEventListener('focus', ()=>{ if(el.value === '0') el.value = ''; });
    el?.addEventListener('input', ()=> stripLeadingZeros(el));
    el?.addEventListener('change', ()=> stripLeadingZeros(el));
  });

  // ---------- totals ----------
  const uiSubtotal = document.getElementById('ui_subtotal');
  const uiDiscount = document.getElementById('ui_discount');
  const uiVat = document.getElementById('ui_vat');
  const uiGrand = document.getElementById('ui_grand');

  function calc(){
    let subtotal = 0;

    linesBody.querySelectorAll('tr.line-row').forEach(row=>{
      const qtyEl = row.querySelector('.line-qty');
      const unitEl = row.querySelector('.line-unit');
      const lineTotalEl = row.querySelector('.line-total');

      const qty = Math.max(0, parseInt(qtyEl?.value || '0', 10) || 0);
      const unit = Math.max(0, n(unitEl?.value));

      const lineTotal = qty * unit;
      subtotal += lineTotal;

      if(lineTotalEl) lineTotalEl.textContent = fmt(lineTotal);
    });

    const dType = discountTypeEl.value;
    const dVal = Math.max(0, n(discountValueEl.value));

    let discount = 0;
    if(dType === 'percent'){
      discount = subtotal * (dVal / 100);
    }else{
      discount = dVal;
    }
    discount = Math.min(discount, subtotal);

    const vatPercent = Math.max(0, n(vatPercentEl.value));
    const taxable = Math.max(0, subtotal - discount);
    const vat = taxable * (vatPercent / 100);

    const grand = taxable + vat;

    uiSubtotal.textContent = fmt(subtotal);
    uiDiscount.textContent = fmt(discount);
    uiVat.textContent = fmt(vat);
    uiGrand.textContent = fmt(grand);
  }

  // recalc on any qty/unit typing
  linesBody.addEventListener('input', (e)=>{
    if(e.target.closest('.line-qty') || e.target.closest('.line-unit')) calc();
  });
  [discountTypeEl, discountValueEl, vatPercentEl].forEach(el=>{
    el?.addEventListener('input', calc);
    el?.addEventListener('change', calc);
  });

  // initial
  refreshByModule();
  applyPricingRulesToAllRows();
  calc();
</script>
@endsection