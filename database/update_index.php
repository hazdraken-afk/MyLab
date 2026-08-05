<?php
$content = file_get_contents('index.php');
$start_marker = '<!DOCTYPE html>';
$end_marker = '</html>';

$start = strpos($content, $start_marker);
$end = strpos($content, $end_marker, $start);

if ($start !== false && $end !== false) {
    $end += strlen($end_marker);
    
    $replacement = "include 'new_landing_content.php';\n";
    $new_content = substr_replace($content, $replacement, $start, $end - $start);
    
    file_put_contents('index.php', $new_content);
    echo "Updated index.php successfully.\n";
} else {
    echo "Could not find markers.\n";
}
?>
