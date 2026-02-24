<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>


<?php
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

/**
 * Returns rules for a normalized year:
 * - allowed fields & maxima (out of)
 * - max_total
 */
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



// ---------- Page State ----------
$students = [];
$error = "";
$exam_year = "";
$center_code = "";

if (isset($_GET['search'])) {
    $exam_year   = $_GET['exam_year']   ?? '';
    $center_code = $_GET['center_code'] ?? '';

    if ($exam_year !== '' && $center_code !== '') {
        // fetch students + center info together
        $q = $conn->prepare("
            SELECT c.id as center_id, c.center_details, c.principal_name, c.center_name,
                   s.id as student_id, s.student_name, s.guardian_name, 
                   s.semester, s.roll
            FROM centers c
            LEFT JOIN students s ON c.id = s.center_id
            WHERE c.exam_year = ? AND c.center_code = ?
            ORDER BY s.roll ASC
        ");
        $q->bind_param("ss", $exam_year, $center_code);
        $q->execute();
        $res = $q->get_result();

        if ($res->num_rows) {
            $students = [];
            $center_details = '';
            $principal_name = '';

            while ($row = $res->fetch_assoc()) {
                // save center info only once
                if ($center_details === '') {
                    $center_name = $row['center_name'];
                    $center_details = $row['center_details'];
                    $principal_name = $row['principal_name'];
                }

                if ($row['student_id']) {
                    $students[] = [
                        'id'            => $row['student_id'],
                        'student_name'  => $row['student_name'],
                        'guardian_name' => $row['guardian_name'],
                        'semester'      => $row['semester'],
                        'roll'          => $row['roll']
                    ];
                }
            }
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
    <title>SIGNATURE SHEET OF <?php echo htmlspecialchars($center_code);?> </title>
    <style>
        :root{
            
            --card:#ffffff;
            --text:#1f2d3d;
            --muted:#6b7c93;
            --brand:#1abc9c;
            --head:#2c3e50;
            --head2:#34495e;
            --border:black;
        }
        *{box-sizing:border-box}
        body { margin:0; font-family: Arial, Helvetica, sans-serif; background:var(--bg); color:var(--text);}
        .navbar { background:var(--head); padding:10px; display:flex; gap:8px; align-items:center; }
        .navbar a{ color:#fff; background:var(--head2); text-decoration:none; padding:8px 14px; border-radius:8px; font-size:14px; }
        .navbar a:hover{ background:var(--brand); }
        .wrap { padding:16px; }
        .panel { background:var(--card); border:1px solid var(--border); border-radius:12px; padding:16px; box-shadow:0 6px 14px rgba(0,0,0,.04);}
        h2 { margin:0 0 8px }
        form label{ font-size:12px; color:var(--muted) }
        .row{ display:flex; gap:12px; align-items:end; flex-wrap:wrap }
        input[type=text]{ padding:10px 12px; border:1px solid var(--border); border-radius:8px; outline:none; min-width:180px; }
        button { background:var(--brand); color:#fff; border:0; padding:10px 16px; border-radius:10px; cursor:pointer; }
        button:hover{ opacity:.9; }
        .error{ color:#b00020; font-weight:bold; margin-top:8px}
            
/* Simple table */
table {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid black;
    font-size: 14px;
    color: black;
    background: white;
}

th, td {
    border: 1px solid black;
    padding: 6px 8px;
    text-align: center;
}

thead th {
    font-weight: bold;
    background: white; /* no color */
}
tbody td:first-child {
    font-weight: bold;
}
    </style>
</head>
<body>
    

    <div class="wrap">
        <div class="panel">
            <h2>Signature Sheet For</h2>
            <form method="get">
                <div class="row">

                    <div>
                        <label>Centre Code</label><br>
                        <input type="text" name="center_code" value="<?php echo htmlspecialchars($center_code); ?>" required>
                    </div>
                <div>
                        <label>Session</label><br>
                        <input type="text" name="exam_year" value="<?php echo htmlspecialchars($exam_year); ?>" required>
                    </div>

                    <div>
                        <button type="submit" name="search">Search</button>
                    </div>
                </div>
            </form>
            <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="toolbar">
                <div class="left"><a href="signature.php"><button type="button">Refresh</button></a></div>
                <div class="right"><small><?php echo !empty($students) ? count($students).' student(s) found' : ''; ?></small></div>
            </div>
        </div>

        <?php if (!empty($students)): ?>

            <!-- Print Button -->
    <div style="text-align:right; margin-bottom:10px;">
        <button onClick="printDiv('printArea')" style="padding:6px 12px; font-size:18px; cursor:pointer;">
            🖨️ Print
        </button>
    </div>

    <div id="printArea" class="tbl-wrap sticky-header">

            <div class="tbl-wrap sticky-header">
<div style="display: flex; justify-content: space-between; align-items: flex-start;  padding:10px; font-family: Arial, sans-serif; font-size:18px;">
    
   <!-- Left: Exam & Center Info -->
    <div font-size:16px; style="border:1px solid #000; padding:10px">
      			 <b style="font-size: 30px;" > SIGNATURE SHEET </b> <br>
      			 <br>
				  Centre Code: <b><?php echo htmlspecialchars($center_code); ?></b><br>
	    Session:  <b><?php echo htmlspecialchars($exam_year); ?></b><br>
       Principal:  <b><?php echo htmlspecialchars($principal_name); ?></b><br>
        Centre Name:  <b><?php echo htmlspecialchars($center_name); ?></b><br>
        
        Adrress: <b> <?php echo htmlspecialchars($center_details); ?></b>	<br>


        <br>
    </div>

    <!-- Middle: Institute/Person -->
    <div style="flex:1; padding:10px; text-align:center; "></div>

    <!-- Right: Contact Info -->
    <div style="flex:1; padding:10px; line-height:1.6; text-align:right;">
	 <b style="font-size: 22px;" > <span style="flex:1; padding:10px; text-align:center; "><img src="img/sig_top.jpg" height="150px" width="412" /></span></b></div>
</div>

<div style="flex:1; padding:10px; line-height:1.6; text-align:centre;">
	 <b style="font-size: 22px;" > <span style="flex:1; padding:10px; text-align:center; "><img src="img/Sign_sheet.jpg" height="300px" width="1000px" /></span></b></div>
</div>

                <table  >
                    <thead >
                        <tr>
                            <th width="25" rowspan="2" style="padding:0; margin:0; height:50px; width:12px; ">
  <span >
    SL. NO.  </span></th>
     <th width="251" rowspan="2" style="padding:0; margin:0; height:100%;">
  <span >
    NAME  </span></th>
<th width="55" rowspan="2" style="padding:0; margin:0; height:100%;">
  <span >
ROLL  </span></th>
<th width="54" rowspan="2" style="padding:0; margin:0; height:100%;">
  <span >
    YEAR  </span></th>
     <th width="129" rowspan="2" style="padding:0; margin:0; height:100%;">
  <span >
    SUBJECT  </span></th>
<th width="237" rowspan="2" style="padding:0; margin:0; height:100%; " >
  <span >
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; SIGNATURE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </span></th>
                        </tr>
                       
                    </thead>
                   
                    <tbody style="font-family:'Bookman Old Style', serif; "  >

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
                        <tr data-sid="<?= $sid ?>" data-subid="<?= $subid ?>" data-year="<?= htmlspecialchars($nyear) ?>" data-max-total="<?= $max_total ?>">
                            <td width="36" height="62"><?= $sl++ ?></td>
                            <td width="98" class="name" style="text-align:left;"><b><?= strtoupper(htmlspecialchars($stu['student_name'])) ?></b> <br> 
						  Guardian-<?= strtoupper(htmlspecialchars($stu['guardian_name'])) ?></td>
                           
                            <td width="75"><?= htmlspecialchars($stu['roll']) ?></td>
<td width="104">
    <span style="color:black;" class="chip">
        <?= htmlspecialchars($nyear) ?>
        <?php if (!in_array($nyear, ["ADYA", "MADHYA", "PURNA", "6 MONTH"])): ?>
            YEAR
        <?php endif; ?>
    </span></td>

                            <td width="97" ><?= strtoupper(htmlspecialchars($sub['subject_name'])) ?></td>

                            <td width="101" > &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  </td>
                        </tr>
                        <?php
                            endforeach; // subjects
                        endforeach; // students
                        ?>
                    </tbody>
                </table>
                  <!-- Signature Section -->
<div style="display: flex; justify-content: space-between; margin-top: 100px; font-size: 14px;">
    <div style="text-align: center; flex: 1;">
        <div style="border-top: 1px solid black; width: 300px; margin: 0 auto; padding-top: 5px;">
            Signature of the Principal
        </div>
    </div>
    <div style="text-align: center; flex: 1;">
        <div style="border-top: 1px solid black; width: 300px; margin: 0 auto; padding-top: 5px;">
            Signature of the Examiner
        </div></div>
    </div>
</div>
            </div>

        <?php endif; ?>
    </div> </div>

  <!-- Print Script -->
<script>
function printDiv(divId) {
    var printContents = document.getElementById(divId).innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}
</script>  
</body>
</html>
