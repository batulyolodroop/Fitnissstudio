

<?php
echo 'Argon2i hash: ' . password_hash('Admin', PASSWORD_ARGON2I);


if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $E_Mail = trim($_POST['E_Mail'] ?? '');
  $Passwort = trim($_POST['Passwort'] ?? ''); 

 if (!empty($E_Mail) && !empty($Passwort) ) {

$host = 'localhost';
$db   = 'db_6it24g1_db1';
$user = 'db_6it24g1_db1';
$pass = 'Fitnessstudios1234';

try {
  $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
  die("Could not connect. " . $e->getMessage());
}
  
try {
  
  $stmt = $conn ->prepare ("SELECT * FROM tbl_Mitarbeiter WHERE E_Mail = :E_Mail");
  $stmt -> bindParam(':E_Mail',$E_Mail, PDO::PARA:_STR)
  $stmt->execute();
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

 if ($user && password_verify($Passwort, $user['Passwort']) && $user['Rolle'] == 'Mitarbeiter') {
    session_start();   
    $_SESSION['Mitarbeiter'] = true;
    $_SESSION['User_id'] = $user['PK_Mitarbeiter']
    header('Location: index.php')
    
 }

 else {
        $message = 'Anmeldedaten Ungültig'
    }
  
  
} catch(PDOException $e) {
  $message = 'Fehler'
  echo "Error: " . $e->getMessage();
}

 }
  else {
      $message = 'Ausfühlen bitter'
  }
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

<form method="post" action="login.php">

<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button type="submit" name = "login" >Login</button>

</form>
</body>
</html>

