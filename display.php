
<?php
include 'db.php';

$result = $conn->query("SELECT * FROM emp");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Records</title>
</head>
<body>

    <h2>Employee Details</h2>

    <a href="insert.php">Add Employee</a>
    &nbsp;&nbsp;
    <a href="csv.php">Export to Excel</a>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>Employee ID</th>
            <th>Employee Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Salary</th>
            <th>Joining Date</th>
            <th>Email</th>
        </tr>

        <?php
        while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['employee_name']; ?></td>
            <td><?php echo $row['department']; ?></td>
            <td><?php echo $row['designation']; ?></td>
            <td><?php echo $row['salary']; ?></td>
            <td><?php echo $row['joining_date']; ?></td>
            <td><?php echo $row['email']; ?></td>
        </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>
