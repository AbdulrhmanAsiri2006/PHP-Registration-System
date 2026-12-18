<?php
$server = ''; /* Server name */
$username = ''; /* Database username */
$password = ''; /* Database password */
$db_name = 'register_app_database';
$port = 0; /* MySQL port */

$connection = null;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $connection = mysqli_connect($server, $username, $password, $db_name, $port);
} catch (mysqli_sql_exception $th) {
    error_log($th->getMessage());
    $_SESSION['database_error'] = 'Database connection error';
    header('Location: index.php');
    exit();
}
