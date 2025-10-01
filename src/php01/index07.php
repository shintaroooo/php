<?php
function triangle($base, $height) {
    return $base * $height / 2;
}

function quadrilateral($width, $height) {
    return $width * $height;
}

function trapezoid($top, $bottom, $height) {
    return ($top + $bottom) * $height / 2;
}

echo triangle(10, 5);
echo "<br />";
echo quadrilateral(10, 5);
echo "<br />";
echo trapezoid(10, 5, 7);