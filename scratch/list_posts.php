<?php
$mysqli = new mysqli('127.0.0.1', 'root', '', 'inotek_db');
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
$res = $mysqli->query("SELECT ID, post_name, post_title FROM wp_posts WHERE post_type='post' AND post_status='publish'");
while ($r = $res->fetch_assoc()) {
    echo $r['ID'] . ' | ' . $r['post_name'] . ' | ' . $r['post_title'] . PHP_EOL;
}
