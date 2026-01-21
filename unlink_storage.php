<?php
$target = __DIR__.'/public/storage';
if (file_exists($target)) {
    if (is_link($target)) {
        unlink($target);
        echo "Symlink deleted.\n";
    } elseif (is_dir($target)) {
        rmdir($target);
        echo "Directory/Junction deleted.\n";
    } else {
        unlink($target);
        echo "File deleted.\n";
    }
} else {
    echo "No existing link found.\n";
}
