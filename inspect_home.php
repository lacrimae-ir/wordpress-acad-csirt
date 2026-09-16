<?php
define('WP_USE_THEMES', false);
require_once 'C:/laragon/www/inotek/wp-load.php';

$front_id = get_option('page_on_front');
echo "show_on_front: " . get_option('show_on_front') . "\n";
echo "page_on_front: " . $front_id . "\n";
echo "title: " . get_the_title($front_id) . "\n";
echo "template: " . get_post_meta($front_id, '_wp_page_template', true) . "\n";
echo "elementor: " . get_post_meta($front_id, '_elementor_edit_mode', true) . "\n";

// Check all pages
$pages = get_posts(['post_type' => 'page', 'posts_per_page' => 20]);
foreach ($pages as $p) {
    echo "Page ID: {$p->ID}, Title: {$p->post_title}, Slug: {$p->post_name}, Template: " . get_post_meta($p->ID, '_wp_page_template', true) . "\n";
}
