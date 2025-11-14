<div class="space-y-6 p-6">
        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-lg p-4 border border-blue-200 dark:border-blue-700">
                <p class="text-sm text-blue-600 dark:text-blue-300 font-medium">Total Produk</p>
                <p class="text-3xl font-bold text-blue-900 dark:text-blue-50 mt-1">{{ $totalProducts }}</p>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900 dark:to-green-800 rounded-lg p-4 border border-green-200 dark:border-green-700">
                <p class="text-sm text-green-600 dark:text-green-300 font-medium">Total Stok</p>
                <p class="text-3xl font-bold text-green-900 dark:text-green-50 mt-1">{{ $totalStock }}</p>
            </div>
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900 dark:to-yellow-800 rounded-lg p-4 border border-yellow-200 dark:border-yellow-700">
                <p class="text-sm text-yellow-600 dark:text-yellow-300 font-medium">Rata-rata Stok</p>
                <p class="text-3xl font-bold text-yellow-900 dark:text-yellow-50 mt-1">{{ $averageStock }}</p>
            </div>
            <div class="bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900 dark:to-red-800 rounded-lg p-4 border border-red-200 dark:border-red-700">
                <p class="text-sm text-red-600 dark:text-red-300 font-medium">Stok Rendah</p>
                <p class="text-3xl font-bold text-red-900 dark:text-red-50 mt-1">{{ $lowStockProducts->count() }}</p>
            </div>
        </div>

        <!-- Low Stock Products -->
        @if($lowStockProducts && $lowStockProducts->count() > 0)
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4 flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                    <svg class="w-4 h-4 text-yellow-600 dark:text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </span>
                Produk Stok Rendah (< 10)
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Nama Produk</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">SKU</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Stok</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @foreach($lowStockProducts as $product)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-50">{{ $product->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $product->sku ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                    {{ $product->stock ?? 0 }} unit
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-50">Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Out of Stock Products -->
        @if($outOfStockProducts && $outOfStockProducts->count() > 0)
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4 flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 bg-red-100 dark:bg-red-900 rounded-full">
                    <svg class="w-4 h-4 text-red-600 dark:text-red-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </span>
                Produk Kosong
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Nama Produk</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">SKU</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Stok</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @foreach($outOfStockProducts as $product)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-50">{{ $product->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $product->sku ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                    Kosong
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-900 dark:text-gray-50">Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>