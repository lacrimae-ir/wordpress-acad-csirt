<?php
require_once 'C:/laragon/www/inotek/wp-load.php';
$posts = get_posts(array('post_type' => 'post', 'numberposts' => -1, 'post_status' => 'publish'));
foreach ($posts as $p) {
    preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/', $p->post_content, $m);
    if (!empty($m[1])) {
        echo 'POST ' . $p->ID . ': ' . $p->post_title . PHP_EOL;
        foreach ($m[1] as $src) {
            echo '   SRC: ' . $src . PHP_EOL;
        }
    }
}
