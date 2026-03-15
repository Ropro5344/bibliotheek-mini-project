<?php
include "header.php";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bibliotheek-mini-project";

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$query = $conn->query("SELECT * FROM boeken ORDER BY id DESC LIMIT 4");
$recentBooks = $query->fetchAll();
?>

<h2>Trending</h2>

<?php
if (count($recentBooks) == 0) {
    echo "<p>Er zijn nog geen boeken toegevoegd.</p>";
} else {
    foreach ($recentBooks as $boek) {
        echo "<div class=\"box\">";
        echo "<strong>" . htmlspecialchars($boek['titel']) . "</strong><br>";
        echo htmlspecialchars($boek['auteur']) . "<br>";
        echo htmlspecialchars($boek['genre']);
        echo "</div>";
    }
}

include "footer.php";
?>