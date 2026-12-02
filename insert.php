
<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {

    $name = $_POST['name'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $joining_date = $_POST['joining_date'];
    $email = $_POST['email'];

   $sql = $conn->prepare("INSERT INTO emp(employee_name, department, designation, salary, joining_date, email) VALUES(?,?,?,?,?,?)");

    $sql->bind_param('sssdss', $name, $department, $designation, $salary, $joining_date, $email);

    if ($sql->execute()) {
        echo "Data inserted successfully";
    } else {
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>

    <h2>Employee Details</h2>

    <form method="POST">

        Employee Name:
        <input type="text" name="name" required>
        <br><br>

        Department:
        <input type="text" name="department" required>
        <br><br>

        Designation:
        <input type="text" name="designation" required>
        <br><br>

        Salary:
        <input type="number" name="salary" step="0.01" required>
        <br><br>

        Joining Date:
        <input type="date" name="joining_date" required>
        <br><br>

        Email:
        <input type="email" name="email" required>
        <br><br>

        <input type="submit" value="Insert Data">

    </form>

    <br>
    <a href="display.php">View Employee Details</a>

</body>
</html>
