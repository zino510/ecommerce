<div class="space-y-6">
    <!-- Top Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-blue-50 dark:bg-blue-900 rounded-lg p-6 border border-blue-200 dark:border-blue-700">
            <p class="text-sm font-medium text-blue-600 dark:text-blue-300">Total Pendapatan</p>
            <p class="text-2xl font-bold text-blue-900 dark:text-blue-50 mt-2">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-green-50 dark:bg-green-900 rounded-lg p-6 border border-green-200 dark:border-green-700">
            <p class="text-sm font-medium text-green-600 dark:text-green-300">Total Pesanan</p>
            <p class="text-2xl font-bold text-green-900 dark:text-green-50 mt-2">{{ $totalOrders }}</p>
        </div>

        <div class="bg-purple-50 dark:bg-purple-900 rounded-lg p-6 border border-purple-200 dark:border-purple-700">
            <p class="text-sm font-medium text-purple-600 dark:text-purple-300">Total Produk</p>
            <p class="text-2xl font-bold text-purple-900 dark:text-purple-50 mt-2">{{ $totalProducts }}</p>
        </div>

        <div class="bg-orange-50 dark:bg-orange-900 rounded-lg p-6 border border-orange-200 dark:border-orange-700">
            <p class="text-sm font-medium text-orange-600 dark:text-orange-300">Total Pengguna</p>
            <p class="text-2xl font-bold text-orange-900 dark:text-orange-50 mt-2">{{ $totalUsers }}</p>
        </div>
    </div>

    <!-- Monthly Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Pesanan Bulan Ini</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">{{ $ordersThisMonth }}</p>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">dari total {{ $totalOrders }} pesanan</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Pendapatan Bulan Ini</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">dari total Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Top Products -->
    @if($topProducts && count($topProducts) > 0)
    <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Top Produk</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200 dark:border-slate-700">
                    <tr class="text-left">
                        <th class="pb-3 font-semibold text-gray-900 dark:text-gray-50">Nama</th>
                        <th class="pb-3 font-semibold text-gray-900 dark:text-gray-50 text-right">Review</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                    @foreach($topProducts as $product)
                    <tr class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700">
                        <td class="py-3">{{ $product->name }}</td>
                        <td class="py-3 text-right">{{ $product->reviews_count ?? 0 }} review</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Recent Orders -->
    @if($recentOrders && count($recentOrders) > 0)
    <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Pesanan Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200 dark:border-slate-700">
                    <tr class="text-left">
                        <th class="pb-3 font-semibold text-gray-900 dark:text-gray-50">ID</th>
                        <th class="pb-3 font-semibold text-gray-900 dark:text-gray-50">Pengguna</th>
                        <th class="pb-3 font-semibold text-gray-900 dark:text-gray-50">Total</th>
                        <th class="pb-3 font-semibold text-gray-900 dark:text-gray-50">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                    @foreach($recentOrders as $order)
                    <tr class="text-gray-700 dark:text-gray-300">
                        <td class="py-3">#{{ $order->id }}</td>
                        <td class="py-3">{{ $order->user->name ?? 'N/A' }}</td>
                        <td class="py-3">Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</td>
                        <td class="py-3">{{ $order->created_at ? $order->created_at->format('d M Y') : 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
        <p class="text-gray-600 dark:text-gray-400">Tidak ada pesanan terbaru</p>
    </div>
    @endif
</div>
