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

try {
  $sql = "SELECT  Tbl_Trainer.Vorname , Tbl_Trainer.Nachname , Tbl_Trainer.Qualifikation , Tbl_Trainer.Spezialisierung FROM Tbl_Trainer ";
  // Prepare the SQL query template
  $stmt = $conn->prepare($sql);
  $stmt->execute([]);
  $Trainer = $stmt->fetchALL();

  
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$stmt = null;
$conn = null;
?> 


<!DOCTYPE html>
<html lang="de">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<table border = 10>
<tr>
<th>Vorname</th>
<th>Nachname</th>
<th>Qualifikation</th>
<th>Spezialisierung</th>
</tr>

<?php 
foreach($Trainer as $Train)
{
?>
<tr>
<td><?= $Train['Vorname'];?></td>
    <td><?= $Train['Nachname'];?></td>
        <td><?= $Train['Qualifikation'];?></td>
            <td><?= $Train['Spezialisierung'];?></td>
</tr>
<?php } ?>

</table>
</body>
</html>

