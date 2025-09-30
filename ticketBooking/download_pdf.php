<?php
// Retrieve the filename
if (isset($_GET['file']) && is_string($_GET['file'])) {
    $file = $_GET['file'];
    // Check if the file exists
    if (file_exists($file)) {
        // Set headers for download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        // Output the file
        readfile($file);
        exit();
    } else {
        echo "File not found.";
    }
} else {
    echo "Invalid file.";
}
?>
