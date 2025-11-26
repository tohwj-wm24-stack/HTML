<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "Upload Information:\n";
    echo "-----------------\n";
    echo "Files received: " . count($_FILES) . "\n";
    
    if (isset($_FILES['file'])) {
        echo "\nFile Details:\n";
        echo "Name: " . $_FILES['file']['name'] . "\n";
        echo "Type: " . $_FILES['file']['type'] . "\n";
        echo "Size: " . $_FILES['file']['size'] . " bytes\n";
        echo "Temp Path: " . $_FILES['file']['tmp_name'] . "\n";
        echo "Error Code: " . $_FILES['file']['error'] . "\n";
        
        if ($_FILES['file']['error'] > 0) {
            echo "\nError Messages:\n";
            switch ($_FILES['file']['error']) {
                case 1: echo "File exceeds upload_max_filesize\n"; break;
                case 2: echo "File exceeds MAX_FILE_SIZE in HTML form\n"; break;
                case 3: echo "File was only partially uploaded\n"; break;
                case 4: echo "No file was uploaded\n"; break;
                case 6: echo "Missing a temporary folder\n"; break;
                case 7: echo "Failed to write file to disk\n"; break;
                case 8: echo "A PHP extension stopped the file upload\n"; break;
            }
        }
    }
} else {
    ?>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="file">
        <input type="submit" value="Upload">
    </form>
    <?php
}
?> 