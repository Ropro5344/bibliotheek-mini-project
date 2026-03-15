<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bibliotheek-mini-project";

$conn = new PDO("mysql:host=$servername;dbname=$dbname",$username,$password);

$titel = "";
$auteur = "";
$genre = "";
$jaar = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titel = trim($_POST["titel"]);
    $auteur = trim($_POST["auteur"]);
    $genre = trim($_POST["genre"]);
    $jaar = trim($_POST["jaar"]);

    $errors = [];

    if (empty($titel)) {
        $errors[] = "Titel is verplicht";
    }
    if (!preg_match('/^[a-zA-Z\s]+$/', $auteur)) {
        $errors[] = "Auteur mag alleen letters bevatten";
    }
    if (!preg_match('/^[a-zA-Z\s]+$/', $genre)) {
        $errors[] = "Genre mag alleen letters bevatten";
    }
    if (!preg_match('/^\d{4}$/', $jaar)) {
        $errors[] = "Jaar moet precies 4 cijfers bevatten";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO boeken (titel,auteur,genre,jaar) VALUES (?,?,?,?)");
        $stmt->execute([$titel, $auteur, $genre, $jaar]);

        echo "<p>Boek toegevoegd</p>";
    } else {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
    }
}

include "header.php";

?>

<script>

function checkForm(){

let titel = document.forms["boekForm"]["titel"].value;

if(titel == ""){

alert("Titel is verplicht");
return false;

}

}

</script>

<h2>Boek toevoegen</h2>

<form name="boekForm" method="post" onsubmit="return checkForm()">

Titel  
<input type="text" name="titel" required>
<br><br>

Auteur  
<input type="text" name="auteur" required>
<br><br>

Genre  
<input type="text" name="genre" required>
<br><br>

Jaar  
<input type="number" name="jaar">

<br><br>

<input type="submit" value="Toevoegen">

</form>

<?php include "footer.php"; ?>