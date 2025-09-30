<?php
// Database connection
function db_connect() {
    $mysqli = new mysqli("localhost", "root", "", "scholarship_db");
    if ($mysqli->connect_errno) {
        die("Database connection failed: " . $mysqli->connect_error);
    }
    $mysqli->set_charset("utf8mb4");
    return $mysqli;
}
?>
