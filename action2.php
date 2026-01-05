<?php
header('Content-Type:application/json');
$host='localhost';
$db_user='root';
$db_pass='';
$dbname='users';

$conn = new mysqli($host, $db_user, $db_pass, $dbname);

if($conn->connect_error){
    echo json_encode(['status'=>'error','message'=>'Connection failed']);exit;
}


if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $query = "SELECT * FROM  registeredUser";
    $result = mysqli_query($conn, $query);
    $users = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
        echo json_encode($users);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . mysqli_error($conn)]);
    }
}
