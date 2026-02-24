<?php
include 'db.php';

$sid = intval($_GET['sid'] ?? 0);
$subid = intval($_GET['subid'] ?? 0);

$q = $conn->prepare("SELECT 
                        s.student_name, 
                        s.guardian_name, 
                        s.roll, 
                        s.semester, 
                        s.phone,
                        sub.subject_name, 
                        m.total, 
                        m.division, 
                        m.distinction,
                        centers.*
                    FROM students s
                    LEFT JOIN student_subjects sub ON s.id = sub.student_id AND sub.id = ?
                    LEFT JOIN marks m ON m.student_id = s.id AND m.subject_id = sub.id
                    LEFT JOIN centers ON s.center_id = centers.id
                    WHERE s.id = ?");

$q->bind_param("ii", $subid, $sid);
$q->execute();
$data = $q->get_result()->fetch_assoc();

// Serial No (you can use phone or any auto-generated serial column)
$serialNo = $data['phone'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Certificate</title>
    <style>
        body { font-family: "Times New Roman", serif; margin:40px; }
        .certificate { text-align:center; }
        .top { display:flex; justify-content:space-between; margin-bottom:20px; font-size:16px; }
        .streams { font-weight:bold; margin-bottom:15px; }
        .year-box { display:inline-block; border:2px solid #000; padding:4px 20px; font-weight:bold; margin:10px 0; }
        .content { font-size:18px; line-height:1.6; text-align:justify; margin:20px 40px; }
        .footer { margin-top:40px; font-size:14px; display:flex; justify-content:space-between; }
    </style>
	
	<style type="text/css">
body {
	margin:0px 0px 5px px;
	padding:0px;
	background:#FFFFFF;
	background-attachment:scroll;
	background-position:top;
	
	}
	@font-face {
  font-family: 'Abbeyline';
  src: url('fonts/Abbeyline.ttf') format('truetype');
  /* You may also include other formats (woff, woff2) if you have them */
  font-weight: normal;
  font-style: normal;
}
</style>
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <style>
  .certificate-text {
    font-family: 'Great Vibes', cursive;
    font-size: 20px;
  }
</style>

</head>
<body style="text-align:center;">

<table width="680" cellpadding="0" cellspacing="0" align="center" >
<tr><td class="certificate_bg2" align="left" valign="top" >
<table width="100%" border="0" cellspacing="0" cellpadding="0">

  <tr>
    <td height="302" align="center" valign="top" class="certificate_header2">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="50%" ><span> Serail No. &nbsp; <span style=" font-family:'Lucida Handwriting', cursive;" > <?= htmlspecialchars($serialNo) ?>  </span> </span></td>
    <td align="left" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span>Roll No. &nbsp; <span style=" font-family:'Lucida Handwriting', cursive;" > <?= htmlspecialchars($data['roll']) ?> </span></span></td>
  </tr>
</table>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p><br />
	</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	</td>
  </tr>
  <tr>
    <td align="center" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td align="center" valign="top"><table width="18%" border="0" cellspacing="0" cellpadding="0" class="year_border">
 <span style="display:inline-block; border:2px solid #000; padding:6px 12px; border-radius:6px; font-family:'Lucida Handwriting', cursive; font-weight:900;">
  <?= strtoupper($data['semester']) ?>
</span>


 
</table></td>
  </tr>
  
  
  <tr>
    <td align="left" valign="top">&nbsp;</td>
  </tr>
 <tr>
  <td align="left" valign="top" >
  
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="80%" class="certificate_content3" class="certificate-text" > This is to certify that &nbsp;&nbsp;    <b style=" font-family:'Lucida Handwriting', cursive;"><?= ucwords(strtolower($data['student_name'])) ?>
</b></td>
  
  </tr>
</table>

</td>
</tr>
<tr>
  <td align="left" valign="top" >
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="80%" class="certificate_content3">Son/Daughter/Wife of &nbsp;&nbsp; <b style=" font-family:'Lucida Handwriting', cursive;"><?= ucwords(strtolower($data['guardian_name'])) ?></b></td>
    
  </tr>
</table>
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
    <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="80%" class="certificate_content3">appeared from   &nbsp;&nbsp;   <b style=" font-family:'Lucida Handwriting', cursive;" > <?= ucwords(strtolower($data['center_name'])) ?></b></td>

  </tr>
</table>
  
 </td>
</tr>
<tr>
  <td align="left" valign="bottom">
  
   <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="80%" class="certificate_content3">Centre of &nbsp;&nbsp;   <b style=" font-family:'Lucida Handwriting', cursive;"> <?= ucwords(strtolower($data['center_details'])) ?></b></td>
   
  </tr>
</table>
 </td>
</tr>

<tr>
<td align="left" valign="top">
<table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td align="left" valign="top" width="80%" class="certificate_content3">has passed the &nbsp;&nbsp; <b style=" font-family:'Lucida Handwriting', cursive;" ><?= ucwords(strtolower($data['semester'])) ?> </b>
&nbsp;&nbsp; Examination held in the session &nbsp;  <b style=" font-family:'Lucida Handwriting', cursive;"><?= strtoupper($data['exam_year']) ?>
</td>
</tr>
</table>
</td>
</tr>

<tr>
    
</tr>
<tr> 
  <td align="left" valign="top"  >
 
 <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td align="left" valign="top" width="25%" class="certificate_content34" >in the stream of &nbsp;  <b style=" font-family:'Lucida Handwriting', cursive;" ><?= ucwords(strtolower($data['subject_name'])) ?></b> </td>

</tr>
</table> 

</td>
</tr>
<tr>
  <td align="left" valign="top" >
  
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td align="left" valign="top" width="82%" class="certificate_content3">and that he / she was placed in &nbsp; <b style=" font-family:'Lucida Handwriting', cursive;"><?= ucwords(strtolower($data['division'])) ?></b>&nbsp;&nbsp;   division 
<?= ($data['distinction']) 
    ? 'with &nbsp;  <b style="font-family: Lucida Handwriting, cursive;">Distinction</b>' 
    : '.' ?>

</td>
<td align="center" valign="centre" width="13%" class="line_text_bg2">
  <b></b></td>

<td align="left" valign="centre"  class="line_text_bg2">
   <b>
     </b></td>
</tr>
</table> 
  
 </td>
</tr>
  <tr>
    <td align="left" valign="top">&nbsp;</td>
  </tr>
  <tr><td align="left" valign="top">&nbsp;</td></tr>
  <tr><td align="left" valign="top">&nbsp;</td></tr>
  <tr><td align="left" valign="top">&nbsp;</td></tr>
  <tr>
    <td align="left" valign="top">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="20%" class="symbol2">&nbsp;</td>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" valign="top" style="padding:0px 60px 0px 0px;">&nbsp;</td>
  </tr>
  <tr>
    <td align="right" valign="top" class="certificate_sign2" >&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="top">&nbsp;</td>
  </tr>
</table>
</td>
  </tr>
</table></td>
  </tr>
  <tr>
    <td align="left" valign="top">&nbsp;</td>
  </tr>
</table>
</td></tr>
</table>
</body>
</html>
