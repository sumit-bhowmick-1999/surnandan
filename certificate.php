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

if (isset($_POST['search'])) {
    $exam_year   = $_POST['exam_year']   ?? '';
    $center_code = $_POST['center_code'] ?? '';

    if ($exam_year !== '' && $center_code !== '') {
        // fetch students + center info together
        $q = $conn->prepare("
            SELECT c.id as center_id, c.center_details, c.principal_name, c.center_name,
                   s.id as student_id, s.student_name, s.guardian_name, s.phone,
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
                        'roll'          => $row['roll'],
                        'phone'          => $row['phone']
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
    <title>Certificate Management</title>
    <style>
        :root{
            --bg:#f5f8ff;
            --card:#ffffff;
            --text:#1f2d3d;
            --muted:#6b7c93;
            --brand:#1abc9c;
            --head:#2c3e50;
            --head2:#34495e;
            --border:#e6ecf5;
        }
        *{box-sizing:border-box}
        body { margin:0; font-family: Arial, Helvetica, sans-serif; background:var(--bg); color:var(--text);}
        .navbar { background:var(--head); padding:10px; display:flex; gap:8px; align-items:center; }
        .navbar a{ color:#fff; background:var(--head2); text-decoration:none; padding:8px 14px; border-radius:8px; }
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
        .tbl-wrap{ overflow:auto; margin-top:16px; border:1px solid var(--border); border-radius:12px; background:#fff;}
        table{ width:100%; border-collapse:collapse; min-width:1200px; }
        th, td{ border:1px solid var(--border); padding:8px 10px; text-align:center; }
        thead tr:first-child th{
            background:var(--head); color:#fff; font-weight:bold; font-size:13px;
        }
        thead tr:nth-child(2) th{
            background:var(--head2); color:#fff; font-size:12px;
        }
        tbody td:first-child{ font-weight:bold; }
        .name, .guardian{ text-align:left }
        .chip{ display:inline-block; background:#eef7f5; color:#0b7d6b; padding:2px 8px; border-radius:999px; font-size:12px }
        .in{ width:84px; padding:6px 8px; border:1px solid var(--border); border-radius:8px; text-align:center; }
        .in[disabled]{ background:#f9fafc; color:#9aa5b1; cursor:not-allowed; }
        .total-cell{ font-weight:bold }
        .badge{ padding:2px 8px; border-radius:999px; color:#fff; font-size:12px; }
        .first { background:#2ecc71; }
        .second{ background:#f1c40f; color:#2c3e50; }
        .third { background:#e67e22; }
        .failed {
    background: #e74c3c; /* red */
    color: #fff;
}
        .dist  { background:#8e44ad; }
        .save-flag{ font-size:12px; color:#666; }
        .toolbar { display:flex; justify-content:space-between; align-items:center; margin-top:8px; }
        .right small{ color:#65748b }
        .sticky-header thead th{ position:sticky; top:0; z-index:5 }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="center_details.php">Center Management</a>
        <a href="students.php">Student Management</a>
        <a href="view_students.php" >Marks Management</a>
        <a href="marksheet.php" >Result Management</a>
        <a href="signature.php" class="tab-btn "> Signature Management</a>
        <a href="marksheet.php" style="background:#16a085;" >Certificate Management</a>
    </div>

    <div class="wrap">
        <div class="panel">
            <h2>Certificate Management</h2>
            <form method="post">
                <div class="row">
                    <div>
                        <label>Session</label><br>
                        <input type="text" name="exam_year" value="<?php echo htmlspecialchars($exam_year); ?>" required>
                    </div>
                    <div>
                        <label>Center Code</label><br>
                        <input type="text" name="center_code" value="<?php echo htmlspecialchars($center_code); ?>" required>
                    </div>
                    <div>
                        <button type="submit" name="search">Search</button>
                    </div>
                </div>
            </form>
            <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="toolbar">
                <div class="left"><a href="certificate.php"><button type="button">Refresh</button></a></div>
                <div class="right"><small><?php echo !empty($students) ? count($students).' student(s) found' : ''; ?></small></div>
            </div>
        </div>

        <?php if (!empty($students)): ?>

            <div class="tbl-wrap sticky-header">
<table>
                    <thead>
                        <tr>
                            <th rowspan="2">SL. N.</th>
                            <th rowspan="2">NAME</th>
                            <th rowspan="2">ROLL</th>
                            <th rowspan="2">SERIAL NO</th>
                            <th rowspan="2">YEAR</th>
                            <th rowspan="2">SUBJECT</th>
                            <th colspan="2">THEORETICAL</th>
                            <th colspan="2">PRACTICAL</th>
                            <th rowspan="2">MP</th>
                            <th rowspan="2">TOTAL MARKS</th>
                            <th rowspan="2">DIVISION</th>
                            <th rowspan="2">DISTINCTION</th>
                            <th rowspan="2">one link</th>
                            <th rowspan="2">two link</th>
                        </tr>
                        <tr>
                            <th>1ST</th>
                            <th>2ND</th>
                            <th>1ST</th>
                            <th>2ND</th>
                        </tr>
                    </thead>
                    <tbody>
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
                            <td><?= $sl++ ?></td>
                            <td class="name"><?= strtoupper(htmlspecialchars($stu['student_name'])) ?></td>
                           
                            <td><?= htmlspecialchars($stu['roll']) ?></td>
                             <td><?= htmlspecialchars($stu['phone']) ?></td>
                            <td><span class="chip"><?= htmlspecialchars($nyear) ?></span></td>
                            <td><?= htmlspecialchars($sub['subject_name']) ?></td>

                            <!-- THEORY 1ST -->
                            <td>
                                <?= htmlspecialchars($mk['theory1'] ?? '') ?>
                            </td>

                            <!-- THEORY 2ND -->
                            <td>
                               <?= htmlspecialchars($mk['theory2'] ?? '') ?>
                            </td>

                            <!-- PRACTICAL 1ST -->
                            <td>
<?= htmlspecialchars($mk['practical1'] ?? '') ?>
                            </td>

                            <!-- PRACTICAL 2ND -->
                            <td>
<?= htmlspecialchars($mk['practical2'] ?? '') ?>
                            </td>

                            <!-- MP -->
                            <td>
<?= htmlspecialchars($mk['mp'] ?? '') ?>
                            </td>

                            <td class="total-cell" id="total-<?= $sid ?>-<?= $subid ?>"><?= (int)($mk['total'] ?? 0) ?></td>
                            <td id="division-<?= $sid ?>-<?= $subid ?>">
                                <?php
                                    $div = $mk['division'] ?? '';
                                    if ($div === 'FIRST')  echo '<span class="badge first">FIRST</span>';
                                    elseif ($div === 'SECOND') echo '<span class="badge second">SECOND</span>';
                                    elseif ($div === 'THIRD')  echo '<span class="badge third">THIRD</span>';
                                    else echo '<span class="badge failed">FAILED</span>';
                                ?>
                            </td>
                            <td id="dist-<?= $sid ?>-<?= $subid ?>">
                                <?= ($mk['distinction'] === 'DISTINCTION') ? '<span class="badge dist">DISTINCTION</span>' : '-' ?>
                            </td>

                            <!-- NEW LINKS -->
    <td><a href="design1.php?sid=<?= $sid ?>&subid=<?= $subid ?>" target="_blank">Link 1</a></td>
    <td><a href="design2.php?sid=<?= $sid ?>&subid=<?= $subid ?>" target="_blank">Link 2</a></td>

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
