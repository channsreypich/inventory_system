@extends('layouts.app')

@section('title','New Purchase Order')
@section('subtitle','Stock In + Receipt')

@section('content')
@php($boxed = true)

<div class="card rounded-[2rem] overflow-hidden">
  <div class="p-5 border-b border-black/10 dark:border-white/10">
    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Create Purchase Order</h2>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
      This will increase stock (IN).
    </p>
  </div>

  <form method="POST" action="{{ route('purchases.store') }}" class="p-5 space-y-6">
    @csrf

    @if($errors->any())
      <div class="rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 px-4 py-3 text-rose-800">
        <ul class="list-disc ml-5">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

      <div>
        <label class="text-sm text-slate-700 dark:text-slate-300">Supplier</label>
        <select name="supplier_id" required
          class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none">
          <option value="">-- Select supplier --</option>
          @foreach($suppliers as $s)
            <option value="{{ $s->id }}" @selected(old('supplier_id')==$s->id)>
              {{ $s->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-sm text-slate-700 dark:text-slate-300">Currency</label>
        <select name="currency"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none">
          @foreach($currencies as $k => $v)
            <option value="{{ $k }}" @selected(old('currency','USD')===$k)>
              {{ $v }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-sm text-slate-700 dark:text-slate-300">Ordered At</label>
        <input type="datetime-local" name="ordered_at" value="{{ old('ordered_at') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none">
      </div>

      <div>
        <label class="text-sm text-slate-700 dark:text-slate-300">VAT %</label>
        <input name="vat_percent" type="number" step="0.01" value="{{ old('vat_percent',0) }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none">
      </div>

      <div>
        <label class="text-sm text-slate-700 dark:text-slate-300">Discount Type</label>
        <select name="discount_type"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none">
          <option value="amount" @selected(old('discount_type','amount')==='amount')>Amount</option>
          <option value="percent" @selected(old('discount_type')==='percent')>Percent (%)</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-slate-700 dark:text-slate-300">Discount Value</label>
        <input name="discount_value" type="number" step="0.01" value="{{ old('discount_value',0) }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none">
      </div>

      <div class="md:col-span-3">
        <label class="text-sm text-slate-700 dark:text-slate-300">Note</label>
        <textarea name="note" rows="3"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none">{{ old('note') }}</textarea>
      </div>
    </div>

    <div class="card rounded-[2rem] p-4">
      <div class="flex items-center justify-between mb-3">
        <div class="text-sm font-semibold text-slate-900 dark:text-white">Items</div>
        <button type="button" id="addLine"
          class="rounded-2xl bg-indigo-500 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-400">
          + Add Item
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
            <tr class="border-b border-black/10 dark:border-white/10">
              <th class="px-3 py-3">Item</th>
              <th class="px-3 py-3 w-28">Qty</th>
              <th class="px-3 py-3 w-40">Unit Cost</th>
              <th class="px-3 py-3 w-16"></th>
            </tr>
          </thead>
          <tbody id="linesBody" class="divide-y divide-black/10 dark:divide-white/10"></tbody>
        </table>
      </div>

      <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
        Unit Cost auto-fills from item <b>cost</b> (fallback to <b>price</b>). You can override it.
      </p>
    </div>

    <div class="flex justify-end gap-2">
      <a href="{{ route('purchases.index') }}"
        class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-5 py-3 text-sm ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
        Cancel
      </a>
      <button class="rounded-2xl bg-indigo-500 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-400">
        Save Purchase
      </button>
    </div>
  </form>
</div>
@endsection

@section('scripts')
<script>
  const items = @json($itemsForJs);
  let idx = 0;

  function money(n){ return Number(n || 0).toFixed(2); }

  function autoUnitCostFromOption(opt){
    const cost  = Number(opt.dataset.cost || 0);
    const price = Number(opt.dataset.price || 0);
    return (cost > 0) ? cost : price;
  }

  function lineRow(i) {
    const opts = items.map(it =>
      `<option value="${it.id}" data-cost="${it.cost}" data-price="${it.price}">
        ${it.name} (${it.sku})
      </option>`
    ).join('');

    return `
      <tr>
        <td class="px-3 py-3">
          <select name="lines[${i}][item_id]" required
            class="itemSel w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-3 py-2 ring-1 ring-black/10 dark:ring-white/10">
            ${opts}
          </select>
        </td>

        <td class="px-3 py-3">
          <input name="lines[${i}][qty]" type="number" min="1" value="1"
            class="w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-3 py-2 ring-1 ring-black/10 dark:ring-white/10">
        </td>

        <td class="px-3 py-3">
          <input name="lines[${i}][unit_cost]" type="number" min="0" step="0.01"
            class="unitCost w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-3 py-2 ring-1 ring-black/10 dark:ring-white/10">
        </td>

        <td class="px-3 py-3 text-right">
          <button type="button"
            class="removeLine rounded-xl px-3 py-2 text-xs ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
            <i class="fa-solid fa-trash"></i>
          </button>
        </td>
      </tr>
    `;
  }

  function fillRowUnitCost(tr){
    const sel = tr.querySelector('.itemSel');
    const unitInput = tr.querySelector('.unitCost');
    const opt = sel.options[sel.selectedIndex];

    const suggested = autoUnitCostFromOption(opt);

    // auto-fill only if empty or 0 so user can override manually
    const current = Number(unitInput.value || 0);
    if (!unitInput.value || current === 0) {
      unitInput.value = money(suggested);
    }
  }

  function addLine() {
    document.getElementById('linesBody').insertAdjacentHTML('beforeend', lineRow(idx));
    const tr = document.querySelector('#linesBody tr:last-child');
    idx++;
    fillRowUnitCost(tr);
  }

  document.getElementById('addLine')?.addEventListener('click', addLine);

  document.getElementById('linesBody')?.addEventListener('change', (e) => {
    if (e.target.classList.contains('itemSel')) {
      fillRowUnitCost(e.target.closest('tr'));
    }
  });

  document.getElementById('linesBody')?.addEventListener('click', (e) => {
    if (e.target.closest('.removeLine')) {
      e.target.closest('tr').remove();
    }
  });

  addLine();
</script>
@endsection
