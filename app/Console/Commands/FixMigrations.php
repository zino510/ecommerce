<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixMigrations extends Command
{
    protected $signature = 'fix:migrations';
    protected $description = 'Remove broken migration records';

    public function handle()
    {
        $deleted = DB::table('migrations')
            ->where('migration', 'like', '%wishlist_items%')
            ->orWhere('migration', 'like', '%transactions%')
            ->orWhere('migration', 'like', '%coupons%')
            ->orWhere('migration', 'like', '%logs%')
            ->delete();

        $this->info("Removed $deleted migration records.");
    }
}
