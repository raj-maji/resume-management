<?php

/*
|--------------------------------------------------------------------------
| Secure Session Settings
|--------------------------------------------------------------------------
*/

// Allow only cookies
ini_set('session.use_only_cookies', 1);

// Prevent JavaScript access to session cookie
ini_set('session.cookie_httponly', 1);

// Enable strict mode
ini_set('session.use_strict_mode', 1);

/*
|--------------------------------------------------------------------------
| Start Session
|--------------------------------------------------------------------------
*/

session_start();

/*
|--------------------------------------------------------------------------
| Database Configuration
|--------------------------------------------------------------------------
*/

$host = "localhost";
$username = "root";
$password = "";
$database = "resume_db";

/*
|--------------------------------------------------------------------------
| Create Database Connection
|--------------------------------------------------------------------------
*/

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

/*
|--------------------------------------------------------------------------
| Check Connection
|--------------------------------------------------------------------------
*/

if ($conn->connect_error) {

    die(
        "Connection Failed: " .
        $conn->connect_error
    );
}

/*
|--------------------------------------------------------------------------
| Set Character Encoding
|--------------------------------------------------------------------------
*/

$conn->set_charset("utf8");

/*
|--------------------------------------------------------------------------
| Set Timezone
|--------------------------------------------------------------------------
*/

date_default_timezone_set("Asia/Kolkata");

/*
|--------------------------------------------------------------------------
| Input Sanitization Function
|--------------------------------------------------------------------------
*/

function cleanInput($data)
{
    global $conn;

    $data = trim($data);

    $data = stripslashes($data);

    $data = htmlspecialchars(
        $data,
        ENT_QUOTES,
        'UTF-8'
    );

    $data = mysqli_real_escape_string(
        $conn,
        $data
    );

    return $data;
}

/*
|--------------------------------------------------------------------------
| Helper Function: Success Message
|--------------------------------------------------------------------------
*/

function showSuccess($message)
{
    return "
    <div class='success'>
        $message
    </div>
    ";
}

/*
|--------------------------------------------------------------------------
| Helper Function: Error Message
|--------------------------------------------------------------------------
*/

function showError($message)
{
    return "
    <div class='fail'>
        $message
    </div>
    ";
}

?>