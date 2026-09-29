<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=inotek_db", "root", "");

function clean_post_content($content) {
    // 1. Remove duplicate hero image from body for post-100 and post-103
    $content = preg_replace('/<div[^>]*text-align:\s*center[^>]*>\s*<img[^>]+(?:12\.jpg|news-munas-poster|Poster MUNAS)[^>]*>\s*<\/div>/is', '', $content);
    $content = preg_replace('/<div[^>]*text-align:\s*center[^>]*>\s*<img[^>]+(?:11\.jpg|news-audiensi-bssn|Audiensi ACAD-CSIRT)[^>]*>\s*<\/div>/is', '', $content);

    // 2. Replace white / light backgrounds with dark theme cards
    $content = preg_replace('/background-color:\s*#fcfcfc/i', 'background: rgba(255, 255, 255, 0.04); border-left: 4px solid #E06341', $content);
    $content = preg_replace('/background:\s*#f9f9f9/i', 'background: rgba(255, 255, 255, 0.04)', $content);
    $content = preg_replace('/background-color:\s*#f9f9f9/i', 'background: rgba(255, 255, 255, 0.04)', $content);
    $content = preg_replace('/background:\s*#f4f4f4/i', 'background: rgba(255, 255, 255, 0.04)', $content);
    $content = preg_replace('/background-color:\s*#f2f2f2/i', 'background: rgba(224, 99, 65, 0.1)', $content);

    // 3. Replace text color overrides that force dark text on dark backgrounds
    $content = preg_replace('/color:\s*#000;?/i', '', $content);
    $content = preg_replace('/color:\s*#333;?/i', '', $content);
    $content = preg_replace('/color:\s*#444;?/i', '', $content);
    $content = preg_replace('/color:\s*#555;?/i', '', $content);
    $content = preg_replace('/color:\s*#666;?/i', '', $content);

    // 4. Update borders to subtle translucent lines or terracotta
    $content = preg_replace('/border-left:\s*4px solid #444/i', 'border-left: 4px solid #E06341', $content);
    $content = preg_replace('/border-left:\s*3px solid #333/i', 'border-left: 3px solid #E06341', $content);
    $content = preg_replace('/border-left:\s*5px solid #004085/i', 'border-left: 4px solid #E06341', $content);
    $content = preg_replace('/border-bottom:\s*1px solid #000/i', 'border-bottom: 1px solid rgba(255, 255, 255, 0.15)', $content);
    $content = preg_replace('/border-top:\s*1px solid #000/i', 'border-top: 1px solid rgba(255, 255, 255, 0.15)', $content);
    $content = preg_replace('/border-top:\s*1px solid #eee/i', 'border-top: 1px solid rgba(255, 255, 255, 0.1)', $content);
    $content = preg_replace('/border-bottom:\s*1px solid #ddd/i', 'border-bottom: 1px solid rgba(255, 255, 255, 0.1)', $content);
    $content = preg_replace('/border:\s*1px solid #ddd/i', 'border: 1px solid rgba(255, 255, 255, 0.12)', $content);
    $content = preg_replace('/border:\s*1px solid #eee/i', 'border: 1px solid rgba(255, 255, 255, 0.1)', $content);

    // 5. Update old dead remote image links to local cached paths
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/11.jpg', '/wp-content/uploads/acadcsirt/news-audiensi-bssn.jpg', $content);
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/12.jpg', '/wp-content/uploads/acadcsirt/news-munas-poster.jpg', $content);
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1024x657.jpg', '/wp-content/uploads/acadcsirt/cached/15-1-1024x657.jpg', $content);
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/IMG_1027.jpg', '/wp-content/uploads/acadcsirt/cached/IMG_1027.jpg', $content);
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/IMG_7493-scaled.jpg', '/wp-content/uploads/acadcsirt/cached/IMG_7493-scaled.jpg', $content);
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg', '/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg', $content);
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-1-1.jpeg', '/wp-content/uploads/acadcsirt/news-kampus-bahaya-siber.jpg', $content);
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg', '/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg', $content);
    $content = str_replace('https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg', '/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg', $content);

    return $content;
}

$stmt = $pdo->query("SELECT ID, post_name, post_content FROM wp_posts WHERE post_type='post' AND post_status='publish'");
$updateStmt = $pdo->prepare("UPDATE wp_posts SET post_content = :content WHERE ID = :id");

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $orig = $row['post_content'];
    $cleaned = clean_post_content($orig);
    if ($orig !== $cleaned) {
        $updateStmt->execute([':content' => $cleaned, ':id' => $row['ID']]);
        echo "Updated Post {$row['ID']} ({$row['post_name']})\n";
    }
}
echo "DB Cleanup finished.\n";
