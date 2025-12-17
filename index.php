<?php

$file = fopen("input1.txt", "r");
$string = fread($file, filesize("input1.txt"));
fclose($file);

$string = explode("\n", $string);

$string = array_map("trim", $string);

echo "<pre>";
print_r($string);
echo "</pre>";  

$string = array_filter($string, function($value) {
    return $value != "";
});

echo "<pre>";
?>
