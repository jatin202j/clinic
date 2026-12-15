<!DOCTYPE html>
<html>
<head>

<title>SADGURU CLINIC Appointment</title>

<style>

body{
font-family:Arial;
margin:0;
background:linear-gradient(to right,#e3f2fd,#bbdefb);
}

/* Header */

header{
background:#009688;;
padding:15px;
text-align:center;
font-size:32px;
color:white;
font-weight:bold;
box-shadow:0px 0px 10px gray;
}

/* Form box */

.form-box{

width:700px;
margin:auto;
margin-top:40px;
background:lightskyblue;
padding:30px;
border-radius:10px;
box-shadow:0px 0px 20px black;

}

.form-box h2{

text-align:center;
color:black;
border: 2px solid black;
  padding: 15px;

}

.form-row{

display:flex;
gap:20px;

}

.form-group{

flex:1;
display:flex;
flex-direction:column;

}

label{

font-weight:bold;
margin-top:10px;

}

input,select{

padding:10px;
margin-top:5px;
border-radius:5px;
border:1px solid gray;
font-size:15px;

}

input:focus,select:focus{

border: 2px;px solid rgb(0, 5, 10);
outline:none;

}

button{

width:100%;
padding:12px;
margin-top:20px;
background:black;
color:white;
font-size:18px;
border:none;
border-radius:5px;
cursor:pointer;

}

button:hover{

background:#218838;

}
nav{

margin-top:15px;

}

nav a{

color:white;
text-decoration:none;
margin:15px;
font-size:18px;
font-weight:bold;

}

nav a:hover{

text-decoration:underline;

}




</style>

</head>

<body>

<header>

SADGURU CLINIC
<nav>



<a href="about.php">About</a>

<a href="doctor.php">Doctor</a>

<a href="department.php">Department</a>

<a href="appointment.php">Appointment</a>

<a href="contact.php">Contact</a>

<a href="view_appointments.php">View Appointments</a>

</nav>



</header>



<div class="form-box">

<h2>Book Appointment</h2>

<form action="save_appointment.php" method="POST">



<div class="form-row">

<div class="form-group">

<label>Patient Name</label>

<input type="text" name="name" required>

</div>



<div class="form-group">

<label>Mobile Number</label>

<input type="tel" name="phone" maxlength="10" pattern="[0-9]{10}"
oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" required>

</div>

</div>




<div class="form-row">

<div class="form-group">

<label>Department</label>

<select name="department" id="department" onchange="doctorSelect()" required>

<option value="">Select Department</option>

<option value="General">General</option>

<option value="Eye">Eye</option>

</select>

</div>



<div class="form-group">

<label>Doctor Name</label>

<input type="text" name="doctor" id="doctor" readonly>

</div>

</div>




<div class="form-row">

<div class="form-group">

<label>Date</label>

<input type="date" name="date" id="date" required>

</div>



<div class="form-group">

<label>Time</label>

<input type="time" name="time" required>

</div>

</div>



<button type="submit">

Book Appointment

</button>



</form>

</div>




<script>


function doctorSelect(){

var dept = document.getElementById("department").value;


if(dept === "General"){

document.getElementById("doctor").value = "Dr. Yashvi Jani";

}

else if(dept === "Eye"){

document.getElementById("doctor").value = "Dr. Meera Mehta";

}

else{

document.getElementById("doctor").value = "";

}

}



/* Past date disable */

var today = new Date().toISOString().split('T')[0];

document.getElementById("date").min = today;


</script>



</body>
</html>
