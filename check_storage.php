<?php
$target = __DIR__.'/public/storage';
echo "Checking: $target\n";
if (!file_exists($target)) {
    echo "Does not exist.\n";
} else {
    echo "Exists.\n";
    echo "Is Link: " . (is_link($target) ? 'Yes' : 'No') . "\n";
    echo "Is Dir: " . (is_dir($target) ? 'Yes' : 'No') . "\n";
    echo "Realpath: " . realpath($target) . "\n";
    
    if (is_dir($target)) {
       $files = scandir($target);
       echo "Content count: " . count($files) . "\n";
       print_r(array_slice($files, 0, 5));
    }
}
