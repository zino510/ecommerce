<div class="space-y-6 p-6">
        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-lg p-4">
                <p class="text-sm text-blue-600 dark:text-blue-300 font-medium">Total Pendapatan</p>
                <p class="text-2xl font-bold text-blue-900 dark:text-blue-50 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900 dark:to-green-800 rounded-lg p-4">
                <p class="text-sm text-green-600 dark:text-green-300 font-medium">Total Pesanan</p>
                <p class="text-2xl font-bold text-green-900 dark:text-green-50 mt-1">{{ $totalOrders }}</p>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900 dark:to-purple-800 rounded-lg p-4">
                <p class="text-sm text-purple-600 dark:text-purple-300 font-medium">Nilai Rata-rata</p>
                <p class="text-2xl font-bold text-purple-900 dark:text-purple-50 mt-1">Rp {{ number_format($averageOrderValue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900 dark:to-orange-800 rounded-lg p-4">
                <p class="text-sm text-orange-600 dark:text-orange-300 font-medium">Total Pengguna</p>
                <p class="text-2xl font-bold text-orange-900 dark:text-orange-50 mt-1">{{ $totalUsers }}</p>
            </div>
        </div>

        <!-- Monthly Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-2">Pesanan Bulan Ini</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">{{ $ordersThisMonth }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">dari {{ $totalOrders }} pesanan total</p>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-2">Pendapatan Bulan Ini</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">dari Rp {{ number_format($totalRevenue, 0, ',', '.') }} total</p>
            </div>
        </div>

        <!-- Product Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-2">Total Produk</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">{{ $totalProducts }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-2">Produk Aktif</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">{{ $activeProducts }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-2">Produk Habis</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">{{ $inactiveProducts }}</p>
            </div>
        </div>

        <!-- User Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-2">Pengguna Baru Bulan Ini</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">{{ $newUsersThisMonth }}</p>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-2">Pengguna Aktif</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-50">{{ $activeUsers }}</p>
            </div>
        </div>
    </div>