<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ isset($invoice) ? 'Edit Invoice' : 'Buat Invoice' }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ isset($invoice) ? route('invoices.update', $invoice) : route('invoices.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
                @csrf
                @if (isset($invoice))
                    @method('PUT')
                @endif

                @unless (isset($invoice))
                    <div>
                        <x-input-label for="invoice_number" value="No. Invoice" />
                        <x-text-input id="invoice_number" name="invoice_number" class="mt-1 block w-full" value="{{ old('invoice_number') }}" required />
                        <x-input-error :messages="$errors->get('invoice_number')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="customer_id" value="Pelanggan" />
                        <select id="customer_id" name="customer_id" class="mt-1 block w-full border-gray-300 rounded" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->customer_code }} - {{ $customer->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
                    </div>
                @endunless

                <div>
                    <x-input-label for="billing_period" value="Periode Tagihan" />
                    <x-text-input id="billing_period" name="billing_period" class="mt-1 block w-full" value="{{ old('billing_period', $invoice->billing_period ?? '') }}" required />
                    <x-input-error :messages="$errors->get('billing_period')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="amount" value="Jumlah" />
                    <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-1 block w-full" value="{{ old('amount', $invoice->amount ?? '') }}" required />
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="due_date" value="Jatuh Tempo" />
                    <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full" value="{{ old('due_date', isset($invoice) ? $invoice->due_date->format('Y-m-d') : '') }}" required />
                    <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded">
                        @foreach (['draft', 'unpaid', 'paid', 'overdue', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $invoice->status ?? 'draft') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
