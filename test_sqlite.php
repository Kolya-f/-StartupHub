<?php
$databasePath = '/home/fipokzec/startups-platform/database/database.sqlite';

// Проверка 1: SQLite3
if (class_exists('SQLite3')) {
    echo "✓ SQLite3 класс доступен\n";
    
    try {
        $db = new SQLite3($databasePath);
        echo "✓ SQLite3 подключение успешно\n";
        $db->close();
    } catch (Exception $e) {
        echo "✗ SQLite3 ошибка: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ SQLite3 класс НЕ доступен\n";
}

// Проверка 2: PDO SQLite
if (class_exists('PDO')) {
    echo "✓ PDO класс доступен\n";
    
    $drivers = PDO::getAvailableDrivers();
    echo "Доступные драйверы PDO: " . implode(', ', $drivers) . "\n";
    
    if (in_array('sqlite', $drivers)) {
        echo "✓ PDO SQLite драйвер доступен\n";
        
        try {
            $pdo = new PDO("sqlite:" . $databasePath);
            echo "✓ PDO SQLite подключение успешно\n";
        } catch (PDOException $e) {
            echo "✗ PDO SQLite ошибка: " . $e->getMessage() . "\n";
        }
    } else {
        echo "✗ PDO SQLite драйвер НЕ доступен\n";
    }
} else {
    echo "✗ PDO класс НЕ доступен\n";
}
