<?php
session_start();

$conn = include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['save_employee'])){

    $employee_name = $_POST['employee_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $position = $_POST['position'];

    // Photo Upload
    $photo_name = $_FILES['photo']['name'];
    $temp_name = $_FILES['photo']['tmp_name'];

    $folder = "uploads/" . $photo_name;

    move_uploaded_file($temp_name, $folder);

    $sql = "INSERT INTO employees
    (employee_name, phone, email, role, position, photo)

    VALUES

    ('$employee_name', '$phone', '$email',
    '$role', '$position', '$photo_name')";

    if(mysqli_query($conn, $sql)){
        $message = "Employee Registered Successfully";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Employee</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Employee Registration</h2>

    <p><?php echo $message; ?></p>

    <form method="POST" enctype="multipart/form-data">

        <input type="text"
        name="employee_name"
        placeholder="Employee Name"
        required>

        <input type="text"
        name="phone"
        placeholder="Phone Number"
        required>

        <input type="email"
        name="email"
        placeholder="Email"
        required>

        <input type="text"
        name="role"
        placeholder="Department"
        required>

        <input type="text"
        name="position"
        placeholder="Position"
        required>

        <input type="file"
        name="photo"
        required>

        <button type="submit" name="save_employee">
            Register Employee
        </button>

    </form>

</div>

</body>
</html>