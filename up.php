<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $telephone = $_POST["telephone"];
    $date = $_POST["data"];
    $gender = $_POST["gender"];

    $sql = "UPDATE crud SET
            name='$name',
            email='$email',
            telephone='$telephone',
            data='$date',
            gender='$gender'
            WHERE id='$id'";

    if (mysqli_query($con, $sql)) {

        header("Location: index.php");
        exit;

    } else {

        echo "Error: " . mysqli_error($con);

    }

} else {

    echo "Invalid Request";

}

mysqli_close($con);

?>