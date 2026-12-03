<?php
// Student ID: 2306042
// Name: Mawaddah Asiri
// CPIT-405 Lab 10 - Task 3: database connection + SHOW DATABASES

// Connection function from the PHP slides (PDO).
// dbname is optional here because SHOW DATABASES does not need one.
function db_connection($host, $port, $username, $password, $dbname = null) {
    $dsn = "mysql:host=$host;port=$port" . ($dbname ? ";dbname=$dbname" : "");
    try {
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return null;
    }
}

// Change these to match your local MariaDB (XAMPP default: root with no password)
$conn = db_connection('127.0.0.1', 3306, 'root', '');

if ($conn) {
    $stmt = $conn->query("SHOW DATABASES");
    $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (PHP_SAPI === 'cli') {
        echo "Connected successfully. Databases:\n";
        foreach ($databases as $db) {
            echo " - $db\n";
        }
    } else {
        echo "<h3>Connected successfully. Databases:</h3>\n<ul>\n";
        foreach ($databases as $db) {
            echo "  <li>" . htmlspecialchars($db) . "</li>\n";
        }
        echo "</ul>\n";
    }
    $conn = null; // close connection
}
