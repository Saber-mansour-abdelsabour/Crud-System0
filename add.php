<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $telephone = $_POST["telephone"];
    $date = $_POST["data"];
    $gender = $_POST["gender"];

    $sql = "INSERT INTO crud (name, email, telephone, data, gender)
            VALUES ('$name', '$email', '$telephone', '$date', '$gender')";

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