<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=inotek_db", "root", "");
$stmt = $pdo->query("SELECT ID, post_name, post_content FROM wp_posts WHERE ID IN (4097, 4098)");
while($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "=== " . $r["ID"] . " (" . $r["post_name"] . ") ===\n" . substr($r["post_content"], 0, 600) . "\n\n";
}
