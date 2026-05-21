<?php
require_once 'config.php';

echo "<h2>Checking Database Content</h2>";

// Check users
echo "<h3>Users Table:</h3>";
$result = $pdo->query("SELECT COUNT(*) as count FROM users");
$count = $result->fetch()['count'];
echo "Total users: " . $count . "<br>";

// Check games
echo "<h3>Games Table:</h3>";
$result = $pdo->query("SELECT * FROM games");
$games = $result->fetchAll(PDO::FETCH_ASSOC);
echo "Total games: " . count($games) . "<br>";
foreach ($games as $game) {
    echo "- " . $game['title'] . " | URL: " . ($game['game_url'] ?? 'KOSONG') . "<br>";
}

// Check materi
echo "<h3>Materi Table:</h3>";
$result = $pdo->query("SELECT * FROM materi");
$materi = $result->fetchAll(PDO::FETCH_ASSOC);
echo "Total materi: " . count($materi) . "<br>";
foreach ($materi as $m) {
    echo "- " . $m['judul'] . "<br>";
}

// Check library
echo "<h3>Library Table:</h3>";
$result = $pdo->query("SELECT * FROM library");
$lib = $result->fetchAll(PDO::FETCH_ASSOC);
echo "Total library: " . count($lib) . "<br>";
foreach ($lib as $l) {
    echo "- " . $l['title'] . "<br>";
}

echo "<br><a href='game.php'>Back to Games</a>";
?>
