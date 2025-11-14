<div class="space-y-6 p-6">
        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-blue-50 dark:bg-blue-900 rounded-lg p-4 border border-blue-200 dark:border-blue-700">
                <p class="text-sm text-blue-600 dark:text-blue-300 font-medium">Total Pelanggan</p>
                <p class="text-3xl font-bold text-blue-900 dark:text-blue-50 mt-1">{{ $totalCustomers }}</p>
            </div>
            <div class="bg-green-50 dark:bg-green-900 rounded-lg p-4 border border-green-200 dark:border-green-700">
                <p class="text-sm text-green-600 dark:text-green-300 font-medium">Pelanggan Aktif</p>
                <p class="text-3xl font-bold text-green-900 dark:text-green-50 mt-1">{{ $activeCustomers }}</p>
            </div>
            <div class="bg-purple-50 dark:bg-purple-900 rounded-lg p-4 border border-purple-200 dark:border-purple-700">
                <p class="text-sm text-purple-600 dark:text-purple-300 font-medium">Pelanggan Baru Bulan Ini</p>
                <p class="text-3xl font-bold text-purple-900 dark:text-purple-50 mt-1">{{ $newCustomersThisMonth }}</p>
            </div>
        </div>

        <!-- Top Customers -->
        @if($topCustomers && $topCustomers->count() > 0)
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Pelanggan Terbaik (Top 20)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Nama</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Email</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Jumlah Pesanan</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Total Belanja</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @foreach($topCustomers as $customer)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-50">{{ $customer->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $customer->email ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-50">{{ $customer->order_count ?? 0 }} pesanan</td>
                            <td class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Rp {{ number_format($customer->total_spent ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Recent Customers -->
        @if($recentCustomers && $recentCustomers->count() > 0)
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Pelanggan Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Nama</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Email</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Status</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Bergabung</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @foreach($recentCustomers as $customer)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-50">{{ $customer->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $customer->email ?? 'N/A' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    {{ ucfirst($customer->status ?? 'active') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $customer->created_at ? $customer->created_at->format('d M Y') : 'N/A' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>