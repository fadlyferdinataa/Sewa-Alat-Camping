<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=sewa_alat_camping', 'root', '');
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $t) {
        $pdo->exec("DROP TABLE IF EXISTS `$t`");
        echo "Dropped: $t\n";
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    echo "Done. All tables dropped.\n";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
