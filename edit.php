<?php

include "db.php";

$id = $_GET["id"];

$sql = "SELECT * FROM crud WHERE id='$id'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
           
        }

        .container {
            width: 430px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
        }

        .header {
            background:black;
            color: #fff;
            text-align: center;
            padding: 25px;
        }

        .header h2 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 14px;
            opacity: .9;
        }

        form {
            padding: 25px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #444;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: .3s;
        }

        input:focus,
        select:focus {
            border-color: #2620c9;
            box-shadow: 0 0 10px rgba(32, 201, 151, .4);
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background:black;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        button:hover {
            background: #157347;
            transform: translateY(-2px);
        }

        .back {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #000000;
            font-weight: bold;
            padding: 20px;
            transition: .3s;
        }

        .back:hover {
            color: #141b6c;
        }

        @media(max-width:500px) {
            .container {
                width: 95%;
            }
        }
    </style>

</head>

<body>
<div class="container">

    <div class="header">
        <h2>Edit User</h2>
    </div>

    <form action="up.php" method="POST">

        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <input type="text" name="name" placeholder="Full Name" value="<?= $row['name'] ?>" required>

        <input type="email" name="email" placeholder="Email" value="<?= $row['email'] ?>" required>

        <input type="text" name="telephone" placeholder="Phone" value="<?= $row['telephone'] ?>" required>

        <input type="date" name="data" value="<?= $row['data'] ?>" required>

        <select name="gender" required>
            <option value="Male" <?= $row['gender'] == "Male" ? "selected" : "" ?>>
                Male
            </option>

            <option value="Female" <?= $row['gender'] == "Female" ? "selected" : "" ?>>
                Female
            </option>
        </select>

        <button type="submit">Update User</button>

    </form>

    <a href="index.php" class="back">← Back to List</a>

</div>

</body>

</html>