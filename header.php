<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Socrates Bibliotheek</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>

<div class="topbar">

<div class="links">
<a href="index.php">Home</a>
<a href="collectie.php">Collectie</a>
</div>

<h1>Socrates</h1>

<div class="rechts">
<?php
if (isset($_SESSION['lid_id'])) {
    echo '<a href="account.php">Account</a>';
} else {
    echo '<a href="wordlid.php">Word lid</a>';
}
?>
<a href="contact.php">Contact</a>
</div>

</div>

</header>