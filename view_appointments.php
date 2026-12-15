<?php
$conn = new mysqli("localhost","root","","clinic_db");

$result = $conn->query("SELECT * FROM appointment");
?>

<h2>All Appointments</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Patient Name</th>
<th>Phone</th>
<th>Department</th>
<th>Doctor</th>
<th>Date</th>
<th>Time</th>

</tr>

<?php
while($row = $result->fetch_assoc())
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['doctor']; ?></td>
<td><?php echo $row['appointment_date']; ?></td>
<td><?php echo $row['appointment_time']; ?></td>



</tr>

<?php
}
?>

</table>