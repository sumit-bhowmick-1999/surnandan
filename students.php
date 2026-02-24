<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>


<?php

include 'db.php';

header("Cache-Control: no-store");

$msg = "";

/* ---------- Tiny API: get centers by exam year (for dropdown) ---------- */
if (isset($_GET['api']) && $_GET['api'] === 'centers') {
    header('Content-Type: application/json');
    $year = $conn->real_escape_string($_GET['year'] ?? '');
    $out = [];
    if ($year !== '') {
        $q = $conn->query("SELECT id, center_code, center_name FROM centers WHERE exam_year='$year' ORDER BY center_code");
        while ($r = $q->fetch_assoc()) $out[] = $r;
    }
    echo json_encode($out);
    exit;
}

/* ----------------------------- Insert/Update ---------------------------- */
if (isset($_POST['submit'])) {
    $id            = $_POST['id'] ?? '';
    $student_name  = trim($_POST['student_name']);
    $guardian_name = trim($_POST['guardian_name']);
    $exam_year     = trim($_POST['exam_year']);
    $center_code   = trim($_POST['center_code']);  
    $roll          = intval($_POST['roll']);
    $phone         = trim($_POST['phone']);
    $semester      = trim($_POST['semester']);
    $subjects      = $_POST['subjects'] ?? [];

    // ✅ remember values in session
    $_SESSION['exam_year']   = $exam_year;
    $_SESSION['center_code'] = $center_code;
    $_SESSION['subjects']  = $subjects;
    $_SESSION['roll']  = $roll;

    // find center_id from centers table
    $center_id = 0;
    if ($exam_year && $center_code) {
        $stmt = $conn->prepare("SELECT id FROM centers WHERE exam_year=? AND center_code=? LIMIT 1");
        $stmt->bind_param("ss", $exam_year, $center_code);
        $stmt->execute();
        $stmt->bind_result($center_id);
        $stmt->fetch();
        $stmt->close();
    }

    if (!$center_id) {
        $msg = "❌ Invalid Exam Year or Center Code.";
    } elseif ($student_name === '' || $exam_year === '' || $roll <= 0) {
        $msg = "❌ Please fill all required fields correctly.";
    } else {
        if ($id === "") {
            // INSERT
            $stmt = $conn->prepare("INSERT INTO students(center_id, student_name, guardian_name, phone, exam_year, semester, roll) VALUES(?,?,?,?,?,?,?)");
            $stmt->bind_param("isssssi", $center_id, $student_name, $guardian_name, $phone, $exam_year, $semester, $roll);
            if ($stmt->execute()) {
                $student_id = $stmt->insert_id;
                foreach ($subjects as $sub) {
                    $sub = trim($sub);
                    if ($sub !== "") {
                        $s = $conn->prepare("INSERT INTO student_subjects(student_id, subject_name) VALUES(?,?)");
                        $s->bind_param("is", $student_id, $sub);
                        $s->execute();
                        $s->close();
                    }
                }
                $msg = "✅ Student added successfully.";
               
            } else {
                $msg = ($conn->errno == 1062)
                    ? "⚠️ Roll number already exists for this Exam Year."
                    : "Error: " . $conn->error;
            }
            $stmt->close();
        } else {
            // UPDATE
            $id = intval($id);
            $stmt = $conn->prepare("UPDATE students SET center_id=?, semester=?, student_name=?, phone=?, guardian_name=?, exam_year=?, roll=? WHERE id=?");
            $stmt->bind_param("isssssii", $center_id, $semester, $student_name, $phone, $guardian_name, $exam_year, $roll, $id);
            if ($stmt->execute()) {
                $conn->query("DELETE FROM student_subjects WHERE student_id=$id");
                foreach ($subjects as $sub) {
                    $sub = trim($sub);
                    if ($sub !== "") {
                        $s = $conn->prepare("INSERT INTO student_subjects(student_id, subject_name) VALUES(?,?)");
                        $s->bind_param("is", $id, $sub);
                        $s->execute();
                        $s->close();
                    }
                }
                $msg = "✏️ Student updated successfully.";
                // ✅ clear remembered values after update
                unset($_SESSION['exam_year'], $_SESSION['center_code'], $_SESSION['subjects']);
            } else {
                $msg = ($conn->errno == 1062)
                    ? "⚠️ Roll number already exists for this Exam Year."
                    : "Error: " . $conn->error;
            }
            $stmt->close();
        }
    }
}


/* ------------------------------ Search ------------------------------ */
$where = "1";

if (!empty($_GET['session'])) {
    $session = $conn->real_escape_string($_GET['session']);
    $where .= " AND s.exam_year LIKE '%$session%'";
}

if (!empty($_GET['center_code'])) {
    $center_code = $conn->real_escape_string($_GET['center_code']);
    $where .= " AND c.center_code LIKE '%$center_code%'";
}

$sql = "
  SELECT s.*, c.center_code, c.center_name
  FROM students s
  JOIN centers c ON c.id = s.center_id
  WHERE $where
  ORDER BY s.exam_year DESC, s.roll ASC LIMIT 5
";
$list = $conn->query($sql);


/* -------------------------------- Delete -------------------------------- */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: students.php");
    exit;
}

/* ----------------------------- Edit Prefill ----------------------------- */
$editData = ["id"=>"","center_id"=>"","student_name"=>"","guardian_name"=>"","phone"=>"","exam_year"=>"","roll"=>"","semester"=>""];
$editSubjects = [];
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM students WHERE id=$id");
    if ($res && $res->num_rows) {
        $editData = $res->fetch_assoc();
        $subRes = $conn->query("SELECT subject_name FROM student_subjects WHERE student_id=$id");
        while ($s = $subRes->fetch_assoc()) $editSubjects[] = $s['subject_name'];
    }
}

/* ----------------------- Dropdown: distinct exam years ------------------ */
$years = $conn->query("SELECT DISTINCT exam_year FROM centers ORDER BY exam_year DESC");
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>STUDENT EDIT</title>
 <link rel="stylesheet" href="./css/center_details.css">
<style>
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background-color: lightskyblue;
        }
        .navbar {
            background:#2c3e50;
            padding:10px; display:flex; gap:8px; align-items:center;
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
<script>
async function loadCenters(year, preselectId = "") {
  const sel = document.getElementById('center_id');
  sel.innerHTML = '<option value="">-- Select Center --</option>';
  if (!year) return;
  try {
    const res = await fetch(`students.php?api=centers&year=${encodeURIComponent(year)}`, {cache:'no-store'});
    const data = await res.json();
    data.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.textContent = `${c.center_code} — ${c.center_name}`;
      if (String(c.id) === String(preselectId)) opt.selected = true;
      sel.appendChild(opt);
    });
  } catch (e) { alert('Failed to load centers'); }
}
function addSubjectField() {
  const container = document.getElementById("subjectContainer");
  const count = container.querySelectorAll("input[name='subjects[]']").length;
  if (count < 7) {
    const input = document.createElement("input");
    input.type = "text";
    input.name = "subjects[]";
    input.placeholder = "Subject " + (count+1);
    container.appendChild(input);
  } else {
    alert("Max 7 subjects allowed");
  }
}
document.addEventListener('DOMContentLoaded', () => {
  const yearSel = document.getElementById('exam_year');
  const preYear  = yearSel.getAttribute('data-preselect') || '';
  const preCenter = document.getElementById('center_id').getAttribute('data-preselect') || '';
  if (preYear) {
    // when editing
    loadCenters(preYear, preCenter);
  }
  yearSel.addEventListener('change', (e) => loadCenters(e.target.value, ""));
});
</script>
</head>
<body>
<div class="navbar">
        <div class="tabs">
           <a href="index.php" class="tab-btn " > HOME</a>
		 	<a href="center_add.php" class="tab-btn "> CENTRE ADD</a>
           <a href="center_details.php" class="tab-btn " > CENTRE EDIT</a>
           <a href="students_add.php" class="tab-btn " > STUDENT ADD</a>
           <a href="students.php" class="tab-btn "  style="background:#16a085;"  > STUDENT EDIT</a>
 <a href="marks_entry.php" class="tab-btn "> STUDENT LIST</a>
          
 
           <a href="serial.php" class="tab-btn " >SERIAL MANAGEMENT</a>
            <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
           <a href="logout.php" class="tab-btn " >LOGOUT</a>
        </div> 
    </div>

     <div class="content">
  <h2>Student Edit</h2>
  <?php if ($msg) echo "<div class='msg'>$msg</div>"; ?>

  <form method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($editData['id']) ?>">

    <label>Session</label> <br>
    <input type="text" name="exam_year" required 
           value="<?= htmlspecialchars($editData['exam_year'] ?: ($_SESSION['exam_year'] ?? '')) ?>">
    <br>
    <label>Center Code</label> <br>
    <input type="text" name="center_code" required 
       value="<?php 
         if (!empty($editData['center_id'])) {
             $cid = intval($editData['center_id']);
             $c = $conn->query("SELECT center_code FROM centers WHERE id=$cid")->fetch_assoc();
             echo htmlspecialchars($c['center_code'] ?? '');
         } else {
             echo htmlspecialchars($_SESSION['center_code'] ?? '');
         }
       ?>">
    <br>

    <label>Student Name</label><br>
    <input type="text" name="student_name" required value="<?= htmlspecialchars($editData['student_name']) ?>">
    <br>
    <label>Guardian Name</label><br>
    <input type="text" name="guardian_name" required value="<?= htmlspecialchars($editData['guardian_name']) ?>"  >

    <input type="hidden" name="phone" value="<?= htmlspecialchars($editData['phone']) ?>"  >
    <br>
    <label>Year</label><br>
    <select name="semester" style= " width: 75%; 
    padding: 8px; 
    margin: 6px 0; 
    border: 1px solid #ccc; 
    border-radius: 4px;" value="<?= htmlspecialchars($editData['semester']) ?>" >
    <!-- Default choose option -->
    <option value="" disabled <?= empty($editData['semester']) ? "selected" : "" ?>>
        -- Choose Year --
    </option>
    <?php 
    $years = [ "ADYA", "MADHYA" , "PURNA" , "6 MONTH" , "ONE YEAR" ,
           "1ST YEAR", "2ND YEAR", "3RD YEAR", "4TH YEAR", 
    "5TH YEAR", "6TH YEAR", "7TH YEAR", "8TH YEAR"
    ];
    foreach ($years as $year) {
        $selected = ($editData['semester'] == $year) ? "selected" : "";
        echo "<option value=\"$year\" $selected>$year</option>";
    }
    ?>
</select>
    <br>
    <label>Roll No </label><br>
    <input type="number" name="roll" required 
    value="<?= htmlspecialchars($editData['roll'] ?: ($_SESSION['roll'] ?? '')) ?>" >
    <br>
    <label>Subject</label><br>
    <div id="subjectContainer" class="subjects">
      <?php
        $subjectsToShow = $editSubjects ?: ($_SESSION['subjects'] ?? []);
        if ($subjectsToShow) {
          foreach ($subjectsToShow as $i=>$sub) {
            echo "<input type='text' name='subjects[]' value='".htmlspecialchars($sub, ENT_QUOTES)."' placeholder='Subject ".($i+1)."'>";
          }
        } else {
          echo "<input type='text' name='subjects[]' >";
        }
      ?>
    </div>
    <br>
    <button type="submit" name="submit"><?= $editData['id'] ? "Update" : "Submit" ?></button>
  </form>

  <form method="get">
    <input type="text" name="session" placeholder="Enter Session" value="<?= htmlspecialchars($_GET['session'] ?? '') ?>">
    <input type="text" name="center_code" placeholder="Enter Center Code" value="<?= htmlspecialchars($_GET['center_code'] ?? '') ?>">
    <br>  <button type="submit">Search</button>
</form>


    <a href="students.php" style="background:#28a745; color:#fff; padding:6px 12px; border-radius:4px; text-decoration:none;">Refresh</a>

  <h3>All Students List</h3>  
  <table>
    <tr>
      <th>SL NO.</th>
      <th>Session</th>
      <th>Center</th>
      <th>Student</th>
      <th>Guardian</th>
      <th>Serial No</th>
      <th>Year</th>
      <th>Roll</th>
      <th>Subjects</th>
      <th>Actions</th>
    </tr>
    <?php   $sl = 1; while ($row = $list->fetch_assoc()): ?>
      <?php
        $sid = intval($row['id']);
        $subj = $conn->query("SELECT subject_name FROM student_subjects WHERE student_id=$sid ");
        $subs = [];
        while ($s = $subj->fetch_assoc()) $subs[] = $s['subject_name'];
      ?>
      <tr>
          <td><?= $sl++ ?></td>
        <td><?= htmlspecialchars($row['exam_year']) ?></td>
      <td><?= strtoupper(htmlspecialchars($row['center_code'])) ?> — <?= strtoupper(htmlspecialchars($row['center_name'])) ?></td>
<td><?= strtoupper(htmlspecialchars($row['student_name'])) ?></td>
<td><?= strtoupper(htmlspecialchars($row['guardian_name'])) ?></td>
<td><?= strtoupper(htmlspecialchars($row['phone'])) ?></td>
<td><?= strtoupper(htmlspecialchars($row['semester'])) ?></td>
<td><?= strtoupper(htmlspecialchars($row['roll'])) ?></td>
<td><?= strtoupper(htmlspecialchars(implode(", ", $subs))) ?></td>
        <td>
          <a class="edit" href="?edit=<?= $row['id'] ?>">Edit</a> <br><br>
          <a class="delete" href="?delete=<?= $row['id'] ?>" onClick="return confirm('Delete this student?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
    </div>

  <script>
    // If creating new record, auto-load centers for first selected year (if any preselected)
    const preY = document.getElementById('exam_year').getAttribute('data-preselect');
    if (!preY) {
      const current = document.getElementById('exam_year').value;
      if (current) loadCenters(current, "");
    }
  </script>
</body>
</html>
