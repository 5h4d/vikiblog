<?php
    $pdo = new \PDO("sqlite:/var/www/sql/web.db");
$pdo->exec('CREATE TABLE IF NOT EXISTS "stena" (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                ip VARCHAR(24),
                time DATETIME DEFAULT CURRENT_TIMESTAMP,
                name VARCHAR(20) DEFAULT "anonym",
                msg VARCHAR(24) NOT NULL,
                admin INT NOT NULL CHECK (admin IN (0, 1, 2)) DEFAULT 0
                )');

$pdo->exec('CREATE TABLE IF NOT EXISTS "banned" (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                ip VARCHAR(24),
                reason VARCHAR(100)
                )');
