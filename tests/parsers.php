<?php
spl_autoload_register(function ($c) { $p = __DIR__ . '/../src/' . str_replace('\\', '/', substr($c, strlen('MaitreAntho\\PlayerManager\\'))) . '.php'; if (is_file($p)) require $p; });
use MaitreAntho\PlayerManager\Games\{Parsers, Catalog};
$cases = [
 'source_status' => "hostname: x\n# userid name uniqueid connected ping loss state rate adr\n#      2 \"Alice B\" STEAM_1:0:12345 05:12 50 0 active 80000 1.2.3.4:27005\n#      3 \"Bot01\" BOT active\n",
 'goldsrc_status' => "#  1 \"Bob\" 2 STEAM_0:1:777 0 01:02:03 40 0 1.2.3.4:27005\n",
 'minecraft_list' => "There are 2 of a max of 20 players online: Alice, Bob_2",
 'zomboid_list' => "Players connected (2):\n-Alice\n-Bob\n",
 'sdtd_lp' => "0. id=171, Alice, pos=(1.0, 2.0, 3.0), rot=(0,0,0), remote=True, health=100, deaths=0, zombies=3, players=0, score=7, level=2, pltfmid=Steam_76561198000000001, crossid=EOS_0002abc, ip=1.2.3.4, ping=20\nTotal of 1 in the game",
 'ark_list' => "0. Alice, 0002a1b2c3d4e5f60718293a4b5c6d7e\n",
 'conan_list' => "Idx | Char name | Player name | User ID | Platform ID | Platform Name\n  0 | Conan | Alice | ABCD1234 | 7656119 | Steam\n",
 'palworld_csv' => "name,playeruid,steamid\nAlice,123456,76561198000000002\n",
 'factorio_list' => "Online players (2):\n  Alice (online)\n  Bob (online)\n",
 'terraria_list' => "Alice (1.2.3.4:5555)\n1 player connected.\n",
 'squad_list' => "----- Active Players -----\nID: 0 | Online IDs: EOS: 00020aed steam: 76561198000000003 | Name: Alice | Team ID: 1 | Squad ID: N/A | Is Leader: False | Role: USA_Rifleman_01\n----- Recently Disconnected Players [Max of 15] -----\n",
 'rust_json' => '[{"SteamID":"76561198000000004","DisplayName":"Alice","Ping":30,"ConnectedSeconds":120}]',
];
foreach ($cases as $k => $o) { echo str_pad($k, 16), json_encode(array_map(fn($p)=>[$p->name,$p->id], Parsers::parse($k, $o))), "\n"; }
foreach (['Paper', 'Velocity', 'Bedrock', 'FiveM', "Garry's Mod - Reworked", 'Counter-Strike 2', 'Rust Autowipe', 'Ark: Survival Evolved', 'ARK: Survival Ascended', 'Palworld Proton', 'Project Zomboid', '7 Days To Die', 'Valheim', 'tshock legacy', 'DayZ', 'Arma 3', 'Arma Reforger', 'Squad', 'Urban Terror', 'Xonotic', 'Teeworlds', 'Satisfactory', 'Enshrouded', 'Among Us', 'Factorio', 'Vanilla Minecraft', 'Sven Co-op'] as $egg) {
  $vars = $egg === 'Enshrouded' ? ['QUERY_PORT'] : [];
  $d = Catalog::detect($egg, '', $vars); echo str_pad($egg, 26), $d['key'] ?? '-', "\n";
}
