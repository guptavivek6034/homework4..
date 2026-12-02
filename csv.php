
<?php

include 'db.php';

header("Content-type:text/csv");
header("Content-disposition:attachment;filename=emp.csv");

$output = fopen("php://output", "w");

fputcsv($output, array(
    "Employee ID",
    "Employee Name",
    "Department",
    "Designation",
    "Salary",
    "Joining Date",
    "Email"
));

$result = $conn->query("SELECT * FROM emp");

while ($row = $result->fetch_assoc()) {

    fputcsv($output, $row);

}

fclose($output);

?>
