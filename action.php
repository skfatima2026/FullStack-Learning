<?php
header('Content-Type: application/json');
$host = "localhost";
$db_user = "root";
$db_pass = "";
$dbname = "users";

$conn = new mysqli($host, $db_user, $db_pass, $dbname);

if ($conn->connect_error) {
 
    die(json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]));
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {    
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $pswd  = $_POST['pswd'];

  $hashed_pswd = password_hash($pswd, PASSWORD_DEFAULT);
     
    if (empty($fname) || empty($email) || empty($pswd)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required!']);
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format!']);
        exit;
    }

    $query = "INSERT INTO registeredUser (fname,lname,email, password) VALUES ('$fname', '$lname', '$email', '$hashed_pswd')";
    $result = mysqli_query($conn, $query);
    if ($result) {
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . mysqli_error($conn)]);
    } 
}
?>