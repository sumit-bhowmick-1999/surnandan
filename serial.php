<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>



<?php 
include 'db.php'; // mysqli $conn

$students = [];
$error = "";
$exam_year = "";
$center_code = "";
$start_phone = "";

if (isset($_POST['search'])) {
    $exam_year   = $_POST['exam_year']   ?? '';
    $center_code = $_POST['center_code'] ?? '';
    $start_phone = $_POST['start_phone'] ?? '';

    if ($exam_year !== '' && $center_code !== '') {
       
       $q = $conn->prepare("
    SELECT s.id as student_id, s.student_name, s.roll
    FROM centers c
    LEFT JOIN students s ON c.id = s.center_id
    WHERE c.exam_year = ? AND c.center_code = ?
    ORDER BY s.roll ASC
");
$q->bind_param("ss", $exam_year, $center_code);
$q->execute();
$res = $q->get_result();

$students = [];
$counter = 0;

while ($row = $res->fetch_assoc()) {
    if ($row['student_id']) {
        // independent sequence, increase by counter
        $phone_value = ($start_phone !== '') ? (intval($start_phone) + $counter) : '';

        if ($phone_value !== '') {
            $up = $conn->prepare("UPDATE students SET phone = ? WHERE id = ?");
            $up->bind_param("si", $phone_value, $row['student_id']);
            $up->execute();
            $up->close();
        }

        $students[] = [
            'id'           => $row['student_id'],
            'student_name' => $row['student_name'],
            'roll'         => $row['roll'],
            'phone'        => $phone_value
        ];

        $counter++; // increment after each student
    }
}


        if (empty($students)) {
            $error = "No students found for given Session & Center Code.";
        }
    } else {
        $error = "Please enter Session and Center Code.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Serial Management</title>
    <style>
        body { margin:0; font-family: Arial, sans-serif; background:#f5f8ff; color:#1f2d3d; }
        .navbar { background:#2c3e50; padding:10px; display:flex; gap:8px; }
        .navbar a{ color:#fff; text-decoration:none; padding:8px 14px; border-radius:6px; background:#34495e; font-size:14px;}
        .navbar a:hover{ background:#1abc9c; }
        .wrap { padding:16px; }
        .panel { background:#fff; border:1px solid #e6ecf5; border-radius:10px; padding:16px; }
        input[type=text]{ padding:8px; border:1px solid #ccc; border-radius:6px; }
        button { background:#1abc9c; color:#fff; border:0; padding:8px 14px; border-radius:6px; cursor:pointer; }
        button:hover{ opacity:.9; }
        .error{ color:#b00020; font-weight:bold; margin-top:8px; }
        table{ width:100%; border-collapse:collapse; margin-top:16px; }
        th, td{ border:1px solid #ccc; padding:8px; text-align:center; }
        th{ background:#2c3e50; color:#fff; }
    </style>
</head>
<body>
    <div class="navbar">
         <a href="index.php" class="tab-btn " > HOME</a>
		 	<a href="center_add.php" class="tab-btn "  > CENTRE ADD</a>
           <a href="center_details.php" class="tab-btn " > CENTRE EDIT</a>
           <a href="students_add.php" class="tab-btn " > STUDENT ADD</a>
           <a href="students.php" class="tab-btn " > STUDENT EDIT</a>
            <a href="marks_entry.php" class="tab-btn "> STUDENT LIST</a>
           
         
           <a href="serial.php" class="tab-btn " style="background:#16a085;" >SERIAL MANAGEMENT</a>
            <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
           <a href="logout.php" class="tab-btn " >LOGOUT</a>
    </div>

    <div class="wrap">
        <div class="panel">
            <h2>Serial Management</h2>
            <form method="post">
                
                <label>Center Code</label>
                <input type="text" name="center_code" value="<?= htmlspecialchars($center_code) ?>" required>
                <label>Session</label>
                <input type="text" name="exam_year" value="<?= htmlspecialchars($exam_year) ?>" required>
                <label>Start Serial No. from</label>
                <input type="text" name="start_phone" value="<?= htmlspecialchars($start_phone) ?>" required>
                <button type="submit" name="search">Search & Save</button>
            </form>
            <br>
            <a href="serial.php" style="background:#28a745; color:#fff; padding:6px 12px; border-radius:4px; text-decoration:none;">Refresh</a>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
        </div>

        <?php if (!empty($students)): ?>
            <div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Roll</th>
                            <th>Serial No.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $stu): ?>
                        <tr>
                            <td><?= htmlspecialchars($stu['id']) ?></td>
                            <td><?= strtoupper(htmlspecialchars($stu['student_name'])) ?></td>
                            <td><?= htmlspecialchars($stu['roll']) ?></td>
                            <td><?= htmlspecialchars($stu['phone']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
