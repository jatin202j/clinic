<?php

$conn = new mysqli("localhost","root","","clinic_db");

$name = $_POST['name'];
$phone = $_POST['phone'];
$department = $_POST['department'];
$doctor = $_POST['doctor'];
$date = $_POST['date'];
$time = $_POST['time'];


$check = "SELECT * FROM appointment 
WHERE doctor='$doctor' 
AND appointment_date='$date' 
AND appointment_time='$time'";

$result = $conn->query($check);

if($result->num_rows > 0)
{
echo "<script>
alert('This doctor already has an appointment at this time');
window.history.back();
</script>";
}
else
{

$sql = "INSERT INTO appointment
(patient_name,phone,department,doctor,appointment_date,appointment_time)

VALUES

('$name','$phone','$department','$doctor','$date','$time')";

if($conn->query($sql))
{
echo "<script>
alert('Appointment Booked Successfully');
window.location='index.php';
</script>";
}

}

?>