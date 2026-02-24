<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login_form.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SURNANDAN BHARATI</title>
    <style>
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background:#f4f6f9;
        }
        .navbar {
            background:#2c3e50;
            padding:10px;
            display:flex;
            align-items:center;
        }
        .navbar h1 {
            color:#fff;
            margin:0;
            font-size:20px;
            flex:1;
        }
        .tabs {
            display:flex;
        }
        .tabs a {
            background:#34495e;
            color:#fff;
            border:none;
            padding:10px 20px;
            cursor:pointer;
            transition:0.3s;
            font-size:14px;
        }
        .tabs a:hover, .tabs a.active {
            background:#1abc9c;
        }
        .content {
            padding:20px;
        }
        .tab-content {
            display:none;
        }
        .tab-content.active {
            display:block;
        }
        .card {
            background:#fff;
            border-radius:8px;
            padding:20px;
            margin-bottom:20px;
            box-shadow:0 2px 6px rgba(0,0,0,0.1);
        }
    </style>
    <style>
.resp-img {
  max-width: 100%;
  height: auto;
  display: block; /* avoids inline gap */
}
</style>

</head>
<body>

    <div class="navbar">
        
        <div class="tabs">
           <a href="index.php" class="tab-btn " style="background:#16a085;" > HOME</a>
		 	<a href="center_add.php" class="tab-btn "  > CENTRE ADD</a>
           <a href="center_details.php" class="tab-btn " > CENTRE EDIT</a>
           <a href="students_add.php" class="tab-btn " > STUDENT ADD</a>
           <a href="students.php" class="tab-btn " > STUDENT EDIT</a>
            <a href="marks_entry.php" class="tab-btn "> STUDENT LIST</a>
           
          
           <a href="serial.php" class="tab-btn "  >SERIAL MANAGEMENT</a>
            <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
           <a href="logout.php" class="tab-btn " >LOGOUT</a>
        </div>
        
    </div>

    <div class="content">
        

      <img src="img/bann.jpg" alt="Description" class="resp-img">
  
</body>
</html>
