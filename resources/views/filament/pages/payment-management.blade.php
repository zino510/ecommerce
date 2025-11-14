<div class="space-y-6 p-6">
        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-blue-50 dark:bg-blue-900 rounded-lg p-4 border border-blue-200 dark:border-blue-700">
                <p class="text-sm text-blue-600 dark:text-blue-300 font-medium">Total Pembayaran</p>
                <p class="text-3xl font-bold text-blue-900 dark:text-blue-50 mt-1">{{ $totalPayments }}</p>
            </div>
            <div class="bg-green-50 dark:bg-green-900 rounded-lg p-4 border border-green-200 dark:border-green-700">
                <p class="text-sm text-green-600 dark:text-green-300 font-medium">Total Pendapatan</p>
                <p class="text-3xl font-bold text-green-900 dark:text-green-50 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900 rounded-lg p-4 border border-yellow-200 dark:border-yellow-700">
                <p class="text-sm text-yellow-600 dark:text-yellow-300 font-medium">Pembayaran Tertunda</p>
                <p class="text-3xl font-bold text-yellow-900 dark:text-yellow-50 mt-1">{{ $pendingPayments }}</p>
            </div>
            <div class="bg-red-50 dark:bg-red-900 rounded-lg p-4 border border-red-200 dark:border-red-700">
                <p class="text-sm text-red-600 dark:text-red-300 font-medium">Pembayaran Gagal</p>
                <p class="text-3xl font-bold text-red-900 dark:text-red-50 mt-1">{{ $failedPayments }}</p>
            </div>
        </div>

        <!-- Payment Methods -->
        @if($paymentsByMethod && $paymentsByMethod->count() > 0)
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Metode Pembayaran</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Metode</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Jumlah</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @foreach($paymentsByMethod as $method)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-50">{{ ucfirst(str_replace('_', ' ', $method->payment_method ?? 'unknown')) }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $method->count ?? 0 }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Rp {{ number_format($method->total ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Recent Payments -->
        @if($recentPayments && $recentPayments->count() > 0)
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Pembayaran Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">ID Pesanan</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Metode</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Jumlah</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Status</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @foreach($recentPayments as $payment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-50">#{{ $payment->order_id ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? 'unknown')) }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Rp {{ number_format($payment->amount ?? 0, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if($payment->status === 'completed')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Berhasil
                                    </span>
                                @elseif($payment->status === 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        Tertunda
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                        Gagal
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $payment->created_at ? $payment->created_at->format('d M Y H:i') : 'N/A' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>