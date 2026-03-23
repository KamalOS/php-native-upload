<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('POST request method required');
    // in reality: redirect back to form with a message
}

if (empty($_FILES)) {
    exit('$_FILES is empty - is file_uploads enabled in php.ini?');
}

if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    switch ($_FILES['image']['error']) {
        case UPLOAD_ERR_PARTIAL:
            exit('File only partially uploaded');
            break;
        case UPLOAD_ERR_NO_FILE:
            exit('No file was uploaded');
            break;
        case UPLOAD_ERR_EXTENSION:
            exit('File upload stopped by a PHP extension');
            break;
        case UPLOAD_ERR_FORM_SIZE:
            exit('File exceeds MAX_FILE_SIZE in the HTML form');
            break;
        case UPLOAD_ERR_INI_SIZE:
            exit('File exceeds upload_max_filesize in php.ini');
            break;
        case UPLOAD_ERR_NO_TMP_DIR:
            exit('Temporary folder not found');
            break;
        case UPLOAD_ERR_CANT_WRITE:
            exit('Failed to write file');
            break;
        // There is also max_file_uploads
        default:
            exit('Unknown upload error');
            break;
    }
}

if ($_FILES['image']['size'] > 1_048_576) {
    exit('File too large (max 1MB)');
}

// $finfo = new finfo(FILEINFO_MIME_TYPE);
// $mime_type = $finfo->file($_FILES['image']['tmp_name']);

$mime_types = ['image/gif', 'image/png', 'image/jpeg'];

if (!in_array($_FILES['image']['type'], $mime_types)) {
    exit('Invalid file type');
    // but this can be spoofed
}

$pathinfo = pathinfo($_FILES['image']['name']);

$base = $pathinfo['filename'];
$base = preg_replace('/[^\w-]/', '_', $base);

$filename = $base . '.' . $pathinfo['extension'];
$destination = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $filename;

$i = 1;

while (file_exists($destination)) {
    $filename = "$base({$i}).{$pathinfo['extension']}";
    $destination = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $filename;
    $i++;
}

if (! move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
    exit('Can\'t move uploaded file');
}

echo 'File uploaded successfully.';
