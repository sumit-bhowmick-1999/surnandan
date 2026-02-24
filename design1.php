<?php 
include 'db.php';

$sid = intval($_GET['sid'] ?? 0);
$subid = intval($_GET['subid'] ?? 0);

$q = $conn->prepare("
    SELECT 
        s.student_name, s.guardian_name, s.roll, s.semester, s.phone,
        ss.subject_name,
        m.theory1, m.theory2, m.practical1, m.practical2, m.mp,
        m.total, m.division, m.distinction,
        c.center_name, c.center_details, c.principal_name, c.exam_year
    FROM students s
    LEFT JOIN student_subjects ss 
        ON ss.student_id = s.id
    LEFT JOIN marks m 
        ON m.student_id = s.id
    LEFT JOIN centers c 
        ON s.center_id = c.id
    WHERE s.id = ?
    LIMIT 1
");
$q->bind_param("i", $sid);

$q->execute();
$data = $q->get_result()->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
    <title>MARKSHEET OF <?= $data['roll'] ?></title>
    <style>
        body { font-family: book, serif; margin:0px 0px 0px 0px; }
        
        .header {  margin-bottom:10px; display:flex;}
        .header h1 { margin:5px 0;  color:black; font-size:28px; font-weight:bold; }
        .header h2 { margin:2px 0; font-size:20px; }
        .sub-header {  font-size:14px; margin-bottom:20px; color:black;  }
        .section { margin-bottom:15px; font-size:16px; }
        .section span { font-weight:bold; }
        table.marks { width:100%; border-collapse:collapse; margin-top:15px; }
        table.marks th, table.marks td {
            border:1px solid #000; padding:6px; text-align:center; font-size:15px;
        }
        table.marks th { background:#f9f9f9; }
        .footer { margin-top:25px; font-size:14px; display:flex; justify-content:space-between; }
        .sign { text-align:center; margin-top:50px; }
    </style>
</head>
<body style="font-size:17px;" >
<div><blockquote>&nbsp;</blockquote>
		<br><br>
         <table width="790" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr><td height="43" align="left" valign="top">&nbsp;</td>
  </tr>
          <tr>
            <td width="790" height="30" align="left" valign="top" class="marksheet_text_decoration">Sri / Smt. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <?= strtoupper($data['student_name']) ?>&nbsp;&nbsp;            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;</td>
		  <tr>
   <td align="left" valign="top" colspan="2" >
   
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="78%" height="30" align="left" valign="top" class="marksheet_text_decoration" >Son / Daughter / Wife of  &nbsp;&nbsp;
                    <?= strtoupper($data['guardian_name']) ?></td>
                  <td width="22%" align="left" valign="top" class="marksheet_text_decoration" >Roll No. &nbsp;&nbsp;&nbsp;<span style="flex:1; text-align:right;">
                    <?= $data['roll'] ?>
                  </span></td>
                </tr>
        </table></td>
          </tr>

          <td align="left" valign="top" colspan="2" ><table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="33%" height="30" align="left" valign="top" class="marksheet_text_decoration" >appearing in the &nbsp;&nbsp;&nbsp;
                  <?= $data['semester'] ?>                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                  <td width="67%" align="left" valign="top" class="marksheet_text_decoration" >examination in the stream of  &nbsp;&nbsp;&nbsp;&nbsp;<span style="flex:1; text-align:right;">
                    <?= strtoupper($data['subject_name']) ?></span></td>
                </tr>
            </table></td>
          </tr>
      
	  
	  <?php
$sem = strtoupper(trim($data['semester']));

// default marks (all 100)
$marks = [
    'theory1'    => 100,
    'theory2'    => 100,
    'practical1' => 100,
    'practical2' => 100,
    'mp'         => 100,
];
$total = 500;

// CASE 1: ADYA, MADHYA ? only Practical 1
if (in_array($sem, ['ADYA','MADHYA'])) {
    $marks = [
        'theory1'    => 0,
        'theory2'    => 0,
        'practical1' => 100,
        'practical2' => 0,
        'mp'         => 0,
    ];
    $total = 100;

// CASE 2: PURNA, 6 MONTH, ONE YEAR, 1ST�4TH YEAR ? Practical 1 + Theory 1
} elseif (in_array($sem, ['PURNA','6 MONTH','ONE YEAR','1ST YEAR','2ND YEAR','3RD YEAR','4TH YEAR'])) {
    $marks = [
        'theory1'    => 100,
        'theory2'    => 0,
        'practical1' => 100,
        'practical2' => 0,
        'mp'         => 0,
    ];
    $total = 200;

// CASE 3: 5TH YEAR, 6TH YEAR ? Practical 1+2 + Theory 1+2
} elseif (in_array($sem, ['5TH YEAR','6TH YEAR'])) {
    $marks = [
        'theory1'    => 100,
        'theory2'    => 100,
        'practical1' => 100,
        'practical2' => 100,
        'mp'         => 0,
    ];
    $total = 400;

// CASE 4: 7TH YEAR ? Practical 1+2 + Theory 1+2 + MP
} elseif ($sem === '7TH YEAR') {
    $marks = [
        'theory1'    => 100,
        'theory2'    => 100,
        'practical1' => 100,
        'practical2' => 100,
        'mp'         => 100,
    ];
    $total = 500;

// CASE 5: 8TH YEAR ? Practical 1 (200) + Practical 2 (200) + MP (100)
} elseif ($sem === '8TH YEAR') {
    $marks = [
        'theory1'    => 0,
        'theory2'    => 0,
        'practical1' => 200,
        'practical2' => 200,
        'mp'         => 100,
    ];
    $total = 500;
}
?>


      
          <tr>
            <td height="30" colspan="2" align="left" valign="top" class="marksheet_text_decoration"  >from (Name of the Centre)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <?= strtoupper($data['center_name']) ?></td>
          </tr>
		   <td align="left" valign="top" colspan="2" ><table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="55%" height="30" align="left" valign="top" class="marksheet_text_decoration" >of  &nbsp;&nbsp;
                <?= strtoupper($data['center_details']) ?>                </tr>
            </table></td>
         <tr>
            <td height="30" colspan="2" align="left" valign="top" class="marksheet_text_decoration"  >held in the session&nbsp;&nbsp;&nbsp;
              <?= $data['exam_year'] ?>
&nbsp;&nbsp;&nbsp;scored the following marks</td>
          </tr>
        </table>
        <span>
        <table width="790" border="1" cellpadding="0" cellspacing="0" align="center"  >
          <!-- First row -->
          <tr>
            <td rowspan="3" align="left" width="12%">&nbsp;</td>
          </tr>
          <!-- Second row -->
          <tr>
<td colspan="2" align="center" class="marksheet_text_score"  >THEORETICAL</td>
<td colspan="2" align="center" class="marksheet_text_score" >PRACTICAL</td>
<td width="6%" rowspan="2"  align="center" class="marksheet_text_score" >M.P.</td>
<td width="9%" rowspan="2"  align="center" class="marksheet_text_score" >TOTAL</td>
<td rowspan="4"  align="center" valign="center" width="13%" class="marksheet_text_score12" ><p>DIVISION<br>

    1st Div. 60%<br>
    2nd Div. 45%<br>
    3rd Div. 30%</p> 
<td width="15%" rowspan="4"  align="center" class="marksheet_text_score" >DISTINCTION<br />
80% &amp; above</td>
</tr>

<!-- Third row -->

<tr>
<td width="13%" height="24" align="center" class="marksheet_text_score" >PAPER I </td>
<td width="13%" align="center" class="marksheet_text_score" >PAPER II</td>
<td width="13%" align="center" class="marksheet_text_score" >PAPER I </td>
<td width="13%" align="center" class="marksheet_text_score"  >PAPER II </td>
</tr>

  <tr>
  <td height="40" align="center" class="marksheet_text_score" >FULL MARKS </td>
<td style="text-align: center;"><?= $marks['theory1'] ?: '-' ?></td>
<td style="text-align: center;"><?= $marks['theory2'] ?: '-' ?></td>
<td style="text-align: center;"><?= $marks['practical1'] ?: '-' ?></td>
<td style="text-align: center;"><?= $marks['practical2'] ?: '-' ?></td>
<td style="text-align: center;"><?= $marks['mp'] ?: '-' ?></td>
<td style="text-align: center;"><?= $total ?></td>
</tr>
  <tr>
    <td height="40"  align="center" class="marksheet_text_score" >PASS MARKS </td>
     <td align="center"><?= $marks['theory1'] ? 30 : '-' ?></td>
    <td align="center"><?= $marks['theory2'] ? 30 : '-' ?></td>
    <td align="center"><?= $marks['practical1'] ? 30 : '-' ?></td>
    <td align="center"><?= $marks['practical2'] ? 30 : '-' ?></td>
    <td align="center"><?= $marks['mp'] ? 30 : '-' ?></td>
    <td align="center"><?= array_sum(array_map(fn($v)=>$v?30:0, $marks)) ?></td>
  </tr>
  <tr>
    <td  align="center" class="marksheet_text_score" height="40"  >MARKS OBTAINED </td>
<td style="text-align: center;"><?= $marks['theory1'] ? $data['theory1'] : '' ?></td>
<td style="text-align: center;"><?= $marks['theory2'] ? $data['theory2'] : '' ?></td>
<td style="text-align: center;"><?= $marks['practical1'] ? $data['practical1'] : '' ?></td>
<td style="text-align: center;"><?= $marks['practical2'] ? $data['practical2'] : '' ?></td>
<td style="text-align: center;"><?= $marks['mp'] ? $data['mp'] : '' ?></td>
<td style="text-align: center;"><?= $data['total'] ?></td>
<td style="text-align: center;"><?= strtoupper($data['division']) ?></td>
<td style="text-align: center;"><?= strtoupper($data['distinction']) ?></td>
	

</table>
        <blockquote>&nbsp;</blockquote>
</div>
</body>
</html>
