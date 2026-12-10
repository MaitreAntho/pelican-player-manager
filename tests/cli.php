<?php
// Banc d'essai en ligne de commande : php tests/cli.php <Protocole> <hôte> <port> [mot de passe] [commande]
spl_autoload_register(function ($c) {
    $p = __DIR__ . '/../src/' . str_replace('\\', '/', substr($c, strlen('MaitreAntho\\PlayerManager\\'))) . '.php';
    if (is_file($p)) require $p;
});
use MaitreAntho\PlayerManager\Protocols\Endpoint;
[$_, $proto, $host, $port] = $argv + [null, null, null, null];
$class = 'MaitreAntho\\PlayerManager\\Protocols\\' . $proto;
$e = new Endpoint($host, (int) $port, 3.0);
$o = new $class();
$t = microtime(true);
try {
    if (isset($argv[5])) { echo $o->command($e, $argv[4], $argv[5]), "\n"; }
    elseif (isset($argv[4])) { $r = $o->players($e, $argv[4]); echo json_encode($r->toArray(), JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE), "\n"; }
    else { $r = $o->query($e); echo json_encode($r->toArray(), JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE), "\n"; }
} catch (Throwable $x) { echo get_class($x), ': ', $x->getMessage(), "\n"; }
printf("(%.0f ms)\n", (microtime(true)-$t)*1000);
