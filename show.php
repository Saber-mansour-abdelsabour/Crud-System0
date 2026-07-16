<?php

include "db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");


$sql = "SELECT * FROM crud";

$result = mysqli_query($con, $sql);


$users = [];


while ($row = mysqli_fetch_assoc($result)) {

    $users[] = $row;

}


echo json_encode($users);

?>