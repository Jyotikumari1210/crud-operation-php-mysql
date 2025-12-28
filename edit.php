<?php
include("connection.php");

$id = $_GET['id'];


$sql = "SELECT * FROM crud WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Record</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #0e8a84);
            margin: 0;
            padding: 0;
        }

        .form-box {
            width: 380px;
            margin: 90px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.25);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #444;
        }

        input[type=text],
        input[type=email] {
            width: 90%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        input[type=submit] {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        input[type=submit]:hover {
            background: #1e7e34;
        }
    </style>

</head>

<body>

    <div class="form-box">
        <h2>Edit Student</h2>

        <form method="post">
            Name:
            <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

            Email:
            <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

            Course:
            <input type="text" name="course" value="<?php echo $row['course']; ?>"><br><br>

            <input type="submit" name="btnupdate" value="Update">
        </form>
    </div>

    <?php
    if (isset($_POST['btnupdate'])) {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];

        if (empty($name) || empty($email) || empty($course)) {
            echo "All fields are required";
            exit;
        }

        $updateSql = "UPDATE crud SET name=?, email=?, course=? WHERE id=?";
        $updateStmt = $con->prepare($updateSql);
        $updateStmt->bind_param("sssi", $name, $email, $course, $id);

        if ($updateStmt->execute()) {
            header("Location: read.php");
            exit;
        } else {
            echo "Update failed";
        }
    }
    ?>

</body>

</html>