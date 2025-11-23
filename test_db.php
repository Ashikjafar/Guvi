<?php
require 'vendor/autoload.php';

echo "<h2>System Status Check</h2>";

/* ===========================================================
   1. CHECK MYSQL
=========================================================== */
echo "<strong>MySQL:</strong> ";
$mysqli = @new mysqli("localhost", "root", "", "guvi", 3307);

if ($mysqli->connect_errno) {
    echo "<span style='color:red'>Failed - " . $mysqli->connect_error . "</span><br>";
} else {
    echo "<span style='color:green'>Connected OK</span><br>";
}


/* ===========================================================
   2. CHECK MONGODB
=========================================================== */
echo "<strong>MongoDB:</strong> ";
try {
    if (!class_exists('MongoDB\Client')) {
        throw new Exception("MongoDB Library not loaded (Composer missing?)");
    }

    $mongo = new MongoDB\Client("mongodb://localhost:27017");
    $mongo->listDatabases(); // PING Server

    echo "<span style='color:green'>Connected OK</span><br>";

} catch (Exception $e) {
    echo "<span style='color:red'>Failed - " . $e->getMessage() . "</span><br>";
}


/* ===========================================================
   3. CHECK REDIS (Predis)
=========================================================== */
echo "<strong>Redis:</strong> ";

try {
    if (!class_exists('Predis\Client')) {
        throw new Exception("Predis Library not loaded (Check Composer)");
    }

    // Predis auto-connects
    $redis = new Predis\Client([
        'scheme' => 'tcp',
        'host'   => '127.0.0.1',
        'port'   => 6379
    ]);

    // Test: ping Redis
    $redis->ping();

    echo "<span style='color:green'>Connected OK</span><br>";

} catch (Exception $e) {
    echo "<span style='color:red'>Failed - " . $e->getMessage() . "</span><br>";
}
?>
