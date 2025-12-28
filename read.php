<?php
include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> View Record</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #0e8a84);
            margin: 0;
            padding: 0;
        }

        .table-box {
            width: 85%;
            margin: 70px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.25);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        th {
            background: #007bff;
            color: #fff;
            padding: 12px;
            text-transform: uppercase;
        }

        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #eef7ff;
        }

        .btn {
            padding: 6px 14px;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            margin: 0 3px;
            display: inline-block;
        }

        .btn-edit {
            background: #28a745;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-edit:hover {
            background: #1e7e34;
        }

        .btn-delete:hover {
            background: #bd2130;
        }
    </style>


</head>

<body>
    <div class="table-box">
        <h2 align="center">Students Record</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "select * from crud";
            $result = mysqli_query($con, $sql);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['course']; ?></td>
                        <td>
                            <a class="btn btn-edit"
                                href="edit.php?id=<?php echo $row['id']; ?>"
                                onclick="return confirm('Are you sure you want to edit?')">
                                Edit
                            </a>

                            <a class="btn btn-delete"
                                href="delete.php?id=<?php echo $row['id']; ?>"
                                onclick="return confirm('Are you sure you want to delete?')">
                                Delete
                            </a>
                        </td>

                        </td>

                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5'>No records found</td></tr>";
            }
            ?>


        </table>
    </div>

</body>

</html>