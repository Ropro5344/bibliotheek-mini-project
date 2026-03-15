<?php
include "header.php";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bibliotheek-mini-project";

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $naam = trim($_POST["naam"]);
    $achternaam = trim($_POST["achternaam"]);
    $email = trim($_POST["email"]);
    $wachtwoord = password_hash($_POST["wachtwoord"], PASSWORD_DEFAULT);

    $errors = [];

    if (empty($naam)) {
        $errors[] = "Naam is verplicht.";
    }
    if (empty($achternaam)) {
        $errors[] = "Achternaam is verplicht.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Ongeldig email adres.";
    }
    if (strlen($_POST["wachtwoord"]) < 6) {
        $errors[] = "Wachtwoord moet minimaal 6 karakters bevatten.";
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM leden WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "Email adres is al in gebruik.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO leden (naam, achternaam, email, wachtwoord) VALUES (?, ?, ?, ?)");
        $stmt->execute([$naam, $achternaam, $email, $wachtwoord]);

        $lid_id = $conn->lastInsertId();

        $_SESSION['lid_id'] = $lid_id;
        $_SESSION['naam'] = $naam;
        $_SESSION['achternaam'] = $achternaam;
        $_SESSION['email'] = $email;

        header("Location: index.php");
        exit();
    } else {
        echo "<ul style='color: red;'>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    }
}
?>

<h2>Word lid</h2>

<form method="post">
    Naam: <input type="text" name="naam" required><br><br>
    Achternaam: <input type="text" name="achternaam" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Wachtwoord: <input type="password" name="wachtwoord" required><br><br>
    <input type="submit" value="Registreren">
</form>

<?php include "footer.php"; ?>