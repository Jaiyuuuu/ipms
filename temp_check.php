<?php
require 'vendor/autoload.php';
$c = 'App\\Http\\Controllers\\DashboardController';
var_dump(class_exists($c));
var_dump(method_exists($c, 'admin'));
var_dump(in_array('admin', get_class_methods($c)));
$r = new ReflectionClass($c);
var_dump($r->getFileName());
var_dump(array_map(function($m){return $m->getName();}, $r->getMethods()));

$path = __DIR__ . '/app/Http/Controllers/DashboardController.php';
$contents = file_get_contents($path);
echo "---FILE CONTENTS---\n";
echo $contents;
echo "---HEX DUMP LINE 1..10---\n";
$lines = explode("\n", $contents);
foreach (range(0, min(9, count($lines)-1)) as $i) {
    $line = $lines[$i];
    $hex = implode(' ', array_map(function($c){return sprintf('%02X', ord($c));}, str_split($line)));
    echo sprintf("%d: %s\nHEX: %s\n", $i+1, $line, $hex);
}
