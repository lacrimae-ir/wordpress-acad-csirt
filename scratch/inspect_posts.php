<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=inotek_db", "root", "");
$stmt = $pdo->query("SELECT ID, post_name, post_title FROM wp_posts WHERE post_type='post' AND post_status='publish'");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row["ID"] . " | " . $row["post_name"] . " | " . $row["post_title"] . PHP_EOL;
}
