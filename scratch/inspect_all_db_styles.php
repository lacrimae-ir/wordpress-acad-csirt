<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=inotek_db", "root", "");
$stmt = $pdo->query("SELECT ID, post_name, post_content FROM wp_posts WHERE post_type='post' AND post_status='publish'");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    preg_match_all('/style="[^"]*"/i', $row['post_content'], $matches);
    if (!empty($matches[0])) {
        echo "=== Post " . $row['ID'] . " (" . $row['post_name'] . ") ===\n";
        foreach($matches[0] as $m) {
            echo "   " . $m . "\n";
        }
    }
}
