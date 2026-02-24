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
	
	<style >
body {
	margin:40px 0px 0px px;
	padding:0px;
	background:#FFFFFF;
	background-attachment:scroll;
	background-position:top;
	
	}
	 /* 1) Load the local font file (put Abbeyline.ttf in a folder named "fonts") */
    @font-face {
      font-family: "Abbeyline";
      src: url("fonts/Abbeyline.ttf") format("truetype");
      font-weight: normal;
      font-style: normal;
      font-display: swap;
    }
</style>
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <style>
  .certificate-text {
         font-family: "Abbeyline", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    font-size: 16px;
  }
</style>

</head>
<body style="text-align:center;">

<table width="603" cellpadding="0" cellspacing="0" align="center" >
<tr><td width="601" align="left" valign="top" class="certificate_bg2" >
<table width="100%" border="0" cellspacing="0" cellpadding="0">

  <tr>
    <td width="800%" height="302" align="center" valign="top" class="certificate_header2">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="64%" ><span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Serail No. &nbsp; <span style=" font-family:'Lucida Handwriting', cursive;" > <?= htmlspecialchars($serialNo) ?>  </span> </span></td>
    <td width="36%" align="left" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span>Roll No. &nbsp; <span style=" font-family:'Lucida Handwriting', cursive;" > <?= htmlspecialchars($data['roll']) ?> </span></span></td>
  </tr>
</table>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p>&nbsp;</p>
	<p><br />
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
  
  
  <table width="100%" border="0" cellspacing="0" cellpadding="0">

  
<tr>
  <td width="80%" height="40" align="left" valign="top" class="certificate_content3">
    <span style="font-family: 'Pristina', cursive, serif; font-size:26px;">
      This is to certify that    </span>
    &nbsp;&nbsp;

    <!-- Name with long underline -->
    <span style="display: inline-block; width: calc(108% - 250px); border-bottom: 1px solid black; vertical-align: middle;">
      <b style="font-size:18px; font-family:'Lucida Handwriting', cursive;">
        <?= ucwords(strtolower($data['student_name'])) ?>
      </b>    </span>  </td>
</tr>
</table></tr>
<tr>
  <td align="left" valign="top" >
  
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="80%" height="40" align="left" valign="top" class="certificate_content3 certificate-text"> <span style="font-family: 'Pristina', cursive, serif; font-size:26px;" >  Son/Daughter/Wife of   </span> &nbsp;
      
        <span style="display: inline-block; width: calc(102% - 250px); border-bottom: 1px solid black; vertical-align: middle;">
    <b style=" font-size:18px; font-family:'Lucida Handwriting', cursive; ">
        <?= ucwords(strtolower($data['guardian_name'])) ?></b></span>      </td>
  </tr>
</table>  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="80%" height="40" align="left" valign="top" class="certificate_content3 certificate-text">  <span style="font-family: 'Pristina', cursive, serif; font-size:26px;" > appeared from </span>  &nbsp;  
              <span style="display: inline-block; width: calc(115% - 250px); border-bottom: 1px solid black; vertical-align: middle;">
                 <b style=" font-size:18px; font-family:'Lucida Handwriting', cursive;" > <?= ucwords(strtolower($data['center_name'])) ?>
</span></td>
  </tr>
</table> </td>
</tr>
<tr>
  <td align="left" valign="bottom">
  
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="80%" height="40" align="left" valign="top" class="certificate_content3 certificate-text">  <span style="font-family: 'Pristina', cursive, serif; font-size:26px;" >   Centre of  </span> &nbsp;  
            <span style="display: inline-block; width: calc(123% - 250px); border-bottom: 1px solid black; vertical-align: middle;">
                 <b style=" font-size:18px; font-family:'Lucida Handwriting', cursive;"> 
                  <?= ucwords(strtolower($data['center_details'])) ?></b> </span> </td>
  </tr>
</table> </td>
</tr>

<tr>
<td align="left" valign="top">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
<tr>

<td width="80%" height="40" align="centre" valign="top" class="certificate_content3 certificate-text"> <span style="font-family: 'Pristina', cursive, serif; font-size:26px;" >   has passed the  </span> 
          <span style="display: inline-block; width: calc(65% - 300px); border-bottom: 1px solid black; vertical-align: middle;"> 
            <b style=" font-size:18px; font-family:'Lucida Handwriting', cursive;" > &nbsp;<?= ucwords(strtolower($data['semester'])) ?> </b> </span>  
        <span style="font-family: 'Pristina', cursive, serif; font-size:26px;" > examination held in the session  </span>  <span style="display: inline-block; width: calc(62% - 255px); border-bottom: 1px solid black; vertical-align: middle;">
                 <b style=" font-size:18px; font-family:'Lucida Handwriting', cursive;" >  
&nbsp;<?= strtoupper($data['exam_year']) ?> 
</b> </span>  &nbsp;</td>
</tr>
<tr>
  <td height="40" align="left" valign="top" class="certificate_content3 certificate-text"><span style="font-family: 'Pristina', cursive, serif; font-size:26px;" >in the stream of </span> &nbsp; <span style="display: inline-block; width: calc(114% - 250px); border-bottom: 1px solid black; vertical-align: middle;"> <b style=" font-size:18px; font-family:'Lucida Handwriting', cursive;">
  <?= ucwords(strtolower($data['subject_name'])) ?>
  </b> </span> </td>
</tr>
<tr>
  <td height="40" align="left" valign="top" class="certificate_content3 certificate-text"><span style="font-family: 'Pristina', cursive, serif; font-size:26px;" > and that he /she was placed in </span> &nbsp; <b style=" font-size:18px; font-family:'Lucida Handwriting', cursive; border-bottom: 1px solid black; padding-bottom: 1px;">
    <?= ucwords(strtolower($data['division'])) ?>
    </b>&nbsp; <span style="font-family: 'Pristina', cursive, serif; font-size:26px;" > division </span>
    <?= ($data['distinction']) 
    ? ' <span style="font-family: \'Pristina\', cursive, serif; font-size:26px;" >  with   </span> &nbsp;  <b style=" font-size:18px; font-family: Lucida Handwriting, cursive; border-bottom: 1px solid black; padding-bottom: 1px; ">Distinction</b>' 
    : '.' ?>
