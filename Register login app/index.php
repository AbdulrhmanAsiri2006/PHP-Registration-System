<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register page</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form action="register_action.php" method="post">
        <div class="inscont">
            <div class="reg-form">
                <?php
                if (isset($_SESSION['database_error'])) {
                    echo "<h1>{$_SESSION['database_error']}</h1>";
                }
                if (isset($_SESSION['duplicate'])) {
                    echo "<h1>{$_SESSION['duplicate']}</h1>";
                }
                ?>
                <h1 class="reg-header">Register Page</h1>
                <!-- <input type="text" name="id" placeholder="ID"> -->
                <?php
                if (isset($_SESSION['errors'])) {
                    if (isset($_SESSION['errors']['username'])) {
                        foreach ($_SESSION['errors']['username'] as $key => $value) {
                            echo "<h3 class=errormsg>{$value}</h3>";
                        }
                    }
                }
                ?>
                <input type="text" name="username" placeholder="User name" value="<?php $str = $_SESSION['old_input']['username'] ?? '';
                            echo htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); ?>">
                <?php
                if (isset($_SESSION['errors'])) {
                    if (isset($_SESSION['errors']['email'])) {
                        foreach ($_SESSION['errors']['email'] as $key => $value) {
                            echo "<h3 class=errormsg>{$value}</h3>";
                        }
                    }
                }
                ?>
                <input type="text" name="email" placeholder="Email" value="<?php $str = $_SESSION['old_input']['email'] ?? '';
                            echo htmlspecialchars($str, ENT_QUOTES, 'UTF-8') ?>">

                <?php
                if (isset($_SESSION['errors'])) {
                    if (isset($_SESSION['errors']['b_date'])) {
                        foreach ($_SESSION['errors']['b_date'] as $key => $value) {
                            echo "<h3 class=errormsg>{$value}</h3>";
                        }
                    }
                }
                ?>
                <input type="date" name="b_date" lang="en" value="<?php
                                                                    echo htmlspecialchars(
                                                                        $_SESSION['old_input']['user_b_date'] ?? '',
                                                                        ENT_QUOTES,
                                                                        'UTF-8'
                                                                    );
                                                                    ?>">
                <?php
                if (isset($_SESSION['errors'])) {
                    if (isset($_SESSION['errors']['pass'])) {
                        foreach ($_SESSION['errors']['pass'] as $key => $value) {
                            echo "<h3 class=errormsg>{$value}</h3>";
                        }
                    }
                }
                ?>
                <input type="password" name="pass" placeholder="Password">
                <?php
                if (isset($_SESSION['errors'])) {
                    if (isset($_SESSION['errors']['con_pass'])) {
                        foreach ($_SESSION['errors']['con_pass'] as $key => $value) {
                            echo "<h3 class=errormsg>{$value}</h3>";
                        }
                    }
                }
                ?>
                <input type="password" name="con_pass" placeholder="Confiem password">
                <?php
                if (isset($_SESSION['errors'])) {
                    if (isset($_SESSION['errors']['terms_conditions'])) {
                        foreach ($_SESSION['errors']['terms_conditions'] as $key => $value) {
                            echo "<h3 class=errormsg>{$value}</h3>";
                        }
                    }
                }
                ?>
                <div class="center">
                    <input type="checkbox" name="TermsConditions" id="TC" class="tc" value="accepted" <?php if (($_SESSION['old_input']['accepted'] ?? '') === 'accepted') {
                                                                                                            echo 'checked';
                                                                                                        } ?>>
                    <label for="TC">Terms & Conditions</label>

                    <a href="login.php">Login</a>

                </div>

                <input type="submit" value="Save" name="save" class="submit">

                <?php
                // if (isset($_SESSION['success'])) {
                //     echo '<h1 class=suc>' . $_SESSION['success'] . '</h1>';
                //     unset($_SESSION['success']);
                // }
                ?>
            </div>
        </div>

        <?php

        if (isset($_SESSION['errors'])) {
            unset($_SESSION['errors']);
        }
        if (isset($_SESSION['old_input'])) {
            unset($_SESSION['old_input']);
        }
        if (isset($_SESSION['database_error'])) {
            unset($_SESSION['database_error']);
        }
        if (isset($_SESSION['duplicate'])) {
            unset($_SESSION['duplicate']);
        }
        ?>

    </form>

</body>

</html>