<?php

namespace App\Console\Commands;

use App\Models\SystemSetting;
use Illuminate\Console\Command;

class ClearSystemSettingCacheCommand extends Command
{
    /**
     * Nama command yang dipanggil dari terminal.
     */
    protected $signature = 'system-settings:clear-cache';

    /**
     * Deskripsi command.
     */
    protected $description = 'Clear cached system settings values.';

    /**
     * Execute command.
     */
    public function handle(): int
    {
        SystemSetting::clearCache();

        $this->components->info(
            'System settings cache berhasil dibersihkan.'
        );

        $this->newLine();

        $this->components->twoColumnDetail(
            'Cache key',
            SystemSetting::CACHE_KEY
        );

        $this->components->twoColumnDetail(
            'Public cache key',
            SystemSetting::PUBLIC_CACHE_KEY
        );

        return self::SUCCESS;
    }
}