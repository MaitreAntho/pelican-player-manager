<?php
spl_autoload_register(function ($c) { $p = __DIR__ . '/../src/' . str_replace('\\', '/', substr($c, strlen('MaitreAntho\\PlayerManager\\'))) . '.php'; if (is_file($p)) require $p; });
use MaitreAntho\PlayerManager\Games\Catalog;
$eggs = json_decode(file_get_contents(__DIR__ . '/eggs-flat.json'), true); $count = []; $seen = [];
foreach ($eggs as $e) { $d = Catalog::detect($e['name'], $e['startup'], $e['vars'], $e['image']); $k = $d['key'] ?? '-'; $count[$k] = ($count[$k] ?? 0) + 1; $key = $e['dir'].'|'.$k; if (!isset($seen[$key])) { $seen[$key]=1; echo str_pad($k, 18), str_pad($e['dir'], 28), $e['name'], "\n"; } }
arsort($count); echo json_encode($count), "\n";
