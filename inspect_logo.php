<?php
$source = "C:/Users/bunga/.gemini/antigravity-ide/brain/b53227cc-2b4e-4259-b9dd-30a292b1ec7e/.user_uploaded/media_1789441974647.jpg";
$im = imagecreatefromjpeg($source);
$w = imagesx($im);
$h = imagesy($im);

echo "Dimensions: {$w}x{$h}\n";

// Find black box bounds (where pixels are black: r<40, g<40, b<40)
$minX = $w; $maxX = 0; $minY = $h; $maxY = 0;
// Find entire logo bounds (anything not white: brightness < 240)
$logoMinX = $w; $logoMaxX = 0; $logoMinY = $h; $logoMaxY = 0;

for ($x = 0; $x < $w; $x++) {
    for ($y = 0; $y < $h; $y++) {
        $rgb = imagecolorat($im, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        if ($r < 40 && $g < 40 && $b < 40) {
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
        }

        if (!($r > 240 && $g > 240 && $b > 240)) {
            if ($x < $logoMinX) $logoMinX = $x;
            if ($x > $logoMaxX) $logoMaxX = $x;
            if ($y < $logoMinY) $logoMinY = $y;
            if ($y > $logoMaxY) $logoMaxY = $y;
        }
    }
}
echo "Black box bounds: X: $minX to $maxX, Y: $minY to $maxY\n";
echo "Entire logo bounds: X: $logoMinX to $logoMaxX, Y: $logoMinY to $logoMaxY\n";
