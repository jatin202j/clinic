<!DOCTYPE html>
<html>
<head>

<title>Contact - SADGURU CLINIC</title>

<style>

body{
font-family:Arial;
margin:0;
background:)#daf2e8; 
}

header{
background:#009688;
padding:15px;
text-align:center;
font-size:32px;
color: white;
font-weight:bold;
box-shadow:0px 0px 10px gray;
}

.container{

width:900px;
margin:auto;
margin-top:40px;
background:lightskyblue;
padding:30px;
border: radius 12px;px;
box-shadow:0px 0px 20px black;

}

.row{

display:flex;
gap:30px;

}

.info{ 
    
    

flex:1;

}

.map{

margin-top:20px;

}

iframe{

width:100%;
height:250px;
border:0;

}

input,textarea{

width:100%;
padding:10px;
margin-top:10px;
border-radius:5px;
border:1px solid gray;

}

button{

width:100%;
padding:12px;
margin-top:15px;
background:#28a745;
color:white;
border:none;
font-size:18px;
border-radius:5px;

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



<div class="container">

<div class="row">


<!-- Contact Info -->

<div class="info">

<h2>Contact Us</h2>


<p>
<b>Address:</b><br>
Sadguru Clinic, talaja road,bagdana
</p>

<p>
<b>Mobile:</b><br>
9510243234
</p>

<p>
<b>Email:</b><br>
sadguruclinic@gmail.com
</p>

<p>
<b>Timing:</b><br>
8 AM to 1 PM<br>
3 PM to 9 PM
</p>

</div>



<!-- Contact Form -->

<div class="info">

<h2>Send Message</h2>

<form>

<input type="text" placeholder="Your Name">

<input type="text" placeholder="Mobile">

<textarea placeholder="Message"></textarea>

<button>Send</button>

</form>

</div>


</div>


<!-- Google Map -->

<div class="map">

<h2>Our Location</h2>
<iframe 
width="100%" 
height="350" 
style="border:0;"
loading="lazy" 
allowfullscreen
src="https://maps.google.com/maps?q=SADGURU%20HOSPITAL%20AND%20HOTEL%20BAGDANA&output=embed">
</iframe>
</div>


</div>


</body>
</html>
