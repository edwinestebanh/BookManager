<?php

class Database
{
    private array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/local.php';
    }

    public function getConnection(): PDO
    {
        return new PDO(
            "mysql:host={$this->config['host']};dbname={$this->config['dbname']};charset=utf8mb4",
            $this->config['user'],
            $this->config['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
}
