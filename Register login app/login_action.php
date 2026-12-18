<?php
session_start();
require_once('database.php');
$errors = [];




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['send'])) {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $sql = 'SELECT ID, username, password FROM usersdata WHERE username = ?';
            $stmt = mysqli_prepare($connection, $sql);
            mysqli_stmt_bind_param($stmt, 's', $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            if ($row == false) {
                $errors['errormsg'][] = 'Username/Password not found';
                $_SESSION['errormsg'] = $errors['errormsg'];
                header('Location: login.php');
                exit;
            } else {
                $verify = password_verify($password, $row['password']);

                if ($verify) {
                    session_regenerate_id(true);
                    $_SESSION['ID'] = $row['ID'];
                    header('location: dashboord.php');
                    exit();
                } else {
                    $errors['passworderror'][] = 'Username/Password not found';
                    $_SESSION['passworderror'] = $errors['passworderror'];
                    header('location: login.php');
                    exit();
                }
            }
        }
    } catch (mysqli_sql_exception $th) {
        error_log($th->getMessage());
        $_SESSION['database_error'] = 'Database connection error';
        header('Location: login.php');
        exit();
    }
}
