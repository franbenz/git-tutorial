<?php

$file = fopen("input.txt", "r");
$string = fread($file, filesize("input.txt"));
fclose($file);

$string = explode("\n", $string);

$string = array_map("trim", $string);

?>
