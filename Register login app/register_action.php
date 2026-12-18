<?php
require_once 'database.php';
session_start();
$errors = [];
$userinfo = [];





if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save'])) {
        /* Username Start */
        $username = trim($_POST['username'] ?? '');
        $pattren = '/^\w{7,22}$/';
        if ($username === '') {
            $errors['username'][] = 'Username must be entered';
        } elseif (mb_strlen($username) > 22 || mb_strlen($username) < 7) {
            $errors['username'][] = 'Username leters must be beteewn 7 and 22';
        } elseif (preg_match($pattren, $username) === 0) {
            $errors['username'][] = 'Invalid username';
        }
        /* Username End */




        /* Email Start */
        $useremail = trim($_POST['email'] ?? '');
        $email = filter_var($useremail, FILTER_VALIDATE_EMAIL);
        if ($useremail === '') {
            $errors['email'][] = 'The email must be entered';
        } elseif ($email === false) {
            $errors['email'][] = 'Invalid email';
        }
        /* Email end */

        /* Check email and username in the database */
        if (empty($errors)) {
            $sql = "SELECT username, email FROM usersdata WHERE username = ? OR email = ?";
            $stmt = mysqli_prepare($connection, $sql);
            mysqli_stmt_bind_param($stmt, 'ss', $username, $email);
            $query = mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);


            while ($row = mysqli_fetch_assoc($result)) {

                if ($row['username'] === $username) {
                    $errors['username'][] = 'Username exists';
                }
                if ($row['email'] === $email) {
                    $errors['email'][] = 'Email exists';
                }
            }

            mysqli_stmt_close($stmt);
        }
        /* Check email and username in the database */




        /* Birth date start */
        $user_b_date = trim($_POST['b_date'] ?? '');
        if ($user_b_date === '') {
            $errors['b_date'][] = 'Birth date must be entered';
        } else {
            $parts = explode('-', $user_b_date);
            if (count($parts) !== 3) {
                $errors['b_date'][] = 'Invalid birth date';
            } else {
                $year = $parts[0];
                $month = $parts[1];
                $day = $parts[2];
                if (!checkdate((int)$month, (int)$day, (int)$year)) {
                    $errors['b_date'][] = 'Invalid birth date';
                } elseif ((int)$year > 2010 || (int)$year < 1985) {
                    $errors['b_date'][] = 'Birth date is out of the range';
                }
            }
        }
        
        /* Birth date end */

        /** PASSWORD START */
        $userpassword = $_POST['pass'] ?? '';
        $pattren = '/^[\w@*$]{8,20}$/';
        $hash_pass = null;
        if ($userpassword === '') {
            $errors['pass'][] = 'The password must be entered';
        } elseif (strlen($userpassword) < 8 || strlen($userpassword) > 20) {
            $errors['pass'][] = 'The chars must be between 8 and 20';
        } elseif (!preg_match($pattren, $userpassword)) {
            $errors['pass'][] = 'Invalid password';
        } else {
            $hash_pass = password_hash($userpassword, PASSWORD_DEFAULT);
        }
        /** PASSWORD end */

        /* con pass start */
        $con_pass = $_POST['con_pass'] ?? '';
        if ($con_pass === '') {
            $errors['con_pass'][] = 'Confirm passwor filed must be entered';
        } elseif ($con_pass !== $userpassword) {
            $errors['con_pass'][] = "You can't enter a differen password";
        } elseif (mb_strlen($con_pass) > 20 || mb_strlen($con_pass) < 8) {
            $errors['con_pass'][] = 'The chars must be between 8 and 20';
        }
        /* con pass end */



        $termsConditions = $_POST['TermsConditions'] ?? null;
        if ($termsConditions !== 'accepted') {
            $errors['terms_conditions'][] = 'You have not agreed to the terms and conditions';
        }



        $errors_total = 0;
        foreach ($errors as $field => $error_msgs) {
            $errors_total += count($error_msgs);
        }



        if ($errors_total > 0) {
            $_SESSION['errors'] = $errors;

            $_SESSION['old_input'] = [
                'username' => $username,
                'email' => $useremail,
                'user_b_date' => $user_b_date,
                'accepted' => $termsConditions
            ];

            header('Location: index.php');
            exit;
        } else {
            $userinfo['username'] = $username;
            $userinfo['email'] = $email;
            $userinfo['user_b_date'] = $user_b_date;
            $userinfo['userpassword'] = $hash_pass;
            $userinfo['tremsconditions'] = true;
            $userinfo['trmsver'] = '1.1';

            try {
                $sql = "INSERT INTO usersdata(username, email, birth_date, password,terms_conditions,terms_version) VALUES(?,?,?,?,?,?)";
                $stmt = mysqli_prepare($connection, $sql);
                mysqli_stmt_bind_param($stmt, 'ssssis', $userinfo['username'], $userinfo['email'], $userinfo['user_b_date'], $userinfo['userpassword'], $userinfo['tremsconditions'], $userinfo['trmsver']);
                $result = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            } catch (mysqli_sql_exception $th) {
                if ($th->getCode() === 1062) {
                    $_SESSION['duplicate'] = 'Duplicate username or email';
                    header('Location: index.php');
                    exit();
                } else {
                    error_log($th->getMessage());
                    $_SESSION['database_error'] = 'Database connection error';
                    header('Location: index.php');
                    exit();
                }
            }

            // $_SESSION['success'] = 'success';

            header('Location: login.php');
            exit;
        }

        /** */
    }
}
