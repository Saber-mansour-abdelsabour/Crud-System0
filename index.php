<?php
include "db.php";

$sql = "SELECT * FROM crud";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD System</title>

   <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,Helvetica,sans-serif;
}

body{
    min-height:100vh;
    padding:40px 20px;
}

.container{
    width:95%;
    max-width:1400px;
    margin:auto;
}

.box{
    display:flex;
    gap:30px;
    align-items:flex-start;
}

.form-box,
.table-box{
    background:#fff;
    border-radius:18px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
    overflow:hidden;
}

.form-box{
    width:32%;
}

.table-box{
    width:68%;
}

.form-box h2,
.table-box h2{
   background: black;
    color:#fff;
    text-align:center;
    padding:18px;
    font-size:28px;
    margin:0;
}

form{
    padding:20px;
}

input,
select{
    width:100%;
    padding:13px;
    margin-bottom:16px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:15px;
    transition:.3s;
    outline:none;
}

input:focus,
select:focus{
    border-color:#0d6efd;
    box-shadow:0 0 10px rgba(13,110,253,.25);
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    color:#fff;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.save{
    background:#0d6efd;
}

.save:hover{
    background:#0b5ed7;
}

.edit{
    background:#198754;
    margin-bottom:8px;
}

.edit:hover{
    background:#157347;
}

.delete{
    background:#dc3545;
}

.delete:hover{
    background:#bb2d3b;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0d6efd;
    color:#fff;
    padding:15px;
    font-size:16px;
}

td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:nth-child(even){
    background:#f8fafc;
}

tr:hover{
    background:#eef4ff;
}

td form{
    padding:0;
    margin:4px 0;
}

@media(max-width:992px){

    .box{
        flex-direction:column;
    }

    .form-box,
    .table-box{
        width:100%;
    }

}
.header{
    text-align:center;
    color:black;
    font-size:42px;
    font-weight:bold;
    margin-bottom:30px;
    letter-spacing:2px;
    text-transform:uppercase;
    text-shadow:0 5px 15px rgba(0,0,0,.35);
}

.header::after{
    content:"";
    display:block;
    width:120px;
    height:4px;
    background:#fff;
    margin:12px auto 0;
    border-radius:10px;
    opacity:.8;
}
label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#333;
}
.table-scroll{
    max-height:500px;
    overflow-y:auto;
}

.table-scroll::-webkit-scrollbar{
    width:8px;
}

.table-scroll::-webkit-scrollbar-thumb{
    background:#0d6efd;
    border-radius:10px;
}

.table-scroll::-webkit-scrollbar-track{
    background:#eee;
}
</style>

</head>

<body>
    <h1 class="header">Crud System</h1>

    <div class="container">

        <div class="box">

            <div class="form-box">

                <h2>Add User</h2>

            <form action="add.php" method="POST">

    <input type="text" name="name" placeholder="Full Name" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="text" name="telephone" placeholder="Phone" required>

    <input type="date" name="data" required>

    <select name="gender" id="gender" required>
        <option value="" selected disabled>Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>

    <button class="save" type="submit">Save User</button>

</form>
 </div>
<div class="table-box">

    <h2>Users List</h2>

    <div class="table-scroll">

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>

                    <td>
                        <?= $row["id"] ?>
                    </td>
                    <td>
                        <?= $row["name"] ?>
                    </td>
                    <td>
                        <?= $row["email"] ?>
                    </td>
                    <td>
                        <?= $row["telephone"] ?>
                    </td>
                    <td>
                        <?= $row["gender"] ?>
                    </td>
                    <td>
                        <?= $row["data"] ?>
                    </td>

                    <td>

                        <form action="edit.php" method="GET">
                            <input type="hidden" name="id" value="<?= $row["id"] ?>">
                            <button class="edit">Edit</button>
                        </form>

                        <form action="del.php" method="POST" onsubmit="return confirm('Delete this user?');">
                            <input type="hidden" name="id" value="<?= $row["id"] ?>">
                            <button class="delete">Delete</button>
                        </form>

                    </td>

                </tr>

            <?php } ?>

        </table>

    </div>

</div>

        </div>

    </div>

</body>

</html>