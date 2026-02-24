<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

include 'db.php'; // mysqli $conn

// ---------- Helpers ----------
function normalize_year($raw) {
    $s = strtoupper(trim($raw));
    $s = str_replace([' YEAR', ' YEARS'], '', $s);
    if (strpos($s, 'ADYA') !== false)   return 'ADYA';
    if (strpos($s, 'MADHYA') !== false) return 'MADHYA';
    if (strpos($s, 'PURNA') !== false)  return 'PURNA';

    if (strpos($s, '6 MONTH') !== false)  return '6 MONTH';
    if (strpos($s, 'ONE YEAR') !== false)  return 'ONE YEAR';   

    if (preg_match('/(8|EIGHT)/', $s)) return '8TH';
    if (preg_match('/(7|SEVEN)/', $s)) return '7TH';
    if (preg_match('/(6|SIX)/', $s))   return '6TH';
    if (preg_match('/(5|FIVE)/', $s))  return '5TH';
    if (preg_match('/(4|FOUR)/', $s))  return '4TH';
    if (preg_match('/(3|THREE)/', $s)) return '3RD';
    if (preg_match('/(2|TWO)/', $s))   return '2ND';
     // Only match "1" or "FIRST" as 1ST (not "ONE YEAR")
    if (preg_match('/(^1ST$|FIRST)/', $s)) return '1ST';
    return $s; // fallback
}

function get_year_rules($year) {
    // All maxima (default 0 meaning not allowed)
    $r = [
        'theory1'    => 0,
        'theory2'    => 0,
        'practical1' => 0,
        'practical2' => 0,
        'mp'         => 0,
    ];

    switch ($year) {
        case 'ADYA':
        case 'MADHYA':
            $r['practical1'] = 100;
            break;

        case 'PURNA':
        case '6 MONTH':
        case 'ONE':
        case '1ST':
        case '2ND':
        case '3RD':
        case '4TH':
            $r['theory1']    = 100;
            $r['practical1'] = 100;
            break;

        case '5TH':
        case '6TH':
            $r['theory1']    = 100;
            $r['theory2']    = 100;
            $r['practical1'] = 100;
            $r['practical2'] = 100;
            break;

        case '7TH':
            $r['theory1']    = 100;
            $r['theory2']    = 100;
            $r['practical1'] = 100;
            $r['practical2'] = 100;
            $r['mp']         = 100;
            break;

        case '8TH':
            $r['practical1'] = 200;
            $r['practical2'] = 200;
            $r['mp']         = 100;
            break;
    }

    $max_total = array_sum($r);
    return [$r, $max_total];
}

// Ensure marks table exists (safe if already there)
$conn->query("
CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL DEFAULT 0,
    theory1 VARCHAR(11) DEFAULT NULL,
    theory2 VARCHAR(11) DEFAULT NULL,
    practical1 VARCHAR(11) DEFAULT NULL,
    practical2 VARCHAR(11) DEFAULT NULL,
    mp VARCHAR(55) DEFAULT NULL,
    total INT DEFAULT 0,
    division VARCHAR(20) DEFAULT NULL,
    distinction VARCHAR(20) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_student_subject (student_id, subject_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// ---------- Page State ----------
$students = [];
$error = "";
$exam_year = "";
$center_code = "";

if (isset($_GET['search'])) {
    $exam_year  = $_GET['exam_year']  ?? '';
    $center_code= $_GET['center_code']?? '';

    if ($exam_year !== '' && $center_code !== '') {
        $q = $conn->prepare("SELECT id FROM centers WHERE exam_year = ? AND center_code = ?");
        $q->bind_param("ss", $exam_year, $center_code);
        $q->execute();
        $res = $q->get_result();
        if ($res->num_rows) {
            $center_id = $res->fetch_assoc()['id'];
            $s = $conn->prepare("SELECT * FROM students WHERE center_id = ? ORDER BY roll ASC");
            $s->bind_param("i", $center_id);
            $s->execute();
            $students = $s->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            $error = "No center found for given Session & Center Code.";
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
    <title>STUDENTS LIST</title>
    <link rel="stylesheet" href="view_students.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    <div class="navbar">
        <a href="index.php" class="tab-btn " > HOME</a>
		 	<a href="center_add.php" class="tab-btn "  > CENTRE ADD</a>
           <a href="center_details.php" class="tab-btn " > CENTRE EDIT</a>
           <a href="students_add.php" class="tab-btn " > STUDENT ADD</a>
           <a href="students.php" class="tab-btn " > STUDENT EDIT</a>
            <a href="view_students.php" class="tab-btn " style="background:#16a085;"> STUDENT LIST</a>
            <a href="absent.php" class="tab-btn "> MARK ABSENT</a>
           <a href="serial.php" class="tab-btn " >SERIAL MANAGEMENT</a>
            <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
           <a href="logout.php" class="tab-btn " >LOGOUT</a>
    </div>

    <div class="wrap">
        <div class="panel">
            <h2>Student List For</h2>

            <form method="get">
    <div class="row">
        <div>
            <label>Center Code</label><br>
            <input type="text" name="center_code"
                   value="<?php echo htmlspecialchars($_GET['center_code'] ?? ''); ?>"
                   required>
        </div>

        <div>
            <label>Session</label><br>
            <input type="text" name="exam_year"
                   value="<?php echo htmlspecialchars($_GET['exam_year'] ?? ''); ?>"
                   required>
        </div>

        <div style="display:flex;" >
            <button type="submit" name="search">Search</button>  &nbsp;
            <?php if (!empty($center_code) && !empty($exam_year)): ?>
    <div style="margin-top:10px;">
        <a href="marksheet.php?center_code=<?= urlencode($center_code) ?>&exam_year=<?= urlencode($exam_year) ?>&search="
           target="_blank">
            <button type="button" style="background:#2980b9;">
                📄 PRINT RESULT SHEET
            </button>
        </a>
    </div>
<?php endif; ?>
&nbsp;
<?php if (!empty($center_code) && !empty($exam_year)): ?>
    <div style="margin-top:10px;">
        <a href="signature.php?center_code=<?= urlencode($center_code) ?>&exam_year=<?= urlencode($exam_year) ?>&search="
           target="_blank">
            <button type="button" style="background:#2980b9;">
                📄 SIGNATURE RESULT SHEET
            </button>
        </a>
    </div>
<?php endif; ?>
        </div>
    </div>
</form>
        
            <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="toolbar">
                <div class="left"><a href="view_students.php"><button type="button">Refresh</button></a></div>
                <div class="right"><small><?php echo !empty($students) ? count($students).' student(s) found' : ''; ?></small></div>						
            </div>

        </div>
		
		
        <?php if (!empty($students)): ?>
            <div class="tbl-wrap sticky-header">
                <table>
                    <thead>
                        <tr>
                            <th rowspan="2">SL. NO.</th>
                            <th rowspan="2">NAME</th>
                            <th rowspan="2">GURDIAN</th>
                            <th rowspan="2">ROLL</th>
                            <th rowspan="2">YEAR</th>
                            <th rowspan="2">SUBJECT</th>
                            <th rowspan="2">SERIAL NO</th>
                            <th colspan="2">THEORETICAL</th>
                            <th colspan="2">PRACTICAL</th>
                            <th rowspan="2">MP</th>
                            <th rowspan="2">TOTAL MARKS</th>
                            <th rowspan="2">DIVISION</th>
                            <th rowspan="2">DISTINCTION</th>
                            <th rowspan="2">ACTION</th>
                             <th rowspan="2">ADMIT</th>
                             <th rowspan="2">M/SHEET</th>
                            <th rowspan="2">CERTI</th>
                        </tr>
                        <tr>
                            <th>1ST</th>
                            <th>2ND</th>
                            <th>1ST</th>
                            <th>2ND</th>
                        </tr>
                    </thead>
					
					
                    <tbody style="border: 2px solid black; border-collapse: collapse;">

                        <?php
                        $sl = 1;
                        foreach ($students as $stu):
                            $sid = (int)$stu['id'];
                            $year_raw = $stu['semester'];
                            $nyear = normalize_year($year_raw);
                            list($yrules, $max_total) = get_year_rules($nyear);

                            // fetch subjects for this student
                            $subStmt = $conn->prepare("SELECT id, subject_name FROM student_subjects WHERE student_id = ?");
                            $subStmt->bind_param("i", $sid);
                            $subStmt->execute();
                            $subRes = $subStmt->get_result();
                            if ($subRes->num_rows == 0) {
                                // If no subject found, render one default subject row "ANKAN" with subject_id 0
                                $subjects = [['id'=>0, 'subject_name'=>'ANKAN']];
                            } else {
                                $subjects = $subRes->fetch_all(MYSQLI_ASSOC);
                            }

                            foreach ($subjects as $sub):
                                $subid = (int)$sub['id'];

                                // marks (left join)
                                $mk = [
                                    'theory1'=>null,'theory2'=>null,'practical1'=>null,'practical2'=>null,'mp'=>null,
                                    'total'=>0,'division'=>null,'distinction'=>null
                                ];
                                $mstmt = $conn->prepare("SELECT theory1,theory2,practical1,practical2,mp,total,division,distinction FROM marks WHERE student_id=? AND subject_id=?");
                                $mstmt->bind_param("ii", $sid, $subid);
                                $mstmt->execute();
                                $mres = $mstmt->get_result();
                                if ($mres->num_rows) { $mk = $mres->fetch_assoc(); }
                        ?>
                        <tr style="border: 2px solid black; border-collapse: collapse;" data-sid="<?= $sid ?>" data-subid="<?= $subid ?>" data-year="<?= htmlspecialchars($nyear) ?>" data-max-total="<?= $max_total ?>">
                            <td style="border: 2px solid black; border-collapse: collapse;"><?= $sl++ ?></td>

    <!-- Editable NAME field -->
                        <td style="border: 2px solid black; border-collapse: collapse;" class="name editable-container">
                            <div class="editable" data-field="student_name" data-original-value="<?= htmlspecialchars($stu['student_name']) ?>">
                                <?= strtoupper(htmlspecialchars($stu['student_name'])) ?>
                            </div>
                        </td>

<!-- Editable GUARDIAN field -->
                        <td style="border: 2px solid black; border-collapse: collapse;" class="guardian editable-container">
                            <div class="editable" data-field="guardian_name" data-original-value="<?= htmlspecialchars($stu['guardian_name']) ?>">
                                <?= strtoupper(htmlspecialchars($stu['guardian_name'])) ?>
                            </div>
                        </td>

                            <td style="border: 2px solid black; border-collapse: collapse;" ><?= htmlspecialchars($stu['roll']) ?></td>
                            
                           <!--  <td><span class="chip"></span></td> Editable YEAR field -->

                        <td style="border: 2px solid black; border-collapse: collapse;" class="editable-container">
                            <div class="editable" data-field="semester" data-original-value="<?= htmlspecialchars($stu['semester']) ?>">
                                <span class="chip">  <?= htmlspecialchars($nyear) ?>
        <?php if (!in_array($nyear, ["ADYA", "MADHYA", "PURNA", "6 MONTH"])): ?>
            YEAR
        <?php endif; ?></span>
                            </div> 
                        </td>
                        
                        <!-- Editable SUBJECT field -->
                        <td style="border: 2px solid black; border-collapse: collapse;" class="editable-container">
                            <div class="editable" data-field="subject" data-subject-id="<?= $subid ?>" data-original-value="<?= htmlspecialchars($sub['subject_name']) ?>">
                                <?= strtoupper(htmlspecialchars($sub['subject_name'])) ?>
                            </div>
                        </td>
                        
                        <!-- Editable SERIAL NO field (using phone field) -->
                        <td style="border: 2px solid black; border-collapse: collapse;" class="editable-container">
                            <div class="editable" data-field="phone" data-original-value="<?= htmlspecialchars($stu['phone']) ?>">
                                <?= htmlspecialchars($stu['phone']) ?>
                            </div>
                            </td>

                            <!-- THEORY 1ST -->

                            
                            <td style="border: 2px solid black; border-collapse: collapse;">
                               <input
							   style="width: 60px;"
   type="number"
   class="in mark-input"
   name="theory1"
   value="<?= htmlspecialchars($mk['theory1'] ?? '') ?>"
   min="0"
   max="<?= $yrules['theory1'] ?: '' ?>"
   placeholder="<?= $yrules['theory1'] ? '0-'.$yrules['theory1'] : '-' ?>"
   disabled>

                            </td>

                            <!-- THEORY 2ND -->
                            <td style="border: 2px solid black; border-collapse: collapse;">
                                <input
								style="width: 60px;"
                                   type="number"
                                   class="in mark-input"
                                   name="theory2"
                                   value="<?= htmlspecialchars($mk['theory2'] ?? '') ?>"
                                   min="0"
                                     max="<?= $yrules['theory2'] ?: '' ?>"
   placeholder="<?= $yrules['theory2'] ? '0-'.$yrules['theory2'] : '-' ?>"
   disabled>
                            </td>

                            <!-- PRACTICAL 1ST -->
                            <td style="border: 2px solid black; border-collapse: collapse;">
                                <input
								style="width: 60px;"
                                   type="number"
                                   class="in mark-input"
                                   name="practical1"
                                   value="<?= htmlspecialchars($mk['practical1'] ?? '') ?>"
                                   min="0"
                                                                        max="<?= $yrules['practical1'] ?: '' ?>"
   placeholder="<?= $yrules['practical1'] ? '0-'.$yrules['practical1'] : '-' ?>"
   disabled>                            </td>

                            <!-- PRACTICAL 2ND -->
                            <td style="border: 2px solid black; border-collapse: collapse;">
                                <input
								style="width: 60px;"
                                   type="number"
                                   class="in mark-input"
                                   name="practical2"
                                   value="<?= htmlspecialchars($mk['practical2'] ?? '') ?>"
                                   min="0"
                                                                        max="<?= $yrules['practical2'] ?: '' ?>"
   placeholder="<?= $yrules['practical2'] ? '0-'.$yrules['practical2'] : '-' ?>"
   disabled>                            </td>

                            <!-- MP -->
                            <td style="border: 2px solid black; border-collapse: collapse; ">
                                <input
								style="width: 50px;"
                                   type="number"
                                   class="in mark-input"
                                   name="mp"
                                   value="<?= htmlspecialchars($mk['mp'] ?? '') ?>"
                                   min="0"
                                                                                                      max="<?= $yrules['mp'] ?: '' ?>"
   placeholder="<?= $yrules['mp'] ? '0-'.$yrules['mp'] : '-' ?>"
   disabled>                            </td>

                            <td style="border: 2px solid black; border-collapse: collapse;" class="total-cell" id="total-<?= $sid ?>-<?= $subid ?>"><?= (!empty($mk['total']) && (int)$mk['total'] != 0) ? (int)$mk['total'] : '' ?>
</td>
                            <td style="border: 2px solid black; border-collapse: collapse;" id="division-<?= $sid ?>-<?= $subid ?>">
                                <?php
                                    $div = $mk['division'] ?? '';
                                    if ($div === 'FIRST')  echo '<span class="badge first">FIRST</span>';
                                    elseif ($div === 'SECOND') echo '<span class="badge second">SECOND</span>';
                                    elseif ($div === 'THIRD')  echo '<span class="badge third">THIRD</span>';
                                    else echo '';
                                ?>
                            </td>

                            <td style="border: 2px solid black; border-collapse: collapse;" id="dist-<?= $sid ?>-<?= $subid ?>">
                                <?= ($mk['distinction'] === 'DISTINCTION') ? '<span class="badge dist">DISTINCTION</span>' : ' ' ?>
                            </td>

<td style="border: 2px solid black; border-collapse: collapse;">
    <button type="button" class="edit-row-btn">Edit</button>
    <button type="button" class="save-row-btn" style="display:none;">Save</button>
</td>                            

    <td style="border: 2px solid black; border-collapse: collapse;"><a href="admit.php?sid=<?= $sid ?>&subid=<?= $subid ?>" target="_blank">
	<i class="fas fa-id-card" title="Admit Card" style="font-size: 24px; color: #007bff;"></i>
	</a></td>
    <td style="border: 2px solid black; border-collapse: collapse;"><a href="design1.php?sid=<?= $sid ?>&subid=<?= $subid ?>" target="_blank">
	<!-- Marksheet Icon -->
<i class="fas fa-file-alt" title="Marksheet" style="font-size: 24px; color: #28a745;"></i></a></td>
    <td style="border: 2px solid black; border-collapse: collapse;"><a href="design2.php?sid=<?= $sid ?>&subid=<?= $subid ?>" target="_blank">
	<i class="fas fa-note-sticky" title="Notes" style="font-size: 24px; color: #ffc107;"></i>
	</a></td>
                        </tr>
                        <?php
                            endforeach; // subjects
                        endforeach; // students
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="save-flag" id="saveFlag" style="margin-top:6px;"></div>
        <?php endif; ?>
    </div>

</body>
</html>
