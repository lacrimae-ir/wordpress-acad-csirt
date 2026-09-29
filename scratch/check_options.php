<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=inotek_db", "root", "");
$stmt = $pdo->query("SELECT option_name, option_value FROM wp_options WHERE option_name IN ('blogname', 'blogdescription', 'siteurl', 'home')");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['option_name'] . " = " . $row['option_value'] . "\n";
}
