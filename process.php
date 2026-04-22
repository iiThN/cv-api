<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");




$conn = new mysqli("localhost", "root", "", "cv_database");

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['name'])) {
  echo json_encode(["message" => "Name is required"]);
  exit();
}

if (empty($data['email'])) {
  echo json_encode(["message" => "Email is required"]);
  exit();
}

$name    = $conn->real_escape_string($data['name']);
$email   = $conn->real_escape_string($data['email']);
$message = $conn->real_escape_string($data['message']);

$sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";

if ($conn->query($sql) === TRUE) {
  echo json_encode(["message" => "Data saved successfully"]);
} else {
  echo json_encode(["message" => "Error saving data: "]);
}
?>