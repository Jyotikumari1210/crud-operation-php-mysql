<?php
include("connection.php");
$message = "";
if (isset($_POST['btnsubmit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<p style='color:red;text-align:center;'>Invalid email format</p>";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO crud (name, email, course, password) VALUES (?, ?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $course, $hashedPassword);

        if ($stmt->execute()) {
            $message = "<p style='color:green;text-align:center;'>Student added successfully</p>";
        } else {
            $message = "<p style='color:red;text-align:center;'>Error occurred</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CRUD - Create</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #3b7277ff;
            margin: 0;
            padding: 0;
        }

        .form-box {
            width: 500px;
            margin: 100px auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input[type=text],
        input[type=email],
        input[type=password] {
            width: 90%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type=submit] {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            margin-top: 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type=submit]:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <div class="form-box">

        <?php
        if (!empty($message)) {
            echo $message;
        }
        ?>

        <h2 align="center">Student Form</h2>

        <form method="post">
            <label>Name</label>
            <input type="text" name="name" placeholder="Enter Name" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email" required>

            <label>Course</label>
            <input type="text" name="course" placeholder="Enter Course" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>

            <input type="submit" value="Submit" name="btnsubmit" onclick="return confirm('Are you sure you want to submit?')">
        </form>
    </div>

</body>

</html>