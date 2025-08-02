<?php
// Full path to the target folder
$path = '/home/sarcoatings/.trash/unknow-hackdata';

// Recursive function to change permissions
function changePermissions($dir) {
    if (!is_dir($dir)) return;

    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;

        $fullPath = $dir . DIRECTORY_SEPARATOR . $item;

        // First, recurse into subdirectory (if any)
        if (is_dir($fullPath)) {
            changePermissions($fullPath);
        }

        // Then try to change permission
        if (chmod($fullPath, 0777)) {
            echo "✅ Changed permission to 0777: $fullPath<br>";
        } else {
            echo "❌ Failed to change permission: $fullPath<br>";
        }
    }
}

// Start execution
if (is_dir($path)) {
    // Change main folder permission too
    chmod($path, 0777);
    changePermissions($path);
    echo "<br>✅ All permissions updated under: $path";
} else {
    echo "❌ Directory does not exist: $path";
}
?>
