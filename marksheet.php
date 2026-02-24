<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

include 'db.php';

/* ========= INPUT ========= */
$center_code = $_GET['center_code'] ?? '';
$exam_year   = $_GET['exam_year'] ?? '';

$students = [];
$center_name = $center_details = $principal_name = "";

if ($center_code && $exam_year) {

    $stmt = $conn->prepare("
    SELECT 
        c.center_name, c.center_details, c.principal_name,
        s.id AS student_id, s.student_name, s.guardian_name,
        s.roll, s.semester,
        ss.subject_name,
        m.theory1, m.theory2, m.practical1, m.practical2, m.mp,
        m.total, m.division, m.distinction
    FROM centers c
    LEFT JOIN students s ON c.id = s.center_id
    LEFT JOIN student_subjects ss ON ss.student_id = s.id
    LEFT JOIN marks m ON m.student_id = s.id
    WHERE c.center_code = ? AND c.exam_year = ?
    ORDER BY s.roll ASC
");

    $stmt->bind_param("ss", $center_code, $exam_year);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {

        $center_name     = $row['center_name'];
        $center_details  = $row['center_details'];
        $principal_name  = $row['principal_name'];

        $students[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
   <title>RESULT SHEET OF <?php echo htmlspecialchars($center_code); ?> </title>

<style>
table{width:100%;border-collapse:collapse; border:1px solid black;font-size:12px}
th,td{border:1px solid black;padding:4px;text-align:center}
thead th{font-weight:bold}
body{font-family:Arial}
</style>
<link rel="stylesheet" href="marks_entry.css">
</head>

<body>
<div class="navbar">
       <a href="index.php" class="tab-btn " > HOME</a>
		 	<a href="center_add.php" class="tab-btn "  > CENTRE ADD</a>
           <a href="center_details.php" class="tab-btn " > CENTRE EDIT</a>
           <a href="students_add.php" class="tab-btn " > STUDENT ADD</a>
           <a href="students.php" class="tab-btn " > STUDENT EDIT</a>
            <a href="marks_entry.php" class="tab-btn "> STUDENT LIST</a>
            
           <a href="marksheet.php" class="tab-btn "  style="background:#16a085;"> RESULT SHEET</a>
           <a href="signature.php" class="tab-btn " > SIGNATURE SHEET</a>
           <a href="serial.php" class="tab-btn " >SERIAL MANAGEMENT</a>
            <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
           <a href="logout.php" class="tab-btn " >LOGOUT</a>
    </div>
<!-- PRINT BUTTON -->
<div style="text-align:right;margin-bottom:10px;"><br>
<button onClick="printDiv('printArea')">🖨️ Print Page</button><br><br>
</div>

<div id="printArea">

<!-- HEADER -->
<div style="display:flex;justify-content:space-between;font-size:12px;">
<div>
Center Code: <b><?= htmlspecialchars($center_code) ?></b><br>
Session: <b><?= htmlspecialchars($exam_year) ?></b><br>
Principal: <b><?= htmlspecialchars(strtoupper($principal_name)) ?></b><br>
Center: <b><?= htmlspecialchars(strtoupper($center_name)) ?></b><br>
Address: <b><?= htmlspecialchars(strtoupper($center_details)) ?></b>
</div>

<div>
<img src="img/logo.png" height="70">
</div>

<div style="text-align:right;font-size:10px;">
<b style="font-size:16px;">SURNANDAN BHARATI</b><br>
D 24/2, Rabindrapally, Kolkata-700086<br>
Phone: 62919 48648 / 89810 04151<br>
Email: surnandanbharati2011@gmail.com<br>
Website: www.surnandanbharati.org <br>
  <span style="font-size:9px;">Dist. : 80%, 1st div. : 60%, 2nd div. : 45%, 3rd div. : 30%</span>
</div>
</div>

<br>

<table>
<thead>
<tr>
<th rowspan="3">SL</th>
<th rowspan="3">NAME</th>
<th rowspan="3">ROLL</th>
<th rowspan="3">YEAR</th>
<th rowspan="3">SUBJECT</th>
<th colspan="5">MARKS OBTAINED</th>
<th rowspan="3">TOTAL</th>
<th rowspan="3">DIVISION</th>
<th rowspan="3">DISTINCTION</th>
</tr>
<tr>
<th colspan="2">THEORY</th>
<th colspan="2">PRACTICAL</th>
<th rowspan="2">MP</th>
</tr>
<tr>
<th>1ST</th><th>2ND</th>
<th>1ST</th><th>2ND</th>
</tr>
</thead>

<tbody>
<?php $sl=1; foreach ($students as $s): ?>
<tr>
<td><?= $sl++ ?></td>
<td style="text-align:left"><?= strtoupper($s['student_name']) ?></td>
<td><?= $s['roll'] ?></td>
<td><?= strtoupper($s['semester']) ?></td>
<td><?= strtoupper($s['subject_name'] ?? 'ANKAN') ?></td>

<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>

<td>&nbsp;</td>
<td>&nbsp;</td>
<td>&nbsp;</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<!-- SIGNATURE -->
<br><br><br><br><br>
<div style="display:flex;justify-content:space-between">
<div style="border-top:1px solid black;width:250px;text-align:center">
Signature of the Principal
</div>
<div style="border-top:1px solid black;width:250px;text-align:center">
Signature of the Examiner
</div>
</div>

</div>

<script>
function printDiv(id){
    let c=document.body.innerHTML;
    document.body.innerHTML=document.getElementById(id).innerHTML;
    window.print();
    document.body.innerHTML=c;
}
</script>

</body>
</html>
