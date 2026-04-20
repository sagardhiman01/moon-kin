<?php
$dbPath = 'db/database.sqlite';
$pdo = new PDO("sqlite:$dbPath");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "Tables:\n";
$stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "- " . $row['name'] . "\n";
    $table = $row['name'];
    $cols = $pdo->query("PRAGMA table_info($table)");
    while ($col = $cols->fetch(PDO::FETCH_ASSOC)) {
        echo "  - " . $col['name'] . " (" . $col['type'] . ")\n";
    }
}
