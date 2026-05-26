<?php

$conn = new mysqli("localhost", "root", "", "signup_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password != $confirm_password) {
    echo "Passwords do not match";
    exit();
}

$sql = "INSERT INTO users (full_name, email, password)
VALUES ('$full_name', '$email', '$password')";

if ($conn->query($sql) === TRUE) {

    header("Location: Login_Page.html");
    exit();

} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>