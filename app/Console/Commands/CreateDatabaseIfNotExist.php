<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class CreateDatabaseIfNotExist extends Command
{
    protected $signature = 'db:create';
    protected $description = 'Create the database if it does not exist.';

    public function handle()
    {
        $databaseName = Config::get('database.connections.' . Config::get('database.default') . '.database');

        try {
            $pdo = new \PDO(sprintf('mysql:host=%s;port=%d;', Config::get('database.connections.mysql.host'), Config::get('database.connections.mysql.port')), Config::get('database.connections.mysql.username'), Config::get('database.connections.mysql.password'));
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);


            $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '{$databaseName}'");
            if (!$stmt->fetch()) {
                $this->info("Database '{$databaseName}' does not exist. Creating it...");

                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                $this->info("Database '{$databaseName}' created successfully.");
            } else {
                $this->info("Database '{$databaseName}' already exists.");
            }
            $pdo = null;
            return Command::SUCCESS;
        } catch (\PDOException $e) {
            $this->error("Could not connect to MySQL server or create database: " . $e->getMessage());
            $this->error("Please check your .env DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD settings and ensure MySQL server is running.");
            return Command::FAILURE;
        }
    }
}
