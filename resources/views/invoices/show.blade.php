<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h2 class="font-semibold text-gray-900">Invoice {{ $invoice->invoice_number }}</h2>
            <a href="{{ route('invoices.index') }}" class="inline-flex items-center px-3 py-1.5 border-2 border-[var(--ink)] bg-white text-xs font-medium hard-shadow-sm hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-0 active:translate-y-0 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl space-y-4" x-data="midtransPayment()">

        @if (session('success'))
            <div class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif

        {{-- Invoice Header Card --}}
        <div class="bg-white border-2 border-[var(--ink)] p-5 sm:p-6 grid sm:grid-cols-2 gap-5 text-sm relative overflow-hidden">
            {{-- Status accent stripe --}}
            @if ($invoice->status === 'paid')
                <div class="absolute top-0 left-0 w-full h-1 bg-[var(--good)]"></div>
            @elseif (in_array($invoice->status, ['overdue']))
                <div class="absolute top-0 left-0 w-full h-1 bg-red-500"></div>
            @elseif ($invoice->status === 'unpaid')
                <div class="absolute top-0 left-0 w-full h-1 bg-yellow-400"></div>
            @else
                <div class="absolute top-0 left-0 w-full h-1 bg-gray-300"></div>
            @endif

            <div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Pelanggan</div>
                <div class="text-gray-900 mt-0.5">
                    @if ($invoice->customer)
                        <a href="{{ route('customers.show', $invoice->customer) }}" class="underline text-[var(--signal)] hover:text-blue-800 font-medium">
                            {{ $invoice->customer->name }}
                        </a>
                    @else
                        -
                    @endif
                </div>
            </div>
            <div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Periode</div>
                <div class="text-gray-900 mt-0.5">{{ $invoice->billing_period }}</div>
            </div>
            <div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Jatuh Tempo</div>
                <div class="text-gray-900 mt-0.5 {{ in_array($invoice->status, ['unpaid','overdue']) ? 'text-red-500 font-semibold' : '' }}">
                    {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}
                </div>
            </div>
            <div>
                <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500 mb-1">Status</div>
                <x-badge :status="$invoice->status" />
            </div>
            <div class="sm:col-span-2 pt-3 border-t-2 border-[var(--ink)]/10 flex items-end justify-between">
                <div>
                    <div class="font-mono-tech text-[10px] uppercase tracking-wide text-gray-500">Total Tagihan</div>
                    <div class="text-2xl font-bold text-gray-900 mt-0.5">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</div>
                </div>

                {{-- Bayar Sekarang Button (only for unpaid/overdue) --}}
                @if (in_array($invoice->status, ['unpaid', 'overdue']))
                    <button
                        @click="pay({{ $invoice->id }})"
                        :disabled="loading"
                        class="inline-flex items-center gap-2 px-5 py-2.5 border-2 border-[var(--ink)] bg-[var(--signal)] text-white font-semibold hard-shadow hover:translate-x-[-2px] hover:translate-y-[-2px] active:translate-x-0 active:translate-y-0 transition disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span x-show="!loading">💳 Bayar Sekarang</span>
                        <span x-show="loading" class="font-mono-tech text-xs">Memproses...</span>
                    </button>
                @endif
            </div>
        </div>

        {{-- Error message --}}
        <div x-show="errorMsg" x-cloak class="border-2 border-red-500 bg-red-50 text-red-700 text-sm px-4 py-3" x-text="errorMsg"></div>
        <div x-show="successMsg" x-cloak class="border-2 border-[var(--good)] bg-green-50 text-green-700 text-sm px-4 py-3" x-text="successMsg"></div>

        {{-- Invoice Items --}}
        <div class="bg-white border-2 border-[var(--ink)] overflow-hidden">
            <div class="px-4 py-3 border-b-2 border-[var(--ink)] font-mono-tech text-[11px] uppercase tracking-wide text-gray-500">Rincian Item</div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[var(--paper)] text-gray-500 font-mono-tech text-[10px] uppercase tracking-wide">
                        <tr>
                            <th class="p-3 text-left">Deskripsi</th>
                            <th class="p-3 text-left">Qty</th>
                            <th class="p-3 text-left">Harga</th>
                            <th class="p-3 text-left">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($invoice->items as $item)
                            <tr>
                                <td class="p-3">{{ $item->description }}</td>
                                <td class="p-3">{{ $item->qty }}</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="p-3 whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-400 text-xs">Tidak ada item detail.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Payment History --}}
        <div class="bg-white border-2 border-[var(--ink)] p-5 sm:p-6">
            <div class="font-mono-tech text-[11px] uppercase tracking-wide text-gray-500 mb-3">Riwayat Pembayaran</div>
            @forelse ($invoice->payments as $payment)
                <div class="flex flex-wrap items-center justify-between gap-3 text-sm py-2.5 border-t border-gray-100 first:border-t-0 first:pt-0">
                    <div>
                        <span class="text-gray-600">{{ strtoupper($payment->payment_gateway) }}</span>
                        @if ($payment->transaction_id)
                            <span class="ml-2 font-mono-tech text-xs text-gray-400">{{ $payment->transaction_id }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-medium text-gray-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                        @if ($payment->paid_at)
                            <span class="text-xs text-gray-400">{{ $payment->paid_at->format('d M Y H:i') }}</span>
                        @endif
                        <x-badge :status="$payment->status" />
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada pembayaran.</p>
            @endforelse
        </div>
    </div>

    {{-- Midtrans Redirection --}}
    @if (in_array($invoice->status, ['unpaid', 'overdue']))
        <script>
            function midtransPayment() {
                return {
                    loading: false,
                    errorMsg: '',
                    successMsg: '',

                    async pay(invoiceId) {
                        this.loading = true;
                        this.errorMsg = '';
                        this.successMsg = '';

                        try {
                            const response = await fetch(`/invoices/${invoiceId}/pay`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Accept': 'application/json',
                                },
                            });

                            const data = await response.json();

                            if (!response.ok) {
                                this.errorMsg = data.error || 'Terjadi kesalahan.';
                                this.loading = false;
                                return;
                            }

                            this.successMsg = 'Mengarahkan ke halaman pembayaran...';
                            
                            // Redirect user directly to Midtrans secure hosted checkout page
                            window.location.href = data.redirect_url;
                        } catch (err) {
                            this.errorMsg = 'Koneksi bermasalah. Silakan coba lagi.';
                            this.loading = false;
                        }
                    }
                };
            }
        </script>
    @endif
</x-app-layout>