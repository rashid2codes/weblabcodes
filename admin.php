<?php
include "db.php";

// Count students
$count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM admissions");
$data = mysqli_fetch_assoc($count);

// Get student records
$result = mysqli_query($conn, "SELECT * FROM admissions ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>GCET Admin Dashboard</title>

    <style>
        body {
            font-family: Arial;
            background: #f1f4f9;
            margin: 0;
            padding: 20px;
        }

        header {
            background: #17365d;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
        }

        .card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
        }

        h2 {
            color: #17365d;
        }

        .number {
            font-size: 35px;
            color: #087e8b;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #17365d;
            color: white;
        }

        tr:hover {
            background: #eef3f9;
        }

        a {
            background: #087e8b;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .table-box {
            overflow-x: auto;
        }
    </style>
</head>

<body>

<header>
    <h1>GCET JAMMU</h1>
    <p>Admin Dashboard - Admission Management</p>
</header>

<div class="card">
    <h2>Welcome, Admin!</h2>

    <h3>Total Registered Students</h3>

    <div class="number">
        <?php echo $data['total']; ?>
    </div>
</div>

<div class="card">
    <h2>All Registered Students</h2>

    <div class="table-box">
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Roll Number</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Course</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['mobile']); ?></td>
            <td><?php echo htmlspecialchars($row['course']); ?></td>
        </tr>

        <?php } ?>

    </table>
    </div>
</div>

<center>
    <a href="admissionform.html">Add New Admission</a>
</center>

</body>
</html>

<?php mysqli_close($conn); ?>