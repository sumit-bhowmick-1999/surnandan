<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>





<?php 

include 'db.php';



// Insert/Update Record
$msg = "";
if (isset($_POST['submit'])) {
    $id = $_POST['id'] ?? '';
    $center_code = trim($_POST['center_code']);
    $center_name = trim($_POST['center_name']);
    $center_details = trim($_POST['center_details']);
    $principal_name = trim($_POST['principal_name']);
    $exam_year = trim($_POST['exam_year']);

   if ($id == "") {
    // Insert
    try {
        $stmt = $conn->prepare("INSERT INTO centers(center_code, center_name, center_details, principal_name, exam_year) VALUES(?,?,?,?,?)");
        $stmt->bind_param("sssss", $center_code, $center_name, $center_details, $principal_name, $exam_year);
        $stmt->execute();

        $msg = "✅ Record added successfully";
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $msg = "⚠️ Duplicate entry! Center Code + Exam Year already exists.";
        } else {
            $msg = "❌ Database error: " . $e->getMessage();
        }
    }
} else {
    // Update
    try {
        $stmt = $conn->prepare("UPDATE centers SET center_code=?, center_name=?, center_details=?, principal_name=?, exam_year=? WHERE id=?");
        $stmt->bind_param("sssssi", $center_code, $center_name, $center_details, $principal_name, $exam_year, $id);
        $stmt->execute();

        $msg = "✏️ Record updated successfully";
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $msg = "⚠️ Duplicate entry! Center Code + Exam Year already exists.";
        } else {
            $msg = "❌ Database error: " . $e->getMessage();
        }
    }
}

}

// Delete Record
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM centers WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $msg = "🗑️ Record deleted successfully";
    } else {
        $msg = "❌ Error deleting record: " . $conn->error;
    }

    header("Location: center_details.php");
    exit;
}


// Fetch record for editing
$editData = ["id" => "", "center_code" => "", "center_name" => "", "center_details" => "", "principal_name" => "", "exam_year" => ""];
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM centers WHERE id=$id");
    $editData = $result->fetch_assoc();
}

// ✅ Fetch only latest row
$latest = $conn->query("SELECT * FROM centers ORDER BY id DESC LIMIT 1");
$latestRow = $latest->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CENTRE ADD</title>
    <link rel="stylesheet" href="./css/center_details.css">
        <style>
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background-color: lightskyblue;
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
       
    </style>
</head>
<body>
    <div class="navbar">
        <div class="tabs">
             <a href="index.php" class="tab-btn " > HOME</a>
		 	<a href="center_add.php" class="tab-btn " style="background:#16a085;" > CENTRE ADD</a>
           <a href="center_details.php" class="tab-btn " > CENTRE EDIT</a>
           <a href="students_add.php" class="tab-btn " > STUDENT ADD</a>
           <a href="students.php" class="tab-btn " > STUDENT EDIT</a>
            <a href="marks_entry.php" class="tab-btn "> STUDENT LIST</a>
             
          
           <a href="serial.php" class="tab-btn " >SERIAL MANAGEMENT</a>
            <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
           <a href="logout.php" class="tab-btn " >LOGOUT</a>
        </div> 
    </div>

    <div class="content">
    <h2>Exam Center Add</h2> 
    <?php if ($msg) echo "<div class='msg'>$msg</div>"; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $editData['id'] ?>">

        <label>Principal Name</label> <br>
        <input type="text" name="principal_name" required value="<?= $editData['principal_name'] ?>">
<br>
    <label>Center Name</label> <br>
        <input type="text" name="center_name" required value="<?= $editData['center_name'] ?>">
<br>
    <label>Center Address </label> <br>
        <input type="text" name="center_details" required value="<?= $editData['center_details'] ?>" >
<br>
        <label>Center Code</label> <br>
        <input type="text" name="center_code" required value="<?= $editData['center_code'] ?>">
<br>    
        <label>Exam Year</label> <br>
        <input type="text" name="exam_year" required value="<?= $editData['exam_year'] ?>">
<br>
        <button type="submit" name="submit"><?= $editData['id'] ? "Update" : "Submit" ?></button>
    </form>

    <a href="center_add.php" style="background:#28a745; color:#fff; padding:6px 12px; border-radius:4px; text-decoration:none;">Refresh</a>

<h3>Latest Exam Center</h3> 

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Center Code</th>
        <th>Center Name</th>
        <th>Details</th>
        <th>Principal</th>
        <th>Exam Year</th>
        <th>Actions</th>
    </tr>

    <?php if ($latestRow): ?>
    <tr>
        <td><?= strtoupper(htmlspecialchars($latestRow['center_code'])) ?></td>
        <td><?= strtoupper(htmlspecialchars($latestRow['center_name'])) ?></td>
        <td><?= strtoupper(htmlspecialchars($latestRow['center_details'])) ?></td>
        <td><?= strtoupper(htmlspecialchars($latestRow['principal_name'])) ?></td>
        <td><?= htmlspecialchars($latestRow['exam_year']) ?></td>
        <td>
            <a href="?edit=<?= $latestRow['id'] ?>" class="edit">Edit</a>
            <a href="?delete=<?= $latestRow['id'] ?>" class="delete" onClick="return confirm('Delete this record?')">Delete</a>
        </td>
    </tr>
    <?php else: ?>
    <tr><td colspan="6">No records found</td></tr>
    <?php endif; ?>
</table>

     </div>
</body>
</html>
