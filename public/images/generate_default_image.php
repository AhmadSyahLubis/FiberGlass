<?php
// Create a blank image
$width = 400;
$height = 300;
$image = imagecreatetruecolor($width, $height);

// Allocate colors
$bgColor = imagecolorallocate($image, 240, 240, 240);
$textColor = imagecolorallocate($image, 120, 120, 120);
$borderColor = imagecolorallocate($image, 200, 200, 200);

// Fill the background
imagefill($image, 0, 0, $bgColor);

// Add a border
imagerectangle($image, 0, 0, $width-1, $height-1, $borderColor);

// Add text
$text = "UD. GENERASI FIBERGLASS";
$font = 5; // Built-in font
$textWidth = imagefontwidth($font) * strlen($text);
$textX = ($width - $textWidth) / 2;
$textY = $height / 2 - 10;

imagestring($image, $font, $textX, $textY, $text, $textColor);

// Set the content type header
header('Content-Type: image/jpeg');

// Output the image
imagejpeg($image, 'default-product.jpg', 90);

// Free up memory
imagedestroy($image);
?>
