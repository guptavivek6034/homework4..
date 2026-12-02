
<?php

ob_start();

include 'db.php';
require '../vendor/autoload.php';

// Get appointment records
$result = $conn->query("SELECT * FROM appointments");

// Create PDF
$pdf = new TCPDF();

$pdf->SetCreator('Hospital Management');
$pdf->SetTitle('Hospital Appointment Details');

$pdf->AddPage();

$pdf->SetFont('times', '', 12);

$html = '
<h2 style="text-align:center;">Hospital Appointment Details</h2>

<table border="1" cellpadding="5">
<tr style="font-weight:bold;">
    <th>Appointment ID</th>
    <th>Patient Name</th>
    <th>Doctor Name</th>
    <th>Department</th>
    <th>Appointment Date</th>
    <th>Time</th>
    <th>Status</th>
</tr>';

while ($row = $result->fetch_assoc()) {

    $html .= '<tr>
        <td>' .$row['appointment_id'] . '</td>
        <td>' . $row['patient_name'] . '</td>
        <td>' . $row['doctor_name'] . '</td>
        <td>' . $row['department'] . '</td>
        <td>' . $row['appointment_date'] . '</td>
        <td>' . $row['appointment_time'] . '</td>
        <td>' . $row['status'] . '</td>
    </tr>';
}

$html .= '</table>';

$pdf->writeHTML($html, true, false, true, false, '');

// Clear all previous output buffers
while (ob_get_level() > 0) {
    ob_end_clean();
}

// Download PDF
$pdf->Output('Hospital.pdf', 'D');

exit;
