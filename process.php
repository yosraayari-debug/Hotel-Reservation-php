<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);

// 1. Connexion à la base de données
$servername = "localhost";
$username = "root"; // Par défaut sur XAMPP
$password = "";     // Par défaut vide sur XAMPP
$dbname = "hotel_db";
$port =3307;

$conn = new mysqli($servername, $username, $password, $dbname,$port);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

// 2. Vérifier si le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"]=="POST") {
    
    
    // Thabbet mel les noms mte' el variables mteek hne
    $name = $_POST['client_name'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $room_type = $_POST['room_type'];

    $sql = "INSERT INTO reservations (client_name, check_in, check_out, room_type) 
            VALUES ('$name', '$check_in', '$check_out', '$room_type')";

    header("refresh:3;url=test.php"); 
echo "Réservation confirmée! Vous allez être redirigé...";
}