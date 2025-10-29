<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class CreateTenantDatabaseJob implements ShouldQueue
{
    use Queueable;

    protected $tenant;
    public function __construct($tenant)
    {
        $this->tenant = $tenant;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $dbName = 'tenant_' . str_replace('-', '_', $this->tenant->id);

        DB::statement("CREATE DATABASE IF NOT EXISTS `$dbName`");

        config(['database.connections.tenant.database' => $dbName]);

        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'Modules/Product/database/migrations',
            '--force' => true,
        ]);
    }
}
