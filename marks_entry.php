<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

include 'db.php';

$center_id   = "";
$error       = "";
$center_code = "";
$exam_year   = "";
$center_name = "";
$center_info = "";
$principal   = "";

$students    = null;
$subjectsMap = [];
$marksMap    = [];

if (isset($_GET['center_code'], $_GET['exam_year'])) {

    $center_code = trim($_GET['center_code']);
    $exam_year   = trim($_GET['exam_year']);

    if ($center_code === "" || $exam_year === "") {
        $error = "Both fields are required.";
    } else {

       // STEP 1: Center (FETCH DETAILS ALSO)
$stmt = $conn->prepare("
    SELECT id, center_name, center_details, principal_name
    FROM centers 
    WHERE center_code = ? AND exam_year = ?
");
$stmt->bind_param("ss", $center_code, $exam_year);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $centerRow   = $res->fetch_assoc();
    $center_id   = $centerRow['id'];
    $center_name = $centerRow['center_name'];
    $center_info = $centerRow['center_details'];
    $principal   = $centerRow['principal_name'];


            // STEP 2: Students
            $stmt2 = $conn->prepare("
                SELECT id, student_name, guardian_name, phone, semester, roll
                FROM students
                WHERE center_id = ?
                ORDER BY roll ASC
            ");
            $stmt2->bind_param("i", $center_id);
            $stmt2->execute();
            $students = $stmt2->get_result();

            // STEP 3: Subjects
            $stmt3 = $conn->prepare("
                SELECT student_id, subject_name
                FROM student_subjects
                WHERE student_id IN (
                    SELECT id FROM students WHERE center_id = ?
                )
            ");
            $stmt3->bind_param("i", $center_id);
            $stmt3->execute();
            $subjectsRes = $stmt3->get_result();

            while ($row = $subjectsRes->fetch_assoc()) {
                $subjectsMap[$row['student_id']][] = $row['subject_name'];
            }

            // STEP 4: Marks
            $stmt4 = $conn->prepare("
                SELECT student_id, theory1, theory2, practical1, practical2,
                       mp, total, division, distinction
                FROM marks
                WHERE student_id IN (
                    SELECT id FROM students WHERE center_id = ?
                )
            ");
            $stmt4->bind_param("i", $center_id);
            $stmt4->execute();
            $marksRes = $stmt4->get_result();

            while ($m = $marksRes->fetch_assoc()) {
                $marksMap[$m['student_id']] = $m;
            }

        } else {
            $error = "No center found for given details.";
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>STUDENT LIST OF <?= htmlspecialchars($center_code) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="marks_entry.css">
   
</head>

<body>
 <div class="navbar">
        <a href="index.php" class="tab-btn " > HOME</a>
		 	<a href="center_add.php" class="tab-btn "  > CENTRE ADD</a>
           <a href="center_details.php" class="tab-btn " > CENTRE EDIT</a>
           <a href="students_add.php" class="tab-btn " > STUDENT ADD</a>
           <a href="students.php" class="tab-btn " > STUDENT EDIT</a>
            <a href="marks_entry.php" class="tab-btn " style="background:#16a085;"> STUDENT LIST</a>
           
           <a href="serial.php" class="tab-btn " >SERIAL MANAGEMENT</a>
            <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
           <a href="logout.php" class="tab-btn " >LOGOUT</a>
</div>
<br>

<div class="box" >

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>



<form method="GET" style="
max-width:1200px;
margin:auto;
font-family:Arial, sans-serif;
">

<div style="
display:flex;
gap:50px;
align-items:flex-start;
flex-wrap:wrap;
">

<!-- ================= LEFT SEARCH BOX ================= -->
<div style="
flex:0 0 320px;
background:#eef6ff;
border:1px solid #ddd;
border-radius:8px;
padding:20px;
box-shadow:0 4px 8px rgba(0,0,0,0.08);
">

<input type="text"
       name="center_code"
       id="center_code"
       placeholder="Enter Center Code"
       value="<?= htmlspecialchars($center_code ?: 'S-') ?>"
       required
       style="width:100%;   background:#FFFF99; padding:10px; margin:5px 0 15px;
              border:1px solid #ccc; border-radius:4px;">

<script>
const input = document.getElementById('center_code');

input.addEventListener('focus', () => {
  if (input.value === '') {
    input.value = 'S-';
  }
});

input.addEventListener('input', () => {
  // Allow user to erase everything freely
});
</script>


<input type="text"
       name="exam_year"
       id="exam_year"
       placeholder="Enter Exam Year"
       value="<?= htmlspecialchars($exam_year ?: '2025-26') ?>"
       required
       style="width:100%;      background:#FFFF99; padding:10px; margin:5px 0 22px;
              border:1px solid #ccc; border-radius:4px;">

<script>
const examYearInput = document.getElementById('exam_year');

examYearInput.addEventListener('focus', () => {
  if (examYearInput.value.trim() === '') {
    examYearInput.value = '2025-26';
  }
});
</script>




<div style="display:flex; gap:10px;">
  <button type="submit" style="
    width:70%;
    padding:15px;
    background:#27ae60;
    color:#fff;
    border:none;
    border-radius:4px;
    font-weight:bold;
    cursor:pointer;
  ">
    Search Students
  </button>

  <a href="marks_entry.php" style="flex:1;">
    <button type="button" style="
      width:100%;
      padding:15px;
      background:#e67e22;
      color:#fff;
      border:none;
      border-radius:4px;
      font-weight:bold;
      cursor:pointer;
    ">
      Refresh
    </button>
  </a>
</div>

</a>

</div>

<!-- ================= RIGHT DETAILS & ACTIONS ================= -->
<div style="
flex:1;
background:#eef6ff;
border:1px solid #ddd;
border-radius:8px;
padding:20px;
box-shadow:0 4px 8px rgba(0,0,0,0.08);
">

<?php if ($center_id): ?>
<div style="
background:#eef6ff;
padding:15px;

margin-bottom:20px;
font-size:16px;
line-height:1.6;
">
<div>Principal Name: <strong><?= htmlspecialchars(strtoupper($principal)) ?></strong></div>
<div>Centre Name: <strong><?= htmlspecialchars(strtoupper($center_name)) ?></strong></div>
<div>Centre Details: <strong><?= htmlspecialchars(strtoupper($center_info)) ?></strong></div>
</div>
<?php else: ?>
<p style="color:#777;">Search a center to view details.</p>
<?php endif; ?>

<?php if (!empty($center_code) && !empty($exam_year)): ?>
<div style="display:flex; gap:10px; flex-wrap:wrap;">

<a href="marksheet.php?center_code=<?= urlencode($center_code) ?>&exam_year=<?= urlencode($exam_year) ?>" target="_blank" style="flex:1;">
<button type="button" style="
width:100%;
padding:12px;
background:#2980b9;
color:#fff;
border:none;
border-radius:4px;
font-weight:bold;
cursor:pointer;
">
📄 Print Result Sheet
</button>
</a>

<a href="signature.php?center_code=<?= urlencode($center_code) ?>&exam_year=<?= urlencode($exam_year) ?>&search=" target="_blank">
<button type="button" style="
width:100%;
padding:12px;
background:#e67e22;
color:#fff;
border:none;
border-radius:4px;
font-weight:bold;
cursor:pointer;
">
✍ Print Signature Sheet
</button>
</a>

<a href="marksheet1.php?center_code=<?= urlencode($center_code) ?>&exam_year=<?= urlencode($exam_year) ?>" target="_blank" style="flex:1;">
<button type="button" style="
width:100%;
padding:12px;
background:#c0392b;
color:#ffff00;
border:none;
border-radius:4px;
font-weight:bold;
cursor:pointer;
">
🏆 Final Result Sheet
</button>
</a>

</div>
<?php endif; ?>

</div>

</div>
</form>





<?php if ($center_id && $students && $students->num_rows > 0): ?>

<table border="1" cellpadding="8" cellspacing="0" style="text-align:center; margin-top:20px; table-layout: fixed; width: max-content;">
    <tr style="background:#2980b9; color:#fff;">
        <th  rowspan="2">SL</th>
        <th rowspan="2">NAME</th>
        <th rowspan="2">GUARDIAN</th>
        <th rowspan="2">ROLL</th>
        <th rowspan="2">YEAR</th>
        <th rowspan="2">SUBJECT</th>
        <th rowspan="2">SERIAL</th>
        <th colspan="2">THEORY</th>
        <th colspan="2">PRACTICAL</th>
        <th rowspan="2">MP</th>
        <th rowspan="2">TOTAL</th>
        <th rowspan="2">DIVISION</th>
        <th rowspan="2">DISTINCTION</th>
        <th rowspan="2">EDIT</th>
        <th rowspan="2">A/C</th>
        <th rowspan="2">M/S</th>
        <th rowspan="2">C/F</th>
        <th rowspan="2">D/L</th>
    </tr>
    <tr style="background:#2980b9; color:#fff;">
        <th>1ST</th>
        <th>2ND</th>
        <th>1ST</th>
        <th>2ND</th>
    </tr>

<?php $sl = 1; ?>
<?php while ($s = $students->fetch_assoc()): 
    $m = $marksMap[$s['id']] ?? null;
?>
<tr class="readonly" id="row-<?= $s['id'] ?>"   >
    <td><?= $sl++; ?></td>

<td>
    <textarea 
     style="
            width: 300px;
            height: 70px;
            padding: 8px;
            resize: none;
            border: none;
            outline: none;
            box-shadow: none;
            background: transparent;
            font-size: 18px;
            font-family: inherit;
            box-sizing: border-box;
        "
    class="live-student name-field"
    data-sid="<?= $s['id'] ?>"
    data-field="student_name"
    rows="2"><?= htmlspecialchars($s['student_name']) ?></textarea>
</td>

<td>
    <textarea
        style="
            width: 300px;    
            height: 70px;
            padding: 1px;
            resize: none;
            border: none;
            outline: none;
            box-shadow: none;
            background: transparent;
            font-size: 18px;
            font-family: inherit;
            box-sizing: border-box;
        "
        class="live-student name-field"
        data-sid="<?= $s['id'] ?>"
        data-field="guardian_name"
        rows="2"><?= htmlspecialchars($s['guardian_name']) ?></textarea>
</td>


<td>
    <input style="
            width: 75px;
           box-shadow: none;
            background: transparent;
			font-size: 18px;
			text-align:	center;
			"

            type="text"
           class="live-student"
           data-sid="<?= $s['id'] ?>"
           data-field="roll"
           value="<?= htmlspecialchars($s['roll']) ?>"
           size="5">
</td>

<td>
  <select
    style="
        width: 120px;
        font-size: 18px;
        text-align: center;
        box-shadow: none;
        background: transparent;"
    class="live-student semester-field"
    data-sid="<?= $s['id'] ?>"
    data-field="semester"
    disabled
>

        <?php
        $semesters = ['ADYA', 'MADHYA', 'PURNA', '6 MONTH', 'ONE YEAR', '1ST YEAR', '2ND YEAR', '3RD YEAR', '4TH YEAR', '5TH YEAR', '6TH YEAR', '7TH YEAR', '8TH YEAR'];
        foreach ($semesters as $sem) {
            $selected = ($s['semester'] == $sem) ? 'selected' : '';
            echo "<option value=\"$sem\" $selected> $sem</option>";
        }
        ?>
    </select>
</td>


<script>
document.querySelectorAll('.live-student').forEach(el => {
    el.addEventListener('change', function () {
        const sid = this.dataset.sid;
        const field = this.dataset.field;
        const value = this.value;

        fetch('save_student.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                sid: sid,
                field: field,
                value: value
            })
        });
    });
});

</script>


<td>
<?php
if (!empty($subjectsMap[$s['id']])) {
    foreach ($subjectsMap[$s['id']] as $sub) {
        echo '
        <textarea
            class="live-subject"
            data-sid="'.$s['id'].'"
            style="
                width:130px;
                height:100px;
 
                font-size:18px;
				padding-top: 15px;
                text-align:center;
                box-shadow:none;
                background:transparent;
                resize:none;
                overflow-wrap:break-word;
                word-wrap:break-word;
                white-space:pre-wrap;
            "
        >'.htmlspecialchars($sub).'</textarea>
        ';
    }
}
?>
</td>

<td style="background-color:#FFFFCC;" >
    <input  style="
            width: 70px;
           
            font-size: 16px;
			text-align:	center;
            box-shadow: none;
            background: transparent;" type="text"
           class="live-student"
           data-sid="<?= $s['id'] ?>"
           data-field="phone"
           value="<?= htmlspecialchars($s['phone']) ?>"
           size="10">
</td>

   <td>
    <input style="
            width: 35px;
            
            font-size: 18px;
			text-align:	center;
            box-shadow: none;
			
            background: transparent;"
             type="text" class="mark-input"
        data-sid="<?= $s['id'] ?>"
        data-field="theory1"
         data-year="<?= strtoupper($s['semester']) ?>"
        value="<?= $m['theory1'] ?? '' ?>" size="3">
</td>

<td>
    <input style="
            width: 35px;
            
            font-size: 18px;
			text-align:	center;
            box-shadow: none;
            background: transparent;" type="text" class="mark-input"
        data-sid="<?= $s['id'] ?>"
        data-field="theory2"
         data-year="<?= strtoupper($s['semester']) ?>"
        value="<?= $m['theory2'] ?? '' ?>" size="3">
</td>

<td>
    <input style="
            width: 35px;
            
            font-size: 18px;
			text-align:	center;
            box-shadow: none;
            background: transparent;" type="text" class="mark-input"
        data-sid="<?= $s['id'] ?>"
        data-field="practical1"
         data-year="<?= strtoupper($s['semester']) ?>"
        value="<?= $m['practical1'] ?? '' ?>" size="3">
</td>

<td>
    <input style="
            width: 35px;
            
            font-size: 18px;
			text-align:	center;
            box-shadow: none;
            background: transparent;" type="text" class="mark-input"
        data-sid="<?= $s['id'] ?>"
        data-field="practical2"
         data-year="<?= strtoupper($s['semester']) ?>"
        value="<?= $m['practical2'] ?? '' ?>" size="3">
</td>

<td>
    <input style="
            width: 35px;
            
            font-size: 18px;
			text-align:	center;
            box-shadow: none;
            background: transparent;" type="text" class="mark-input"
        data-sid="<?= $s['id'] ?>"
        data-field="mp"
         data-year="<?= strtoupper($s['semester']) ?>"
        value="<?= $m['mp'] ?? '' ?>" size="3">
</td>

<td style="font-size: 18px; text-align:	center;" id="total-<?= $s['id'] ?>"><?= $m['total'] ?? '-' ?></td>
<td style="font-size: 18px; text-align:	center;" id="division-<?= $s['id'] ?>"><?= $m['division'] ?? '-' ?></td>
<td style="font-size: 18px; text-align:	center;" id="distinction-<?= $s['id'] ?>"><?= $m['distinction'] ?? '-' ?></td>

    <td>
    <button style="background-color:#00FFFF;" type="button"
            class="edit-btn"
            data-sid="<?= $s['id'] ?>">
        <i class="fas fa-edit"></i> Edit
    </button>
    </td>
   <td>
    <a href="admit.php?sid=<?= $s['id']; ?>" target="_blank">
        <i class="fas fa-id-card"
           title="Admit Card"
           style="font-size:24px;color:#007bff;"></i>
    </a>
</td>

<td>
    <a href="design1.php?sid=<?= $s['id']; ?>" target="_blank">
        <i class="fas fa-file-alt"
           title="Marksheet"
           style="font-size:24px;color:#28a745;"></i>
    </a>
</td>

<?php
$semester = strtoupper(trim($s['semester']));
$designFile = "design2.php"; // default fallback

if (in_array($semester, ['ADYA', 'MADHYA', 'PURNA'])) {
    $designFile = "design2_adya_madhya_purna_final.php";

} elseif (in_array($semester, ['6 MONTH', '1ST YEAR'])) {
    $designFile = "design2_1st_year_6months_final.php";

} elseif (in_array($semester, ['2ND YEAR', '4TH YEAR', '6TH YEAR'])) {
    $designFile = "design2_2nd_4th_6th_final.php";

} elseif (in_array($semester, ['ONE YEAR', '3RD YEAR'])) {
    $designFile = "design2_3rd_one_year.php";

} elseif (in_array($semester, [ '5TH YEAR' ])) {
    $designFile = "design2_dropdown.php";
}
elseif (in_array($semester, [ '7TH YEAR' ])) {
    $designFile = "design2_dropdown7.php";
}
elseif (in_array($semester, [ '8TH YEAR' ])) {
    $designFile = "design2_dropdown8.php";
}
?>

<td>
    <a href="<?= $designFile ?>?sid=<?= $s['id']; ?>" target="_blank">
        <i class="fas fa-note-sticky"
           title="Certificate"
           style="font-size:24px;color:#ffc107;"></i>
    </a>
</td>

<td>
    <button type="button"
            class="delete-btn"
            data-sid="<?= $s['id'] ?>"
            style="background:none;border:none;cursor:pointer;">
        <i class="fas fa-trash"
           title="Delete"
           style="font-size:24px;color:red;"></i>
    </button>
</td>


</tr>
<?php endwhile; ?>
</table>

<?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('.edit-btn').on('click', function () {

    let sid = $(this).data('sid');
    let row = $('#row-' + sid);

    if (row.hasClass('readonly')) {

        // ENABLE EDIT MODE
        row.removeClass('readonly').addClass('editing');

        // Enable semester dropdown ONLY now
        row.find('.semester-field').prop('disabled', false);

        $(this).html('<i class="fas fa-save"></i> Save');

    } else {

        // DISABLE EDIT MODE
        row.removeClass('editing').addClass('readonly');

        // Disable semester dropdown again
        row.find('.semester-field').prop('disabled', true);

        $(this).html('<i class="fas fa-edit"></i> Edit');
    }
});
</script>


<script>
function getRules(year) {
    year = year.toUpperCase();

    return {
        ADYA:      { practical1:100 },
        MADHYA:    { practical1:100 },

        PURNA:     { theory1:100, practical1:100 },
        "6 MONTH": { theory1:100, practical1:100 },
        "ONE YEAR":{ theory1:100, practical1:100 },
        "1ST YEAR":{ theory1:100, practical1:100 },
        "2ND YEAR":{ theory1:100, practical1:100 },
        "3RD YEAR":{ theory1:100, practical1:100 },
        "4TH YEAR":{ theory1:100, practical1:100 },

        "5TH YEAR":{ theory1:100, theory2:100, practical1:100, practical2:100 },
        "6TH YEAR":{ theory1:100, theory2:100, practical1:100, practical2:100 },

        "7TH YEAR":{ theory1:100, theory2:100, practical1:100, practical2:100, mp:100 },

        "8TH YEAR":{ practical1:200, practical2:200, mp:100 }
    }[year] || {};
}

// Disable all first
$('.mark-input').each(function(){
    $(this).prop('disabled', true).attr('max', '');
});

// Enable per rule
$('.mark-input').each(function(){
    let year  = $(this).data('year');
    let field = $(this).data('field');
    let rules = getRules(year);

    if (rules[field] !== undefined) {
        $(this).prop('disabled', false)
               .attr('max', rules[field]);
    }
});

$('.mark-input').on('keyup change', function () {

    let sid   = $(this).data('sid');
    let field = $(this).data('field');
    let year  = $(this).data('year');
    let rules = getRules(year);

    let value = $(this).val().toUpperCase();

    if (value === 'A') {
        $(this).val('A');
    } else {
        let max = rules[field] ?? 0;
        if (!/^\d{0,3}$/.test(value) || value > max) {
            $(this).val('');
            return;
        }
    }

    $.ajax({
        url: 'ajax_save_marks.php',
        type: 'POST',
        dataType: 'json',
        data: {
            student_id: sid,
            field: field,
            value: value,
            year: year
        },
        success: function (res) {
            if (res.success) {
                $('#total-' + sid).text(res.total);
                $('#division-' + sid).text(res.division);
                $('#distinction-' + sid).text(res.distinction);
            }
        }
    });
});
</script>
<script>
/* ========= LIVE UPDATE : STUDENTS TABLE ========= */
$('.live-student').on('keyup change', function () {

    let sid   = $(this).data('sid');
    let field = $(this).data('field');
    let value = $(this).val();

    $.ajax({
        url: 'ajax_update_student.php',
        type: 'POST',
        data: {
            student_id: sid,
            field: field,
            value: value
        }
    });
});

/* ========= LIVE UPDATE : SUBJECTS ========= */
$('.live-subject').on('keyup change', function () {

    let sid   = $(this).data('sid');
    let value = $(this).val();

    $.ajax({
        url: 'ajax_update_subject.php',
        type: 'POST',
        data: {
            student_id: sid,
            subject: value
        }
    });
});
</script>

<script>
$('.delete-btn').on('click', function () {

    let sid = $(this).data('sid');
    let row = $('#row-' + sid);

    if (!confirm("⚠️ Are you sure you want to delete this student?\nThis action cannot be undone.")) {
        return;
    }

    $.ajax({
        url: 'ajax_delete_student.php',
        type: 'POST',
        dataType: 'json',
        data: { student_id: sid },
        success: function (res) {
            if (res.success) {
                row.fadeOut(400, function () {
                    $(this).remove();
                });
            } else {
                alert("❌ Delete failed. Try again.");
            }
        },
        error: function () {
            alert("⚠️ Server error.");
        }
    });
});
</script>

</body>
</html>
