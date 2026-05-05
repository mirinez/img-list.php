<?php
/*
   image-list.php | List images
   Míriam Domínguez Martínez
*/


// Define the folder where images are stored
$imageFolder = 'images/';

// Get all files from the folder that match image extensions
// glob() searchs for files using a pattern (* = any name)
$imageFiles = glob($imageFolder . '*.{jpg,jpeg,JPG,JPEG}', GLOB_BRACE);

// Check if any images were found
if (empty($imageFiles)) {
    echo "<p>No images found in the folder.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Image Gallery</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        h1 { padding-left: 20px; }
        .gallery { display: flex; flex-wrap: wrap; gap: 20px; padding: 20px; }
        .card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            width: 280px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        .card img { width: 100%; border-radius: 4px; }
        .card h3 { font-size: 14px; word-break: break-all; }
        .meta { font-size: 12px; color: #555; margin: 4px 0; }
    </style>
</head>
<body>

<h1>Image Gallery</h1>
<div class="gallery">

<?php
// Loop through each image file found
foreach ($imageFiles as $filePath) {

    // THUMBNAIL
    // Try to extract the embedded thumbnail from the JPEG file
    // $thumbWidth and $thumbHeight are filled automatically by reference
    $thumbData = exif_thumbnail($filePath, $thumbWidth, $thumbHeight, $thumbType);

    // If a thumbnail exists, convert binary data to base64 so we can show it in HTML
    // If not, fall back to the original image
    if ($thumbData !== false) {
        // base64_encode turns binary data into a safe string for HTML src attribute
        $imgSrc = 'data:image/jpeg;base64,' . base64_encode($thumbData);
        $thumbInfo = "{$thumbWidth}x{$thumbHeight}px (embedded thumbnail)";
    } else {
        // No embedded thumbnail, use the original image directly
        $imgSrc = $filePath;
        $thumbInfo = "No embedded thumbnail found";
    }

    // EXIF METADATA
    // Read EXIF data from the image file
    // @ suppresses errors in case the file has no EXIF data
    $exif = @exif_read_data($filePath);
    if ($exif === false) {
        $exif = []; // prevent warnings when accessing keys on false
    }

    // Extract specific EXIF fields, with fallback to 'Unknown' if missing
    $dateTaken = $exif['DateTimeOriginal'] ?? 'Unknown';
    $width     = $exif['COMPUTED']['Width']  ?? 'Unknown';
    $height    = $exif['COMPUTED']['Height'] ?? 'Unknown';

    // filesize() returns the file size in bytes, divide to get KB
    $fileSize  = round(filesize($filePath) / 1024) . ' KB';

    // Get the file name without the folder path
    $fileName = basename($filePath);

    // OUTPUT HTML CARD
    echo "
    <div class='card'>
        <img src='{$imgSrc}' alt='{$fileName}'>
        <h3>{$fileName}</h3>
        <p class='meta'>Size: {$width} x {$height}px</p>
        <p class='meta'>Weight: {$fileSize}</p>
        <p class='meta'>Date: {$dateTaken}</p>
        <p class='meta'>Thumb: {$thumbInfo}</p>
    </div>
    ";
}
?>

</div>
</body>
</html>