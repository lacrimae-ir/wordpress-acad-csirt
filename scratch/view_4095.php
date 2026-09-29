<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=inotek_db", "root", "");
$stmt = $pdo->prepare("SELECT ID, post_name, post_content FROM wp_posts WHERE ID = 4095");
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "=== ID: " . $row['ID'] . " ===\n";
echo $row['post_content'] . "\n";
