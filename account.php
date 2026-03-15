<?php
include "header.php";

if (!isset($_SESSION['lid_id'])) {
    header("Location: wordlid.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bibliotheek-mini-project";

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$conn->exec("CREATE TABLE IF NOT EXISTS leningen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lid_id INT NOT NULL,
    boek_id INT NOT NULL,
    datum_uit DATETIME DEFAULT CURRENT_TIMESTAMP,
    datum_terug DATETIME NULL
)");

if (isset($_GET['rent'])) {
    $boek_id = intval($_GET['rent']);
    $lid_id = intval($_SESSION['lid_id']);

    $stmt = $conn->prepare("INSERT INTO leningen (lid_id, boek_id) VALUES (?, ?)");
    $stmt->execute([$lid_id, $boek_id]);

    header("Location: account.php");
    exit();
}

if (isset($_GET['return'])) {
    $lening_id = intval($_GET['return']);
    $lid_id = intval($_SESSION['lid_id']);

    $stmt = $conn->prepare("UPDATE leningen SET datum_terug = NOW() WHERE id = ? AND lid_id = ?");
    $stmt->execute([$lening_id, $lid_id]);

    header("Location: account.php");
    exit();
}

echo "<h2>Account</h2>";

echo "<div>";
echo "<p>Welkom, " . $_SESSION['naam'] . " " . $_SESSION['achternaam'] . "</p>";
echo "<p>Email: " . $_SESSION['email'] . "</p>";
echo "</div>";

echo "<h3>Uw leningen</h3>";

$stmt = $conn->prepare("SELECT l.id, b.titel, b.auteur, l.datum_uit FROM leningen l JOIN boeken b ON l.boek_id = b.id WHERE l.lid_id = ? AND l.datum_terug IS NULL");
$stmt->execute([$_SESSION['lid_id']]);
$leningen = $stmt->fetchAll();

if (count($leningen) > 0) {
    echo "<table>";
    echo "<tr><th>Titel</th><th>Auteur</th><th>Datum uit</th><th>Action</th></tr>";
    foreach ($leningen as $lening) {
        echo "<tr>";
        echo "<td>" . $lening['titel'] . "</td>";
        echo "<td>" . $lening['auteur'] . "</td>";
        echo "<td>" . $lening['datum_uit'] . "</td>";
        echo "<td><a href='account.php?return=" . $lening['id'] . "'>Return</a></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Geen actieve leningen.</p>";
}

include "footer.php";
?>