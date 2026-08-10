<?php
$servername = "localhost";
$username   = "dionesoftware";
$password   = "Nk9A8vcMP8q0hUW";
$dbname     = "Job_Fair";
// $servername = "localhost";
// $username   = "root";
// $password   = "";
// $dbname     = "Job_Fair";

$conn = mysqli_connect($servername, $username, $password);
if (!$conn) {
    die(json_encode(
            [
                'status'  => 'error',
                'message' => 'Connection failed: ' . mysqli_connect_error()
            ]
        ));
}

$createDbQuery = "CREATE DATABASE IF NOT EXISTS `$dbname`";
if (!mysqli_query($conn, $createDbQuery)) {
    die(json_encode(
            [
                'status'  => 'error',
                'message' => 'Error creating database: ' . mysqli_error($conn)
            ]
        ));
}

mysqli_select_db($conn, $dbname);

//function for checking email domain 
function isEmailDomainValid($email)
{
    $domain = substr(strrchr($email, "@"), 1);
    if (function_exists('checkdnsrr')) {
        if (checkdnsrr($domain, "MX")) return true;
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            exec("nslookup -type=MX " . escapeshellarg($domain), $output);
            foreach ($output as $line) {
                if (stripos($line, 'mail exchanger') !== false) {
                    return true;
                }
            }
        }
        return false;
    }
    return true;
}
