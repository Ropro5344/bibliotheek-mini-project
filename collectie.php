<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bibliotheek-mini-project";

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

include "header.php";

?>

<form method="get">

<input type="text" name="zoek" placeholder="Zoek boek">
<input type="submit" value="Zoeken">

</form>

<a href="addbook.php">Boek toevoegen</a>

<h2>Collectie</h2>

<?php

$zoek = "";
if (isset($_GET["zoek"]) && $_GET["zoek"] != "") {
    $zoek = "%" . $_GET["zoek"] . "%";
    $stmt = $conn->prepare("SELECT * FROM boeken WHERE titel LIKE ? OR auteur LIKE ?");
    $stmt->execute([$zoek, $zoek]);
} else {
    $stmt = $conn->query("SELECT * FROM boeken");
}

$boeken = $stmt->fetchAll();

$rentIds = [];
if (isset($_SESSION['lid_id'])) {
    $lidId = $_SESSION['lid_id'];
    $rStmt = $conn->prepare("SELECT boek_id FROM leningen WHERE lid_id = ? AND datum_terug IS NULL");
    $rStmt->execute([$lidId]);
    $rows = $rStmt->fetchAll();
    foreach ($rows as $row) {
        $rentIds[] = $row['boek_id'];
    }
}

if (count($boeken) > 0) {
    echo "<table>";
    echo "<tr><th>Titel</th><th>Auteur</th><th>Genre</th><th>Jaar</th><th>Action</th></tr>";

    foreach ($boeken as $boek) {
        $canRent = false;
        if (isset($_SESSION['lid_id'])) {
            if (!in_array($boek['id'], $rentIds)) {
                $canRent = true;
            }
        }

        echo "<tr>";
        echo "<td>" . $boek['titel'] . "</td>";
        echo "<td>" . $boek['auteur'] . "</td>";
        echo "<td>" . $boek['genre'] . "</td>";
        echo "<td>" . $boek['jaar'] . "</td>";
        echo "<td>";
        if ($canRent) {
            echo "<a href='account.php?rent=" . $boek['id'] . "'>Rent</a>";
        } else if (isset($_SESSION['lid_id'])) {
            echo "Rented";
        }
        echo "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Geen resultaten gevonden";
}

include "footer.php";

?>