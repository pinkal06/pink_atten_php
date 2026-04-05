<?php
$conn = mysqli_connect("localhost","root","","rp_manag");

// DELETE (SAFE)
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM attendance WHERE id=$id");
}

// FILTER
$where = "";
if(isset($_POST['filter'])){
    $roll = mysqli_real_escape_string($conn,$_POST['roll_no']);
    if($roll != ""){
        $where = "WHERE roll_no='$roll'";
    }
}

// FETCH DATA
$data = mysqli_query($conn,"SELECT * FROM attendance $where");

// SUMMARY
$total = 0;
$present = 0;
$absent = 0;
$records = [];

while($row = mysqli_fetch_assoc($data)){
    $total++;
    if($row['status']=="Present"){
        $present++;
    } else {
        $absent++;
    }
    $records[] = $row;
}

$percent = ($total>0)? ($present/$total)*100 : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Attendance Report System</title>

<!-- SEO -->
<meta name="description" content="Attendance report system to track student attendance, present and absent records easily.">
<meta name="keywords" content="attendance report, student report, php attendance system">
<meta name="author" content="Attendance System">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
body{
    font-family: 'Segoe UI';
    background: linear-gradient(135deg,#f8c6c6,#f4978e);
}

.box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* Cards */
.card-box{
    padding:15px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

/* Status */
.present{ color:green; font-weight:bold; }
.absent{ color:red; font-weight:bold; }

/* Navbar */
.navbar{
    background:#FF7070;
}

/* MOBILE */
@media(max-width:768px){

    .box{ padding:15px; }

    form .col-md-4,
    form .col-md-2{
        width:100%;
        margin-bottom:10px;
    }

    .card-box{
        margin-bottom:10px;
    }

    .table-responsive{
        overflow-x:auto;
    }

    table{
        min-width:600px;
    }

    .btn{
        width:100%;
    }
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

<div class="container mt-5">
<div class="box">

<h1 class="text-center mb-4">📊 Attendance Report</h1>

<!-- FILTER -->
<form method="POST" class="row mb-4">

<div class="col-md-4">
<input type="text" name="roll_no" class="form-control" placeholder="Enter Roll No">
</div>

<div class="col-md-2">
<button name="filter" class="btn btn-primary">Filter</button>
</div>

<div class="col-md-2">
<a href="report.php" class="btn btn-secondary">Reset</a>
</div>

</form>

<!-- SUMMARY -->
<div class="row text-center mb-4">

<div class="col-md-3"><div class="card-box">Total<br><b><?= $total ?></b></div></div>
<div class="col-md-3"><div class="card-box">Present<br><b><?= $present ?></b></div></div>
<div class="col-md-3"><div class="card-box">Absent<br><b><?= $absent ?></b></div></div>
<div class="col-md-3"><div class="card-box">Percent<br><b><?= round($percent,2) ?>%</b></div></div>

</div>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-bordered text-center">

<tr>
<th>ID</th>
<th>Course</th>
<th>Date</th>
<th>Roll</th>
<th>Status</th>
<th>Delete</th>
</tr>

<?php foreach($records as $row){ ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['course_name'] ?></td>
<td><?= $row['enroll_date'] ?></td>
<td><?= $row['roll_no'] ?></td>

<td class="<?= ($row['status']=="Present") ? 'present':'absent' ?>">
<?= $row['status'] ?>
</td>

<td>
<a href="?delete=<?= $row['id'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Delete record?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>
</div>

</div>
</div>

</body>
</html>