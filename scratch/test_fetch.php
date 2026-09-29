<?php
$html = file_get_contents("http://localhost/inotek/munas-ii-acad-csirt-2022/");
$pos = strpos($html, "Ridwan Kamil");
if ($pos !== false) {
    echo substr($html, $pos - 300, 800) . "\n";
} else {
    echo "Not found!\n";
}
