<?php
include("connection.php");
$id = $_GET['id'];

$sql = "DELETE FROM crud WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Deleted</title>
    <style>
        body {
            font-family: Arial;
            background: #0e8a84;
        }

        .box {
            width: 350px;
            margin: 120px auto;
            padding: 25px;
            background: white;
            text-align: center;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: white;
            background: #dc3545;
            padding: 8px 15px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="box">
        <h3>Record Deleted Successfully</h3>
        <a href="read.php">Back to List</a>
    </div>

</body>

</html>