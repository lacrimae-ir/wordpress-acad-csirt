<?php
$lines = file('cpanel-deployment/inotek_database_acad_csirt_org.sql');
$errorCount = 0;
$checkedCount = 0;

foreach ($lines as $line) {
    if (strpos($line, 'acad-csirt.org') !== false && preg_match_all('/s:\d+:\\\*"[^"\\\\]*?acad-csirt\.org[^"\\\\]*?\\\\*"/', $line, $matches)) {
        foreach ($matches[0] as $match) {
            $checkedCount++;
            // unescape quotes
            $testStr = stripslashes($match);
            $wrapped = 'a:1:{i:0;' . $testStr . ';}';
            $res = @unserialize($wrapped);
            if ($res === false) {
                echo "Unserialize failed for: " . $match . "\n";
                $errorCount++;
            }
        }
    }
}
echo "Checked $checkedCount serialized entries. Errors: $errorCount\n";
