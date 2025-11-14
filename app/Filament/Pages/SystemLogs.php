<?php

namespace App\Filament\Pages;

use App\Models\Log;
use Filament\Pages\Page;

class SystemLogs extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static ?string $navigationLabel = 'Log Sistem';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Sistem';
    protected static string $view = 'filament.pages.system-logs';

    public function getViewData(): array
    {
        try {
            $logs = Log::orderBy('created_at', 'desc')
                ->paginate(50);
            
            $totalLogs = Log::count() ?? 0;
            $errorLogs = Log::where('type', 'error')->count() ?? 0;
            $warningLogs = Log::where('type', 'warning')->count() ?? 0;
            $infoLogs = Log::where('type', 'info')->count() ?? 0;

            return [
                'logs' => $logs,
                'totalLogs' => $totalLogs,
                'errorLogs' => $errorLogs,
                'warningLogs' => $warningLogs,
                'infoLogs' => $infoLogs,
            ];
        } catch (\Exception $e) {
            return [
                'logs' => Log::orderBy('created_at', 'desc')->paginate(50),
                'totalLogs' => 0,
                'errorLogs' => 0,
                'warningLogs' => 0,
                'infoLogs' => 0,
            ];
        }
    }
}
