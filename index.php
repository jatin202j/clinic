<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sadguru Clinic</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial, Helvetica, sans-serif;
}

body{
  background:#c7d8e6;
}

/* ===== Header ===== */
.header{
  background:#138d82;
  color:#fff;
  text-align:center;
  padding:20px 0 10px 0;
  position:relative;
}

.logo-left{
  width: 100px;px;
  height:100px;
  border-radius:50%;
  object-fit:cover;
  position:absolute;
  left:30px;
  top:0px;
  box-shadow:0 4px 10px rgba(231, 102, 102, 0.25);
}

.title{
  font-size:34px;
  font-weight:700;
  letter-spacing:2px;
  margin-bottom:10px;
}

.navbar a{
  color:#fff;
  text-decoration:none;
  margin:0 22px;
  font-size:18px;
  font-weight:600;
  transition:.3s;
}

.navbar a:hover{
  color:#d4fffb;
}

/* ===== Hero ===== */
.hero{
  padding:70px 80px;
  display:flex;
  align-items:center;
  justify-content:space-between;
}

.left{
  max-width:560px;
}

.left h1{
  font-size:46px;
  color:#222;
  margin-bottom:5px;
  position:relative;
  display:inline-block;
  padding-bottom:12px;
}

.left h1::after{
  content:'';
  width:100%;
  height:4px;
  background:white;
  position:absolute;
  left:0;
  bottom:0;
  border-radius:10px;
}

.left h1::before{
  content:'';
  width:10px;
  height:10px;
  background:#10b39a;
  position:absolute;
  right:-15px;
  bottom:-3px;
  border-radius:50%;
}

.left h2{
  font-size:42px;
  color:#10b39a;
  margin-bottom:18px;
  font-weight:700;
  position:relative;
  display:inline-block;
  padding-bottom:6px;
}

.left h2::after{
  content:'';
  width:100%;
  height:3px;
  background:#222;
  position:absolute;
  left:0;
  bottom:0;
  border-radius:10px;
}

.left p{
  color:black;
  line-height:1.7;
  font-weight:bold;
  margin-bottom:25px;
  font-size:22px;
}

.btn{
  background:#222;
  color:#fff;
  padding:12px 28px;
  border-radius:6px;
  text-decoration:none;
  display:inline-block;
  margin-bottom:15px;
  transition:.3s;
}

.btn:hover{
  background:#10b39a;
}

.contact{
  color:#0c8f7f;
  font-weight:600;
  line-height:1.8;
}

.right{
  background:#e9efef;
  padding:30px;
  border-radius:14px;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.right img{
  width:340px;
  border-radius:12px;
  display:block;
}

</style>
</head>

<body>

<div class="header">
    <img src="logo.png" class="logo-left">
    <div class="title">SADGURU CLINIC</div>

    <div class="navbar">
        <a href="index.php">HOME</a>
        <a href="about.php">ABOUT</a>
        <a href="doctor.php">DOCTOR</a>
        <a href="department.php">DEPARTMENT</a>
        <a href="appointment.php">APPOINTMENT</a>
        <a href="contact.php">CONTACT US</a>
        <a href="view_appointments.php">View Appointments</a>
    </div>
</div>

<div class="hero">
    <div class="left">
        <h1>SADGURU CLINIC</h1>
        <h2>BAGDANA</h2>

        <p>
            Welcome to Sadguru Clinic, where your health and well-being are our top
            priority. We provide trusted, compassionate, and expert medical care for
            you and your family. Book your appointment easily and experience quality
            treatment without waiting.
        </p>

        <a class="btn" href="appointment.php">appointment</a>

        <div class="contact">
            📞 +91 9510243234 <br>
            ✉ sadguruclinic@gmail.com
        </div>
    </div>

    <div class="right">
        <img src="123.jpg" alt="clinic">
    </div>
</div>

</body>
</html>
