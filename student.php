<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Contact</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<style>

/* Background */
body{
    background: linear-gradient(135deg,#f8c6c6,#f4978e);
    font-family: Arial;
}

/* Navbar */
.navbar{
    background:#ff4d4d;
}
.navbar a{
    color:white !important;
    font-weight:bold;
}
body{
    
        font-family: 'Segoe UI', sans-serif;
}
/* Navbar */
.navbar {
    background: #EB4C4C;
}

.navbar-brand {
    color: black !important;
    font-weight: bold;
    font-size: 24px;
}

.nav-link {
    color: white !important;
    margin: 0 10px;
    transition: 0.3s;
}

.nav-link:hover {
    color: black !important;
}
/* Container */
.contact-container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:90vh;
}

/* Card */
.contact-left{
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    width:350px;
    animation:fadeIn 1s ease;
}

/* Title */
.contact-left-title h2{
    text-align:center;
    color:#ff1a1a;
}
.contact-left-title hr{
    width:60px;
    height:3px;
    background:#ff1a1a;
    margin:auto;
}

/* Inputs */
.contact-inputs{
    width:100%;
    padding:10px;
    margin-top:15px;
    border-radius:10px;
    border:1px solid #ccc;
    transition:0.3s;
}

.contact-inputs:focus{
    border-color:#ff1a1a;
    box-shadow:0 0 10px rgba(255,0,0,0.3);
}
.animated-btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background: linear-gradient(45deg,#ff1a1a,#ff4d4d);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    position:relative;
    overflow:hidden;
    transition:0.3s;
}

/* Hover effect */
.animated-btn:hover{
    transform:scale(1.05);
    box-shadow:0 10px 20px rgba(255,0,0,0.4);
}

/* Click effect */
.animated-btn:active{
    transform:scale(0.95);
}

/* Shine animation */
.animated-btn::before{
    content:"";
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.4);
    transform:skewX(-45deg);
}

/* Shine on hover */
.animated-btn:hover::before{
    left:200%;
    transition:0.7s;
}

/* Pulse animation */
@keyframes pulse{
    0%{box-shadow:0 0 0 0 rgba(255,0,0,0.6);}
    70%{box-shadow:0 0 0 15px rgba(255,0,0,0);}
    100%{box-shadow:0 0 0 0 rgba(255,0,0,0);}
}

.animated-btn{
    animation:pulse 2s infinite;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">📘 Attendance</a>

    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
        ☰
    </button>

    <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
             <li class="nav-item"><a class="nav-link" href="teacher.php">teacher</a></li>
              <li class="nav-item"><a class="nav-link" href="subject.php">subject</a></li>
                 <li class="nav-item"><a class="nav-link" href="timetable.php">timetable</a></li>
            <li class="nav-item"><a class="nav-link" href="student.php">Student</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php">Attendance</a></li>
            <li class="nav-item"><a class="nav-link" href="report.php">Report</a></li>
        </ul>
    </div>
  </div>
</nav>

<!-- FORM -->
<div class="contact-container">

<form action="https://api.web3forms.com/submit" method="POST" class="contact-left">

<div class="contact-left-title">
<h2>🎓 Student Contact</h2>
<hr>
</div>

<input type="hidden" name="access_key" value="6fd70ffb-a90a-45a8-9233-859017c35532">

<input type="text" name="name" placeholder="Student Name" class="contact-inputs" required>

<input type="email" name="email" placeholder="Email" class="contact-inputs" required>

<input type="text" name="class" placeholder="Class" class="contact-inputs" required>

<input type="text" name="subject" placeholder="Subject" class="contact-inputs">

<textarea name="message" placeholder="Message" class="contact-inputs" required></textarea>

<button type="submit" class="animated-btn">Send Message</button>

</form>

</div>

<!-- JS Animation -->
<script>

// Input animation
document.querySelectorAll(".contact-inputs").forEach((input,i)=>{
    input.style.opacity=0;
    setTimeout(()=>{
        input.style.transition="0.5s";
        input.style.opacity=1;
    },i*200);
});

</script>

</body>
</html>