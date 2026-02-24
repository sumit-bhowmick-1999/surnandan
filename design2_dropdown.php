<?php
include 'db.php';

$sid = intval($_GET['sid'] ?? 0);

$q = $conn->prepare("
    SELECT 
        s.student_name,
        s.guardian_name,
        s.roll,
        s.semester,
        s.phone,

        (
            SELECT subject_name
            FROM student_subjects
            WHERE student_id = s.id
            LIMIT 1
        ) AS subject_name,

        m.total,
        m.division,
        m.distinction,

        c.center_name,
        c.center_details,
        c.exam_year

    FROM students s
    LEFT JOIN marks m ON m.student_id = s.id
    LEFT JOIN centers c ON s.center_id = c.id
    WHERE s.id = ?
");

$q->bind_param("i", $sid);
$q->execute();
$data = $q->get_result()->fetch_assoc();

if (!$data) {
    die("Invalid student record");
}

/* SERIAL NO */
$serialNo = $data['phone'] ?: $sid;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Generate Certificate</title>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
    }

    .card {
        width: 100%;
        
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(18px);
        border-radius: 18px;
        
        padding: 10px 35px;
        color: #fff;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .card h2 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
        letter-spacing: 1px;
        color: #ffd369;
    }

    .info {
        margin-bottom: 25px;
    }

    .info p {
        font-size: 25px;
        margin-bottom: 12px;
        display: flex;

        border-bottom: 1px dashed rgba(255,255,255,0.25);
        padding-bottom: 6px;
    }

    .info strong {
        font-weight: 500;
        color: #f5f5f5;
    }

    .info span {
        color: #ffd369;
        font-weight: 500;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-size: 24px;
        color: #f1f1f1;
    }

    select {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: none;
        outline: none;
        background: rgba(255,255,255,0.2);
        color: #fff;
        font-size: 24px;
        appearance: none;
        cursor: pointer;
    }

    select option {
        color: #000;
    }

    .btn {
        width: 100%;
        margin-top: 25px;
        padding: 14px;
        font-size: 25px;
        font-weight: 600;
        border-radius: 30px;
        border: none;
        cursor: pointer;
        color: #000;
        background: linear-gradient(90deg, #fceabb, #f8b500);
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(248,181,0,0.4);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(248,181,0,0.6);
    }

    .footer-note {
        margin-top: 18px;
        font-size: 12px;
        text-align: center;
        color: rgba(255,255,255,0.7);
    }

    @media (max-width: 480px) {
        .card {
            padding: 25px;
        }
    }
</style>
</head>

<body>

<div class="card">
    <h2>Student Information</h2>

    <div class="info">
        <p><strong>Name:</strong>  &nbsp;&nbsp;&nbsp;&nbsp; <span><?= htmlspecialchars(strtoupper($data['student_name'])) ?></span></p>
        <p><strong>Subject:</strong> &nbsp;&nbsp;&nbsp;&nbsp; <span style="color:red;" ><?= htmlspecialchars(strtoupper($data['subject_name'])) ?></span></p>
        <p><strong>Year:</strong> &nbsp;&nbsp;&nbsp;&nbsp; <span><?= htmlspecialchars(strtoupper($data['semester'])) ?></span></p>
    </div>

    <form method="get" action="design2_5th.php">
        <input type="hidden" name="sid" value="<?= $sid ?>">

        <label for="bharati">Select Degree</label>
        <select name="bharati" id="bharati" required>
            <option value="">-- Select --</option>
            <option value="Chitra Bharati">Chitra Bharati</option>
            <option value="Nritya Bharati">Nritya Bharati</option>
            <option value="Sangeet Bharati">Sangeet Bharati</option>
            <option value="Natya Bharati">Natya Bharati</option>
            <option value="Abritti Bharati">Abritti Bharati</option>
            <option value="Talvadya Bharati">Talvadya Bharati</option>
            <option value="Vadya Bharati">Vadya Bharati</option>
            <option value="Yoga Bharati">Yoga Bharati</option>
        </select>

        <button type="submit" class="btn">Generate Certificate</button>
    </form>

    
</div>

</body>
</html>



