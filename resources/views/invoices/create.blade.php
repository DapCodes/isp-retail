<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-900">{{ isset($invoice) ? 'Edit Invoice' : 'Buat Invoice' }}</h2>
    </x-slot>

    <div class="max-w-2xl bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
        <form action="{{ isset($invoice) ? route('invoices.update', $invoice) : route('invoices.store') }}" method="POST" class="space-y-5">
            @csrf
            @if (isset($invoice))
                @method('PUT')
            @endif

            @unless (isset($invoice))
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="invoice_number" value="No. Invoice" />
                        <x-text-input id="invoice_number" name="invoice_number" class="block w-full" value="{{ old('invoice_number') }}" required />
                        <x-input-error :messages="$errors->get('invoice_number')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="customer_id" value="Pelanggan" />
                        <select id="customer_id" name="customer_id" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->customer_code }} - {{ $customer->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('customer_id')" class="mt-1.5" />
                    </div>
                </div>
            @endunless

            <div>
                <x-input-label for="billing_period" value="Periode Tagihan" />
                <x-text-input id="billing_period" name="billing_period" class="block w-full" value="{{ old('billing_period', $invoice->billing_period ?? '') }}" required />
                <x-input-error :messages="$errors->get('billing_period')" class="mt-1.5" />
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="amount" value="Jumlah" />
                    <x-text-input id="amount" name="amount" type="number" step="0.01" class="block w-full" value="{{ old('amount', $invoice->amount ?? '') }}" required />
                    <x-input-error :messages="$errors->get('amount')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="due_date" value="Jatuh Tempo" />
                    <x-text-input id="due_date" name="due_date" type="date" class="block w-full" value="{{ old('due_date', isset($invoice) ? $invoice->due_date->format('Y-m-d') : '') }}" required />
                    <x-input-error :messages="$errors->get('due_date')" class="mt-1.5" />
                </div>
            </div>

            <div class="max-w-xs">
                <x-input-label for="status" value="Status" />
                <select id="status" name="status" class="block w-full border-2 border-[var(--ink)] text-sm px-3 py-2 focus:outline-none focus:border-[var(--signal)]">
                    @foreach (['draft', 'unpaid', 'paid', 'overdue', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $invoice->status ?? 'draft') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-1.5" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <x-primary-button>Simpan</x-primary-button>
                <a href="{{ route('invoices.index') }}" class="font-mono-tech text-xs uppercase tracking-wide text-gray-500 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>