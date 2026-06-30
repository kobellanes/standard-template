<?php

require_once 'conn/ControllerAPI.php';

$db = (new ConnectionDatabase())
    ->db();

$db->exec("
CREATE TABLE IF NOT EXISTS seeders (

    id INT AUTO_INCREMENT PRIMARY KEY,

    seeder_name VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

)
");

$files = glob(
    __DIR__ . '/Seeders/*.php'
);

sort($files);

foreach($files as $file)
{
    $name = basename($file);

    $check = $db->prepare("
        SELECT COUNT(*)
        FROM seeders
        WHERE seeder_name = ?
    ");

    $check->execute([$name]);

    if($check->fetchColumn() > 0)
    {
        echo "Skipped: {$name}\n";
        continue;
    }

    $seeder = require $file;

    $db->beginTransaction();

    try
    {
        $seeder($db);

        $insert = $db->prepare("
            INSERT INTO seeders
            (
                seeder_name
            )
            VALUES
            (
                ?
            )
        ");

        $insert->execute([
            $name
        ]);

        $db->commit();

        echo "Seeded: {$name}\n";
    }
    catch(Exception $e)
    {
        $db->rollBack();

        echo "Failed: {$name}\n";

        throw $e;
    }
}