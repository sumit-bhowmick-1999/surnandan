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

        -- SUBJECT (take first subject if multiple)
        (
            SELECT subject_name 
            FROM student_subjects 
            WHERE student_id = s.id 
            LIMIT 1
        ) AS subject_name,

        -- MARKS
        m.total,
        m.division,
        m.distinction,

        -- CENTER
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

/* NORMALIZE */
$division     = $data['division'] ? ucwords(strtolower($data['division'])) : '';
$distinction  = !empty($data['distinction']);
$subject_name = $data['subject_name'] ?: '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Certificate</title>

    <!-- ⚠️ DESIGN KEPT 100% SAME -->
    <style>
        body { font-family: "Times New Roman", serif; margin:40px; }
    </style>

    <style>
    body {
        margin:40px 0px 0px 0px;
        background:#fff;
    }

    @font-face {
        font-family: "Abbeyline";
        src: url("fonts/Abbeyline.ttf") format("truetype");
    }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

    <style>
    .certificate-text {
        font-family: "Abbeyline", serif;
        font-size:16px;
    }
    </style>
</head>

<body style="text-align:center;">

<table width="603" align="center">
<tr>
<td align="left" valign="top">

<table width="100%">
<tr>
<td width="73%" height="47" align="left">
Serial No.
<span style="font-family:'Lucida Handwriting', cursive;">
<?= htmlspecialchars($serialNo) ?>
</span></td>

<td width="27%" align="left">
Roll No.
<span style="font-family:'Lucida Handwriting', cursive;">
<?= htmlspecialchars($data['roll']) ?>
</span></td>
</tr>
</table>

<br><br>
<br>
<br><br><br><br><br><br><br><br><br><br>
<br>
<br><br><br>

<div style="text-align:center;" >
<div id="diploma-label" 
     style="display:inline-block; 
            border-radius: 8px; 
            text-align:center; 
            border:2px solid #000; 
            padding:3px 12px;   
            font-family:'Lucida Handwriting', cursive; 
            font-weight:900;
            font-size:16px;
            position: relative; 
            left: 0px; /* adjust this value to move left/right */
            ">
   <?= strtoupper($data['semester']) ?>
</div>

<!-- Example: move it 20px left -->
<script>
  const label = document.getElementById('diploma-label');
  // Use positive for right, negative for left
  label.style.left = "1.2px"; 
</script>
</div>


<br>

<table width="100%">
<tr>
<td class="certificate-text" align="left">
<span style="font-family:'Pristina'; font-size:26px;">This is to certify that</span>&nbsp;&nbsp;
<span style="border-bottom:1px solid #000; display:inline-block; width:67%;">
<b style="font-family:'Pristina'; font-size:26px;">
<?= ucwords(strtolower($data['student_name'])) ?>
</b>
</span>
</td>
</tr>

<tr>
<td class="certificate-text" align="left">
<span style="font-family:'Pristina'; font-size:26px;">Son/Daughter/Wife of</span>&nbsp;&nbsp;
<span style="border-bottom:1px solid #000; display:inline-block; width:61%;">
<b style="font-family:'Pristina'; font-size:26px;">
<?= ucwords(strtolower($data['guardian_name'])) ?>
</b>
</span>
</td>
</tr>

<tr>
<td class="certificate-text" align="left">
<span style="font-family:'Pristina'; font-size:26px;">appeared from</span>&nbsp;&nbsp;
<span style="border-bottom:1px solid #000; display:inline-block; width:74%;">
<b style="font-family:'Pristina'; font-size:26px;">
<?= ucwords(strtolower($data['center_name'])) ?>
</b>
</span>
</td>
</tr>

<tr>
<td class="certificate-text" align="left">
<span style="font-family:'Pristina'; font-size:26px;">Centre of</span>&nbsp;&nbsp;
<span style="border-bottom:1px solid #000; display:inline-block; width:82%;">
<b style="font-family:'Pristina'; font-size:26px;">
<?= ucwords(strtolower($data['center_details'])) ?>
</b>
</span>
</td>
</tr>

<tr>
<td class="certificate-text" align="left">
<span style="font-family:'Pristina'; font-size:26px;">has passed the</span>
<span style="border-bottom:1px solid #000; display:inline-block; width:15%;">
<b style="font-family:'Pristina'; font-size:26px;">
<?= ucwords(strtolower($data['semester'])) ?>
</b>
</span>

<span style="font-family:'Pristina'; font-size:26px;">&nbsp;examination held in the session</span>
<span style="border-bottom:1px solid #000; display:inline-block; width:18%;">
<b style="font-family:'Pristina'; font-size:26px;">
&nbsp;&nbsp;<?= strtoupper($data['exam_year']) ?>
</b>
</span>
</td>
</tr>

<tr>
<td class="certificate-text" align="left">
<span style="font-family:'Pristina'; font-size:26px;">in the stream of</span>&nbsp;&nbsp;
<span style="border-bottom:1px solid #000; display:inline-block; width:73%;">
<b style="font-family:'Pristina'; font-size:26px;">
<?= ucwords(strtolower($subject_name)) ?>
</b>
</span>
</td>
</tr>

<tr>
<td class="certificate-text" align="left">
<span style="font-family:'Pristina'; font-size:26px;">and that he / she was placed in</span>
<b style="font-family:'Pristina'; font-size:26px; border-bottom:1px solid #000;">
<?= $division ?>
</b>
<span style="font-family:'Pristina'; font-size:26px;">division</span>

<?php if (strtoupper(trim($data['distinction'])) === 'DISTINCTION'): ?>
    <span style="font-family:'Pristina'; font-size:26px;"> with </span>
    <b style="font-family:'Pristina'; font-size:26px; border-bottom:1px solid #000;">
        Distinction
    </b>
<?php endif; ?>


</td>
</tr>
</table>

</td>
</tr>
</table>

</body>
</html>
