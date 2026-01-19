@extends('layouts.app')

@section('title','New Sale')
@section('subtitle','Stock Out + Invoice')

@section('content')
@php($boxed = true)

<div class="card rounded-[2rem] overflow-hidden">

    {{-- Header --}}
    <div class="p-6 border-b border-black/10 dark:border-white/10">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
            Create Sale
        </h2>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
            This will reduce stock after invoicing.
        </p>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('sales.store') }}" class="p-6 space-y-6">
        @csrf

        {{-- Errors --}}
        @if($errors->any())
            <div class="rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 px-4 py-3 text-rose-800">
                <ul class="list-disc ml-5 space-y-1">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Main Fields --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            {{-- Customer --}}
            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    Customer
                </label>
                <select name="customer_id" required
                    class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3
                           ring-1 ring-black/10 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
                    <option value="">— Select customer —</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>
                            {{ $c->name }} ({{ $c->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Currency --}}
            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    Currency
                </label>
                <select name="currency"
                    class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3
                           ring-1 ring-black/10 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
                    @foreach($currencies as $k => $v)
                        <option value="{{ $k }}" @selected(old('currency','USD')===$k)>
                            {{ $v }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Ordered At --}}
            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    Ordered At
                </label>
                <input type="datetime-local" name="ordered_at"
                    value="{{ old('ordered_at') }}"
                    class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3
                           ring-1 ring-black/10 dark:ring-white/10
                           focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
            </div>

            {{-- VAT --}}
            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    VAT %
                </label>
                <input type="number" step="0.01" name="vat_percent"
                    value="{{ old('vat_percent',0) }}"
                    class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3
                           ring-1 ring-black/10 dark:ring-white/10">
            </div>

            {{-- Discount Type --}}
            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    Discount Type
                </label>
                <select name="discount_type"
                    class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3
                           ring-1 ring-black/10 dark:ring-white/10">
                    <option value="amount">Amount</option>
                    <option value="percent">Percent (%)</option>
                </select>
            </div>

            {{-- Discount Value --}}
            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    Discount Value
                </label>
                <input type="number" step="0.01" name="discount_value"
                    value="{{ old('discount_value',0) }}"
                    class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3
                           ring-1 ring-black/10 dark:ring-white/10">
            </div>

            {{-- Note --}}
            <div class="md:col-span-3">
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    Note
                </label>
                <textarea name="note" rows="3"
                    class="mt-1 w-full rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-3
                           ring-1 ring-black/10 dark:ring-white/10">{{ old('note') }}</textarea>
            </div>
        </div>

        {{-- Items --}}
        <div class="card rounded-[2rem] p-5">
            <div class="flex items-center justify-between mb-4">
                <div class="font-semibold text-slate-900 dark:text-white">
                    Items
                </div>
                <button type="button" id="addLine"
                    class="rounded-2xl bg-indigo-500 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-400">
                    + Add Item
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-xs uppercase text-slate-500">
                        <tr class="border-b border-black/10 dark:border-white/10">
                            <th class="px-3 py-3">Item</th>
                            <th class="px-3 py-3 w-28">Qty</th>
                            <th class="px-3 py-3 w-36">Unit Price</th>
                            <th class="px-3 py-3 w-12"></th>
                        </tr>
                    </thead>
                    <tbody id="linesBody"
                        class="divide-y divide-black/10 dark:divide-white/10"></tbody>
                </table>
            </div>

            <p class="mt-3 text-xs text-slate-500">
                Unit price is taken from item price.
            </p>
        </div>

        {{-- Actions --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('sales.index') }}"
                class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-5 py-3 text-sm ring-1 ring-black/10 dark:ring-white/10">
                Cancel
            </a>
            <button
                class="rounded-2xl bg-indigo-500 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-400">
                Save Sale
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const items = @json($itemsForJs);
    let idx = 0;

    function row(i) {
        const options = items.map(it =>
            `<option value="${it.id}" data-price="${it.price}">
                ${it.name} (${it.sku})
             </option>`
        ).join('');

        return `
        <tr>
            <td class="px-3 py-3">
                <select name="lines[${i}][item_id]"
                    class="itemSel w-full rounded-xl px-3 py-2 ring-1 ring-black/10">
                    ${options}
                </select>
            </td>
            <td class="px-3 py-3">
                <input type="number" name="lines[${i}][qty]" min="1" value="1"
                    class="w-full rounded-xl px-3 py-2 ring-1 ring-black/10">
            </td>
            <td class="px-3 py-3">
                <input type="text" readonly
                    class="unitPrice w-full rounded-xl px-3 py-2 ring-1 ring-black/10">
            </td>
            <td class="px-3 py-3 text-right">
                <button type="button" class="removeLine text-rose-500">
                    ✕
                </button>
            </td>
        </tr>`;
    }

    function refresh() {
        document.querySelectorAll('#linesBody tr').forEach(tr => {
            const sel = tr.querySelector('.itemSel');
            const price = sel.options[sel.selectedIndex].dataset.price || 0;
            tr.querySelector('.unitPrice').value = Number(price).toFixed(2);
        });
    }

    function addLine() {
        document.getElementById('linesBody')
            .insertAdjacentHTML('beforeend', row(idx++));
        refresh();
    }

    document.getElementById('addLine').addEventListener('click', addLine);
    document.getElementById('linesBody').addEventListener('change', refresh);
    document.getElementById('linesBody').addEventListener('click', e => {
        if (e.target.classList.contains('removeLine')) {
            e.target.closest('tr').remove();
            refresh();
        }
    });

    addLine();
</script>
@endsection
