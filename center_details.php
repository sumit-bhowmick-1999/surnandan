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
        $stmt = $conn->prepare("INSERT INTO centers(center_code, center_name, center_details, principal_name, exam_year) VALUES(?,?,?,?,?)");
        $stmt->bind_param("sssss", $center_code, $center_name, $center_details, $principal_name, $exam_year);
        if ($stmt->execute()) {
            $msg = "✅ Record added successfully";
        } else {
            if ($conn->errno == 1062) {
                $msg = "⚠️ Duplicate entry! Center Code + Exam Year already exists.";
            } else {
                $msg = "Error: " . $conn->error;
            }
        }
    } else {
        // Update
        $stmt = $conn->prepare("UPDATE centers SET center_code=?, center_name=?, center_details=?, principal_name=?, exam_year=? WHERE id=?");
        $stmt->bind_param("sssssi", $center_code, $center_name, $center_details, $principal_name, $exam_year, $id);
        if ($stmt->execute()) {
            $msg = "✏️ Record updated successfully";
        } else {
            if ($conn->errno == 1062) {
                $msg = "⚠️ Duplicate entry! Center Code + Exam Year already exists.";
            } else {
                $msg = "Error: " . $conn->error;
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

// Handle search
$where = "";
if (isset($_GET['search_center']) && $_GET['search_center'] != "") {
    $search_center = $conn->real_escape_string($_GET['search_center']);
    $where = "WHERE center_code LIKE '%$search_center%'";
} elseif (isset($_GET['search_year']) && $_GET['search_year'] != "") {
    $search_year = $conn->real_escape_string($_GET['search_year']);
    $where = "WHERE exam_year LIKE '%$search_year%'";
}

// Get all records (with search filter if applied)
$records = $conn->query("SELECT * FROM centers $where ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CENTRE EDIT</title>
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
		 	<a href="center_add.php" class="tab-btn "  > CENTRE ADD</a>
           <a href="center_details.php" class="tab-btn " style="background:#16a085;" > CENTRE EDIT</a>
           <a href="students_add.php" class="tab-btn " > STUDENT ADD</a>
           <a href="students.php" class="tab-btn " > STUDENT EDIT</a>
           <a href="marks_entry.php" class="tab-btn "> STUDENT LIST</a>
         
           <a href="serial.php" class="tab-btn " >SERIAL MANAGEMENT</a>
            <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
           <a href="logout.php" class="tab-btn " >LOGOUT</a>
        </div> 
    </div>

    <div class="content">
    <h2>Exam Center Edit</h2> 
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

    <!-- 🔍 Search Forms -->
    <form method="GET" class="search-box">
        <label>Search by Center Code:</label>
        <input type="text" name="search_center" value="<?= $_GET['search_center'] ?? '' ?>">
        <button type="submit">Search</button>
    </form>

    <form method="GET" class="search-box">
        <label>Search by Exam Year:</label>
        <input type="text" name="search_year" value="<?= $_GET['search_year'] ?? '' ?>">
        <button type="submit">Search</button>
    </form>

    <a href="center_details.php" style="background:#28a745; color:#fff; padding:6px 12px; border-radius:4px; text-decoration:none;">Refresh</a>

     <h3>All Exam Centers List</h3> 

    <table>
        <tr>
            <th>SL NO.</th>
            <th>Center Code</th>
            <th>Center Name</th>
            <th>Details</th>
            <th>Principal</th>
            <th>Exam Year</th>
            <th>Actions</th>
        </tr>
        <?php 
          $sl = 1; // start serial number
        while ($row = $records->fetch_assoc()): 
        ?>
        <tr>
            <td><?= $sl++ ?></td>
            <td><?= strtoupper(htmlspecialchars($row['center_code'])) ?></td>
            <td><?= strtoupper(htmlspecialchars($row['center_name'])) ?></td>
<td><?= strtoupper(htmlspecialchars($row['center_details'])) ?></td>
<td><?= strtoupper(htmlspecialchars($row['principal_name'])) ?></td>
            <td><?= htmlspecialchars($row['exam_year']) ?></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>" class="edit">Edit</a>
                <a href="?delete=<?= $row['id'] ?>" class="delete" onClick="return confirm('Delete this record?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table></div>
</body>
</html>
