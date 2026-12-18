<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form action="login_action.php" method="post">

        <div class="inscont">
            <div class="reg-form">
                <?php if (isset($_SESSION['database_error'])) {
                    echo "<h1>{$_SESSION['database_error']}</h1>";
                } ?>
                <h1 class="login-header">Login Page</h1>
                <?php if (isset($_SESSION['errormsg'])) {
                    foreach ($_SESSION['errormsg'] as $key => $value) {
                        echo "<h3 class=errormsg>{$value}</h3>";
                    }
                } ?>
                <?php if (isset($_SESSION['passworderror'])) {
                    foreach ($_SESSION['passworderror'] as $key => $value) {
                        echo "<h3 class=errormsg>{$value}</h3>";
                    }
                } ?>
                <input type="text" name="username" id="" placeholder="User name">
                <input type="password" name="password" id="" placeholder="password">
                <div class="center">
                    <a href="index.php">Register</a>
                </div>
                <input type="submit" name="send" value="Send">

            </div>
        </div>
        <?php

        if (isset($_SESSION['errormsg'])) {
            unset($_SESSION['errormsg']);
        }
        if (isset($_SESSION['passworderror'])) {
            unset($_SESSION['passworderror']);
        }
        if (isset($_SESSION['database_error'])) {
            unset($_SESSION['database_error']);
        }

        ?>
    </form>
</body>

</html>