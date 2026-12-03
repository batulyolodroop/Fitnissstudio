<?php
session_start();
?>

<?php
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

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($conn)){
  $E_Mail = trim($_POST['E_Mail'] ?? '');
  $Passwort = trim($_POST['Passwort'] ?? ''); 

 if (!empty($E_Mail) && !empty($Passwort) ) {
  
try {
  
  $stmt = $conn ->prepare ("SELECT * FROM tbl_Mitarbeiter WHERE E_Mail = :E_Mail");
  $stmt -> bindParam(':E_Mail',$E_Mail, PDO::PARA:_STR)
  $stmt->execute();
  $user = $stmt->fetch(PDO::FETCH_ASSOC)

 if ($user && password_verify($Passwort, $user['Passwort']) && $user['Rolle'] == 'Mitarbeiter') {
    $_SESSION['Mitarbeiter'] = true;
    $_SESSION['User_id'] = $user['PK_Mitarbeiter']
    header('Location: index.php')
    else {
        $message = 'Anmeldedaten Ungültig'
    }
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
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

<form method="post" action="login.php">

<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button type="submit">Login</button>

</form>
</body>
</html>

<?php

// if($_POST["username"] == "admin" && $_POST["password"] == "1234") {
//   $_SESSION["username"] = $_POST["username"];
// }


// Output session variables that were set on previous page
if(isset($_SESSION["username"]) && isset($_SESSION["password"])) {
  echo "username is " . $_SESSION["username"] . ".<br>";
  echo "password is " . $_SESSION["password"] . ".";
} else {
  echo "No username or password found.";
}
?>