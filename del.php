<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];

    $sql = "DELETE FROM crud WHERE id='$id'";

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