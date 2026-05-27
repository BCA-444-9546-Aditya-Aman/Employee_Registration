<?php
session_start();

$conn = include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM employees ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Employees List</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        table{
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
        }

        table, th, td{
            border: 1px solid #ccc;
        }

        th{
            background: #007bff;
            color: white;
        }

        th, td{
            padding: 12px;
            text-align: center;
        }

        img{
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 50%;
        }

        .top-bar{
            width: 90%;
            margin: 20px auto;
            display: flex;
            justify-content: space-between;
        }
.left-section{
    width: 250px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        a{
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
        }

    </style>

</head>
<body>

<div class="top-bar">

    <h2>Employee Records</h2>

    <div class="left-section">
        <a href="register_employee.php">
            Add Employee
        </a>

        <a href="logout.php">
            Logout
        </a>
    </div>

</div>

<table>

    <tr>
        <th>ID</th>
        <th>Photo</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Role</th>
        <th>Position</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)){ ?>

    <tr>

        <td><?php echo $row['id']; ?></td>

        <td>
            <img src="uploads/<?php echo $row['photo']; ?>">
        </td>

        <td><?php echo $row['employee_name']; ?></td>

        <td><?php echo $row['phone']; ?></td>

        <td><?php echo $row['email']; ?></td>

        <td><?php echo $row['role']; ?></td>

        <td><?php echo $row['position']; ?></td>

    </tr>

    <?php } ?>

</table>

</body>
</html>