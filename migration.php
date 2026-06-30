<?php

require_once 'conn/ControllerAPI.php';

$db = (new ConnectionDatabase())->db();

$db->exec("
    CREATE TABLE IF NOT EXISTS migrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        migration_name VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$files = glob(__DIR__ . '/Migrations/*.php');

sort($files);

foreach($files as $file)
{
    $name = basename($file);

    $check = $db->prepare("
        SELECT COUNT(*)
        FROM migrations
        WHERE migration_name=?
    ");

    $check->execute([$name]);

    if($check->fetchColumn() > 0)
    {
        continue;
    }

    $migration = require $file;

    $db->exec($migration['up']);

    $insert = $db->prepare("
        INSERT INTO migrations
        (migration_name)
        VALUES(?)
    ");

    $insert->execute([$name]);

    $db->exec("
        CREATE TABLE IF NOT EXISTS seeders (

            id INT AUTO_INCREMENT PRIMARY KEY,

            seeder_name VARCHAR(255),

            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

        )
    ");

    echo "Migrated: {$name}\n";
}