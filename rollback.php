<?php

require_once 'conn/ControllerAPI.php';

$db = (new ConnectionDatabase())->db();

$stmt = $db->query("
    SELECT *
    FROM migrations
    ORDER BY id DESC
    LIMIT 1
");

$migrationRow = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$migrationRow)
{
    exit("No migrations found.\n");
}

$file = __DIR__
        . '/migrations/'
        . $migrationRow['migration_name'];

$migration = require $file;

$db->exec($migration['down']);

$delete = $db->prepare("
    DELETE FROM migrations
    WHERE id=?
");

$delete->execute([
    $migrationRow['id']
]);

echo "Rolled Back: "
     . $migrationRow['migration_name']
     . PHP_EOL;