<?php
// 1. Connexion lel base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_db";
$port =3307;

$conn = new mysqli($servername, $username, $password, $dbname,$port);

if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

// 2. Njibou el data mel table reservations
$sql = "SELECT id, client_name, check_in, check_out, room_type, created_at FROM reservations ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Liste des Réservations</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px; }
        h1 { text-align: center; color: #333; }
        table { width: 90%; margin: 20px auto; border-collapse: collapse; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .status-badge { background: #28a745; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; }
    </style>
</head>
<body>

    <h1>Gestion des Réservations Hotel</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Type de Chambre</th>
                <th>Date de Réservation</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                // nkharijou el kol star b star (loop)
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id"] . "</td>
                            <td>" . $row["client_name"] . "</td>
                            <td>" . $row["check_in"] . "</td>
                            <td>" . $row["check_out"] . "</td>
                            <td>" . $row["room_type"] . "</td>
                            <td>" . $row["created_at"] . "</td>
                            <td><span class='status-badge'>Confirmé</span></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Aucune réservation trouvée.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div style="text-align: center;">
        <a href="test.php" style="text-decoration: none; color: #007bff;">← Retour au formulaire</a>
    </div>

</body>
</html>
<?php $conn->close(); ?>