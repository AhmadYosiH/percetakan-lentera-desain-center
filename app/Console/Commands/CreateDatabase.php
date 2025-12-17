<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

// Ketik di terminal: php artisan db:create
// Lalu setup pada .env: DB_DATABASE=lentera-design-center
class CreateDatabase extends Command
{
    protected $signature = 'db:create';
    protected $description = 'Create the database lentera-design-center if it does not exist';

    public function handle(): void
    {
        $dbName = 'lentera-design-center';

        Config::set('database.connections.mysql.database', null);

        try {
            DB::statement("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->info("Database '$dbName' created or already exists.");
        } catch (\Exception $e) {
            $this->error("Failed to create database: " . $e->getMessage());
        }

        Config::set('database.connections.mysql.database', $dbName);
    }
}
