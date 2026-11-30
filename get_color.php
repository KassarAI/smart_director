<?php
$img = imagecreatefrompng('webroot/img/logo.png');
$width = imagesx($img);
$height = imagesy($img);

$r = 0;
$g = 0;
$b = 0;
$total = 0;
for ($x = 0; $x < $width; $x++) {
    for ($y = 0; $y < $height; $y++) {
        $color = imagecolorat($img, $x, $y);
        $alpha = ($color >> 24) & 0x7F;
        if ($alpha < 127) {
            $r += ($color >> 16) & 0xFF;
            $g += ($color >> 8) & 0xFF;
            $b += $color & 0xFF;
            $total++;
        }
    }
}
if ($total > 0) {
    $r = round($r / $total);
    $g = round($g / $total);
    $b = round($b / $total);
    echo sprintf('#%02x%02x%02x', $r, $g, $b);
} else {
    echo "#000000";
}
