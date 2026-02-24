<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login_form.php");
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

// Handle AJAX requests for field updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $response = ['success' => false, 'message' => ''];
    
    if ($_POST['action'] === 'update_field') {
        $student_id = intval($_POST['student_id']);
        $subject_id = intval($_POST['subject_id']);
        $field = $_POST['field'];
        $value = $_POST['value'];
        
        // Validate field name
        $allowed_fields = ['theory1', 'theory2', 'practical1', 'practical2', 'mp'];
        if (!in_array($field, $allowed_fields)) {
            $response['message'] = 'Invalid field';
            echo json_encode($response);
            exit;
        }
        
        // Check if marks record exists
        $check_stmt = $conn->prepare("SELECT id FROM marks WHERE student_id = ? AND subject_id = ?");
        $check_stmt->bind_param("ii", $student_id, $subject_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            // Update existing record
            $update_stmt = $conn->prepare("UPDATE marks SET $field = ? WHERE student_id = ? AND subject_id = ?");
            $update_stmt->bind_param("sii", $value, $student_id, $subject_id);
        } else {
            // Insert new record
            $update_stmt = $conn->prepare("INSERT INTO marks (student_id, subject_id, $field) VALUES (?, ?, ?)");
            $update_stmt->bind_param("iis", $student_id, $subject_id, $value);
        }
        
        if ($update_stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Field updated successfully';
            
            // Check if any field has 'A' and update division to failed
            $check_a_stmt = $conn->prepare("SELECT theory1, theory2, practical1, practical2, mp FROM marks WHERE student_id = ? AND subject_id = ?");
            $check_a_stmt->bind_param("ii", $student_id, $subject_id);
            $check_a_stmt->execute();
            $marks = $check_a_stmt->get_result()->fetch_assoc();
            
            $has_a = false;
            foreach ($marks as $mark) {
                if (strtoupper($mark) === 'A') {
                    $has_a = true;
                    break;
                }
            }
            
            if ($has_a) {
                $update_division_stmt = $conn->prepare("UPDATE marks SET division = 'FAILED' WHERE student_id = ? AND subject_id = ?");
                $update_division_stmt->bind_param("ii", $student_id, $subject_id);
                $update_division_stmt->execute();
                $response['division'] = 'FAILED';
            }
            
            // Calculate and update total
            $total = 0;
            foreach ($marks as $mark) {
                if (is_numeric($mark)) {
                    $total += intval($mark);
                }
            }
            
            $update_total_stmt = $conn->prepare("UPDATE marks SET total = ? WHERE student_id = ? AND subject_id = ?");
            $update_total_stmt->bind_param("iii", $total, $student_id, $subject_id);
            $update_total_stmt->execute();
            $response['total'] = $total;
            
        } else {
            $response['message'] = 'Database error: ' . $conn->error;
        }
    }
    
    echo json_encode($response);
    exit;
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
                         'phone' => $row['phone'],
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
    <title>Result Management</title>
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
        .navbar a{ color:#fff; background:var(--head2); text-decoration:none; padding:8px 14px; border-radius:8px; font-size:14px; }
        .navbar a:hover{ background:var(--brand); }
        .wrap { padding:16px; }
        .panel { background:var(--card); border:1px solid var(--border); border-radius:12px; padding:16px; box-shadow:0 6px 14px rgba(0,0,0,.04);}
        h2 { margin:0 0 8px }
        form label{ font-size:12px; color:var(--muted) }
        .row{ display:flex; gap:12px; align-items:end; flex-wrap:wrap }
        input[type=text]{ padding:10px 12px; border:1px solid var(--border); border-radius:8px; outline:none; min-width:160px; }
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
        .in[disabled]{ background:#f9fafc; color:red; cursor:not-allowed; }
        .total-cell{ font-weight:bold }
        .badge{ padding:2px 8px; border-radius:999px; color:#fff; font-size:12px; }
        .first { background:#2ecc71; }
        .second{ background:#f1c40f; color:#2c3e50; }
        .third { background:#e67e22; }
        .failed {
  
    color: #e74c3c;
}
        .dist  { background:#8e44ad; }
        .save-flag{ font-size:12px; color:#666; }
        .toolbar { display:flex; justify-content:space-between; align-items:center; margin-top:8px; }
        .right small{ color:#65748b }
        .sticky-header thead th{ position:sticky; top:0; z-index:5 }



        /* Additional styles for editable fields */
        .editable {
            cursor: pointer;
            position: relative;
        }
        .editable:hover {
            background-color: #f0f7ff;
            outline: 2px solid #1abc9c;
            border-radius: 4px;
        }
        .editable-input {
            width: 100%;
            padding: 4px;
            border: 1px solid #1abc9c;
            border-radius: 4px;
            font-size: inherit;
            font-family: inherit;
        }
        .editable-select {
            width: 100%;
            padding: 4px;
            border: 1px solid #1abc9c;
            border-radius: 4px;
            font-size: inherit;
            font-family: inherit;
        }
        .save-info-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 4px 8px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin-top: 4px;
        }
        .save-info-btn:hover {
            background: #2980b9;
        }
        .editable-container {
            position: relative;
        }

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
        <a href="absent.php" class="tab-btn " style="background:#16a085;"> MARK ABSENT</a>
       
        <a href="serial.php" class="tab-btn " >SERIAL MANAGEMENT</a>
        <a href="chng_psw.php" class="tab-btn " >CHANGE PASSWORD</a>
        <a href="logout.php" class="tab-btn " >LOGOUT</a>
    </div>

    <div class="wrap">
        <div class="panel"  style="background-color:#66FFFF" >
            <h2>Mark Abesnt For</h2>
            <form method="post">
                <div class="row">
                    
                <div>
                        <label>Center Code</label><br>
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
                <div class="left"><a href="absent.php"><button type="button">Refresh</button></a></div>
                <div class="right"><small><?php echo !empty($students) ? count($students).' student(s) found' : ''; ?></small></div>
            </div>
        </div>

        <?php if (!empty($students)): ?>
               

    <div  class="tbl-wrap sticky-header">
    
<table  >
 <thead>
  <tr>
    <th rowspan="3">SL. NO.</th>
    <th rowspan="3">NAME</th>
    <th rowspan="3">GUARDIAN NAME</th>
    <th rowspan="3">ROLL</th>
    <th rowspan="3">SERIAL NO.</th>
    <th rowspan="3">YEAR</th>
    <th rowspan="3">SUBJECT</th>
    <th colspan="2">THEORETICAL</th>
    <th colspan="2">PRACTICAL</th>
    <th rowspan="3">MP</th>
    <th rowspan="3">TOTAL MARKS</th>
    <th rowspan="3">DIVISION</th>
    <th rowspan="3">DISTINCTION</th>
  </tr>

  <tr>
    <th style="background:var(--head); color:#fff; font-weight:bold; font-size:13px;">1ST</th>
    <th style="background:var(--head); color:#fff; font-weight:bold; font-size:13px;">2ND</th>
    <th style="background:var(--head); color:#fff; font-weight:bold; font-size:13px;">1ST</th>
    <th style="background:var(--head); color:#fff; font-weight:bold; font-size:13px;">2ND</th>
  </tr>
</thead>


                   <tbody style="border: 1px solid black;" >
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
                                
                                // Check if any field has 'A'
                                $has_a = false;
                                if (strtoupper($mk['theory1'] ?? '') === 'A' || 
                                    strtoupper($mk['theory2'] ?? '') === 'A' || 
                                    strtoupper($mk['practical1'] ?? '') === 'A' || 
                                    strtoupper($mk['practical2'] ?? '') === 'A' || 
                                    strtoupper($mk['mp'] ?? '') === 'A') {
                                    $has_a = true;
                                }
                        ?>
                        <tr data-sid="<?= $sid ?>" data-subid="<?= $subid ?>" data-year="<?= htmlspecialchars($nyear) ?>" data-max-total="<?= $max_total ?>">
                            <td><?= $sl++ ?></td>
                            <td style="text-align:left;" class="name"><?= strtoupper(htmlspecialchars($stu['student_name'])) ?></td>
                             <td class="guardian" style="text-align:left;">
                           
                                <?= strtoupper(htmlspecialchars($stu['guardian_name'])) ?>
            
                        </td>
                            <td><?= htmlspecialchars($stu['roll']) ?></td>


     <td class="phone">
                           
                                <?= strtoupper(htmlspecialchars($stu['phone'])) ?>
                            
            
                        </td>
<td  ><span class="chip">  <?= htmlspecialchars($nyear) ?>
        <?php if (!in_array($nyear, ["ADYA", "MADHYA", "PURNA", "6 MONTH"])): ?>
            YEAR
        <?php endif; ?></span></td>


                            <td><?= strtoupper(htmlspecialchars($sub['subject_name'])) ?></td>

                            <!-- THEORY 1ST -->
                            <td>
                                <span class="editable" data-field="theory1"><?= htmlspecialchars($mk['theory1'] ?? '') ?></span>
                            </td>

                            <!-- THEORY 2ND -->
                            <td>
                                <span class="editable" data-field="theory2"><?= htmlspecialchars($mk['theory2'] ?? '') ?></span>
                            </td>

                            <!-- PRACTICAL 1ST -->
                            <td>
                                <span class="editable" data-field="practical1"><?= htmlspecialchars($mk['practical1'] ?? '') ?></span>
                            </td>

                            <!-- PRACTICAL 2ND -->
                            <td>
                                <span class="editable" data-field="practical2"><?= htmlspecialchars($mk['practical2'] ?? '') ?></span>
                            </td>

                            <!-- MP -->
                            <td>
                                <span class="editable" data-field="mp"><?= htmlspecialchars($mk['mp'] ?? '') ?></span>
                            </td>

                            <td style="font-weight:100;" class="total-cell" id="total-<?= $sid ?>-<?= $subid ?>"><?= (!empty($mk['total']) && (int)$mk['total'] != 0) ? (int)$mk['total'] : '' ?></td>
                            <td id="division-<?= $sid ?>-<?= $subid ?>" class="<?= $has_a ? 'failed' : '' ?>">
                                <?php
                                    $div = $mk['division'] ?? '';
                                    if ($has_a) {
                                        echo '<span class="failed">FAILED</span>';
                                    } else if ($div === 'FIRST') {
                                        echo '<span class="">FIRST</span>';
                                    } elseif ($div === 'SECOND') {
                                        echo '<span class="">SECOND</span>';
                                    } elseif ($div === 'THIRD') {
                                        echo '<span class="">THIRD</span>';
                                    } else {
                                        echo ' ';
                                    }
                                ?>
                            </td>
                            <td  id="dist-<?= $sid ?>-<?= $subid ?>">
                                <?= ($mk['distinction'] === 'DISTINCTION') ? '<span class="" style=" color:black;">DISTINCTION</span>' : ' ' ?>
                            </td>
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
    
    <div id="saveIndicator" class="save-indicator"></div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Make fields editable
        const editableFields = document.querySelectorAll('.editable');
        editableFields.forEach(field => {
            field.addEventListener('click', function() {
                const currentValue = this.textContent.trim();
                const fieldName = this.getAttribute('data-field');
                const row = this.closest('tr');
                const studentId = row.getAttribute('data-sid');
                const subjectId = row.getAttribute('data-subid');
                
                const input = document.createElement('input');
                input.type = 'text';
                input.value = currentValue;
                input.className = 'editable-input';
                
                // Replace span with input
                this.parentNode.replaceChild(input, this);
                input.focus();
                
                // Handle input blur (save)
                input.addEventListener('blur', function() {
                    saveFieldValue(this.value, fieldName, studentId, subjectId, this);
                });
                
                // Handle Enter key
                input.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        this.blur();
                    }
                });
            });
        });
        
        // Function to save field value via AJAX
        function saveFieldValue(value, field, studentId, subjectId, inputElement) {
            // Validate the value - only allow numbers or 'A'
            const validatedValue = validateFieldValue(value, field);
            
            // If validation fails, revert to original value
            if (validatedValue === null) {
                revertField(inputElement, value);
                showSaveIndicator('Invalid value. Only numbers or "A" are allowed.', false);
                return;
            }
            
            // Show saving state
            inputElement.classList.add('saving');
            
            // Prepare data for AJAX request
            const formData = new FormData();
            formData.append('action', 'update_field');
            formData.append('student_id', studentId);
            formData.append('subject_id', subjectId);
            formData.append('field', field);
            formData.append('value', validatedValue);
            
            // Send AJAX request
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the field with the new value
                    const span = document.createElement('span');
                    span.className = 'editable';
                    span.setAttribute('data-field', field);
                    span.textContent = validatedValue;
                    span.addEventListener('click', editableFieldClickHandler);
                    
                    inputElement.parentNode.replaceChild(span, inputElement);
                    span.classList.add('saved');
                    
                    // Remove saved class after animation
                    setTimeout(() => {
                        span.classList.remove('saved');
                    }, 1000);
                    
                    // Update total if needed
                    if (data.total !== undefined) {
                        document.getElementById(`total-${studentId}-${subjectId}`).textContent = data.total;
                    }
                    
                    // Update division if needed
                    if (data.division !== undefined) {
                        const divisionCell = document.getElementById(`division-${studentId}-${subjectId}`);
                        divisionCell.innerHTML = `<span class="failed">${data.division}</span>`;
                        divisionCell.classList.add('failed');
                    }
                    
                    showSaveIndicator('Changes saved successfully!', true);
                } else {
                    revertField(inputElement, value);
                    showSaveIndicator('Error: ' + data.message, false);
                }
            })
            .catch(error => {
                revertField(inputElement, value);
                showSaveIndicator('Error saving data: ' + error, false);
            });
        }
        
        // Field validation function
        function validateFieldValue(value, field) {
            value = value.trim().toUpperCase();
            
            // Allow empty value
            if (value === '') {
                return '';
            }
            
            // Allow 'A' for absent
            if (value === 'A') {
                return 'A';
            }
            
            // Check if it's a valid number
            if (!isNaN(value) && value !== '') {
                const numValue = parseInt(value);
                
                // Validate based on field type and year rules (you might need to enhance this)
                if (numValue >= 0) {
                    return numValue.toString();
                }
            }
            
            return null; // Invalid value
        }
        
        // Revert field to original value
        function revertField(inputElement, originalValue) {
            const span = document.createElement('span');
            span.className = 'editable';
            span.setAttribute('data-field', inputElement.parentNode.querySelector('.editable')?.getAttribute('data-field') || '');
            span.textContent = originalValue;
            span.addEventListener('click', editableFieldClickHandler);
            
            inputElement.parentNode.replaceChild(span, inputElement);
        }
        
        // Show save indicator
        function showSaveIndicator(message, isSuccess) {
            const indicator = document.getElementById('saveIndicator');
            indicator.textContent = message;
            indicator.className = 'save-indicator ' + (isSuccess ? 'save-success' : 'save-error');
            indicator.style.display = 'block';
            
            // Hide after 3 seconds
            setTimeout(() => {
                indicator.style.display = 'none';
            }, 3000);
        }
        
        // Editable field click handler (for reattaching after DOM changes)
        function editableFieldClickHandler() {
            const currentValue = this.textContent.trim();
            const fieldName = this.getAttribute('data-field');
            const row = this.closest('tr');
            const studentId = row.getAttribute('data-sid');
            const subjectId = row.getAttribute('data-subid');
            
            const input = document.createElement('input');
            input.type = 'text';
            input.value = currentValue;
            input.className = 'editable-input';
            
            // Replace span with input
            this.parentNode.replaceChild(input, this);
            input.focus();
            
            // Handle input blur (save)
            input.addEventListener('blur', function() {
                saveFieldValue(this.value, fieldName, studentId, subjectId, this);
            });
            
            // Handle Enter key
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.blur();
                }
            });
        }
    });
    </script>
</body>
</html>