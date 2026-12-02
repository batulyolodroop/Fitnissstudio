<?php 
$host = 'localhost';
$db   = 'db_6it24g1_db1';
$user = 'db_6it24g1_db1';
$pass = 'Fitnessstudios1234'; 

$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $conn = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    die("Datenbankverbindung fehlgeschlagen: " . $e->getMessage());
}

include('zusatz/session.php');

try {
  $sql = "SELECT Tbl_Mitglied.PK_Mitglieder, Tbl_Mitglied.Vorname, Tbl_Mitglied.Nachname, Tbl_Mitgliedschaft.Name, Tbl_Mitgliedschaft.Laufzeit, 
          Tbl_Mitgliedschaft.Kündigungsfrist, Tbl_Mitgliedschaft.Status, Tbl_Trainingsplan.Bezeichnung FROM Tbl_Mitglied
          LEFT JOIN ztbl_MitgliedMitgliedschaft ON ztbl_MitgliedMitgliedschaft.FK_Mitglied = Tbl_Mitglied.PK_Mitglieder
          LEFT JOIN Tbl_Mitgliedschaft ON ztbl_MitgliedMitgliedschaft.FK_Mitgliedschaft = Tbl_Mitgliedschaft.PK_Mitgliedschaft
          LEFT JOIN ztbl_TrainingsplanMitglied ON ztbl_TrainingsplanMitglied.FK_Mitglieder = Tbl_Mitglied.PK_Mitglieder
          LEFT JOIN Tbl_Trainingsplan ON ztbl_TrainingsplanMitglied.FK_Trainingsplan = Tbl_Trainingsplan.PK_Trainingsplan";
  // Execute the SQL query
  $result = $conn->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
    echo "<table><tr><th>ID</th><th>Vorname</th><th>Nachname</th><th>Mitgliedschaft</th><th>Laufzeit</th><th>Kündigungsfrist</th><th>Status</th><th>Bezeichnung</th></tr>";
    // Output data of each row
    while($row = $result->fetch()) {
      echo "<tr>";
      echo "<td>" . $row['PK_Mitglieder'] . "</td>";
      echo "<td>" . $row['Vorname'] . "</td>";
      echo "<td>" . $row['Nachname'] . "</td>";
      echo "<td>" . $row['Name'] . "</td>";
      echo "<td>" . $row['Laufzeit'] . "</td>";
      echo "<td>" . $row['Kündigungsfrist'] . "</td>";
      echo "<td>" . $row['Status'] . "</td>";
      echo "<td>" . $row['Bezeichnung'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
    unset($result);
  } else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$conn = null;

?>
