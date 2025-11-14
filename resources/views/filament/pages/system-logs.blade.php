<div class="space-y-6 p-6">
        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-blue-50 dark:bg-blue-900 rounded-lg p-4 border border-blue-200 dark:border-blue-700">
                <p class="text-sm text-blue-600 dark:text-blue-300 font-medium">Total Log</p>
                <p class="text-3xl font-bold text-blue-900 dark:text-blue-50 mt-1">{{ $totalLogs }}</p>
            </div>
            <div class="bg-red-50 dark:bg-red-900 rounded-lg p-4 border border-red-200 dark:border-red-700">
                <p class="text-sm text-red-600 dark:text-red-300 font-medium">Error</p>
                <p class="text-3xl font-bold text-red-900 dark:text-red-50 mt-1">{{ $errorLogs }}</p>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900 rounded-lg p-4 border border-yellow-200 dark:border-yellow-700">
                <p class="text-sm text-yellow-600 dark:text-yellow-300 font-medium">Warning</p>
                <p class="text-3xl font-bold text-yellow-900 dark:text-yellow-50 mt-1">{{ $warningLogs }}</p>
            </div>
            <div class="bg-green-50 dark:bg-green-900 rounded-lg p-4 border border-green-200 dark:border-green-700">
                <p class="text-sm text-green-600 dark:text-green-300 font-medium">Info</p>
                <p class="text-3xl font-bold text-green-900 dark:text-green-50 mt-1">{{ $infoLogs }}</p>
            </div>
        </div>

        <!-- Recent Logs -->
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 border border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-50 mb-4">Log Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700">
                        <tr class="text-left">
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Tipe</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Pesan</th>
                            <th class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-50">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @forelse($logs as $log)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition">
                            <td class="px-4 py-3">
                                @if($log->type === 'error')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                        {{ strtoupper($log->type) }}
                                    </span>
                                @elseif($log->type === 'warning')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        {{ strtoupper($log->type) }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        {{ strtoupper($log->type) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $log->message }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $log->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-center text-gray-600 dark:text-gray-400">Tidak ada log</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($logs && $logs->hasPages())
            <div class="mt-4">
                {{ $logs->links() }}
            </div>
            @endif
        </div>
    </div>