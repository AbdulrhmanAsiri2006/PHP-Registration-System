<?php
session_start();
if (empty($_SESSION['ID'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-color: rgba(59, 22, 22, 0.489);
        }

        h1 {
            color: white;
            text-align: center;
        }

        a {
            text-decoration: none;
            color: black;
            background-color: #eee;
            padding: 10px 20px;
            border-radius: 6px;
            position: absolute;
            left: 0;
            top: 0;
            margin: 10px;
        }
    </style>
</head>

<body>
    <h1>Hello There</h1>
    <a href="logout.php">Log out</a>
</body>

</html>