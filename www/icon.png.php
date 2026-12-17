<?php

// fGrid, 2log.
$min_f = 0;
$max_f = 9;
$default_f = 4;

$f = $default_f;
if (isset($_GET['f']) && is_string($_GET['f'])) {
    $value = filter_var($_GET['f'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min_f, 'max_range' => $max_f],
    ]);
    if ($value !== false) {
        $f = $value;
    }
}

$size = 2 ** $f;
$img = imagecreatetruecolor($size, $size);
imagefill($img, 0, 0, 0);

$y = 0;
while ($y < $size) {
    $pow = mt_rand($min_f, $f);
    $h = 2 ** $pow;
    $c = imagecolorallocate($img, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255));
    imagefilledrectangle($img, 0, $y, $size - 1, min($size - 1, $y + $h - 1), $c);
    $y += $h;
}

header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
