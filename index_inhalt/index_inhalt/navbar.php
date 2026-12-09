<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>

    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        h1 {
            margin-left: 90px;
        }

        .sidebar {
            width: 70px;
            height: 100vh;
            background: black;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar a {
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-decoration: none;
            font-size: 25px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: grey;
        }

        .menu {
            margin-left: 70px;
            padding: 15px;
            background: #555;
            color: white;
        }
    </style>

</head>

<body>
    
<h1>dtfdg</h1>


<div class="sidebar" >
    
  <a href="#"><i class="fa fa-bars"></i></a>
  <a href="#" ><i class="fa fa-sign-in"></i></a>
  <a href="#" ><i class="fa fa-users"></i></a>
  <a href="#" ><i class="fa-solid fa-dumbbell"></i></a>
  <a href="#" ><i class="fa fa-globe"></i></a>
</div>
  













</body>
</html>