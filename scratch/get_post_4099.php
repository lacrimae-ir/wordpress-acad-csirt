<?php
$mysqli = new mysqli('127.0.0.1', 'root', '', 'inotek_db');
$res = $mysqli->query("SELECT ID, post_name, post_title, post_content FROM wp_posts WHERE ID = 4099");
$r = $res->fetch_assoc();
echo "POST 4099 CONTENT:\n";
echo $r['post_content'];
