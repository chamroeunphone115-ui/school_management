
<?php

require_once "config/database.php";

echo "<h1>School Management System</h1>";

echo "<h2>Database Connected Successfully!</h2>";

$stmt = $pdo->query("SHOW TABLES");

echo "<h3>Database Tables:</h3>";

while ($row = $stmt->fetch(PDO::FETCH_NUM)) {

    echo $row[0] . "<br>";

}

?>
