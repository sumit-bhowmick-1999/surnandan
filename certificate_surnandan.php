<?php
include("includes/applicationtop.php");
include("authcheck.php");

  $id=$_REQUEST[id];
  $serial=$_REQUEST[serial];
  
  $get_data=getRecord(TABLE_PROJECTDATA,$id,"sp_id","*","","","","","","");  // DATA FETCH
  $sp_dist=$get_data[0][sp_dist];
  $sp_place=$get_data[0][sp_place];
  $sp_year=$get_data[0][sp_year];
  $sp_sname=$get_data[0][sp_sname];
  $sp_gname=$get_data[0][sp_gname];
  $sp_roll=$get_data[0][sp_roll];
  $sp_classyear=$get_data[0][sp_classyear];
  $sp_subject=$get_data[0][sp_subject];
  $sp_tfirst=$get_data[0][sp_tfirst];
  $sp_tsecond=$get_data[0][sp_tsecond];
  $sp_pfirst=$get_data[0][sp_pfirst];
  $sp_psecond=$get_data[0][sp_psecond];
  $sp_pmp=$get_data[0][sp_pmp];
  $sp_practical1=$get_data[0][sp_practical1];
  $sp_practical2=$get_data[0][sp_practical2];
  $sp_practical3=$get_data[0][sp_practical3];
  
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>CERTIFICATE</title>
<link href="css/style2.css" rel="stylesheet" type="text/css" />
<!-- RIGHT CLICK OFF -->
<script>
 var isNS = (navigator.appName == "Netscape") ? 1 : 0;
  if(navigator.appName == "Netscape") document.captureEvents(Event.MOUSEDOWN||Event.MOUSEUP);
  function mischandler(){
   return false;
 }
  function mousehandler(e){
 	var myevent = (isNS) ? e : event;
 	var eventbutton = (isNS) ? myevent.which : myevent.button;
    if((eventbutton==2)||(eventbutton==3)) return false;
 }
 document.oncontextmenu = mischandler;
 document.onmousedown = mousehandler;
 document.onmouseup = mousehandler;
  </script>
<!-- RIGHT CLICK OFF --> 

<style type="text/css">
body {
	margin:0px 0px 5px px;
	padding:0px;
	background:#FFFFFF;
	background-attachment:scroll;
	background-position:top;
	}
</style>
</head>
<body>


<?
  if($sp_classyear=="1ST YEAR")
  
  { 

?>


<!-- 1ST YEAR CERTIFICATE BEGIN  -->

<table width="1000" border="0" cellspacing="0" cellpadding="0" align="center" >
<tr><td align="left" valign="top" class="certificate_bg">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
<tr><td align="left" valign="top">&nbsp;</td></tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top" class="certificate_header"  ><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="50%" class="serial_no"><b>Serial No. &nbsp;<?=$serial?></b> </td>
    <td class="roll_no"><b>Roll No. &nbsp;<?=$sp_roll?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top" class="diploma_no"><b>JUNIOR DIPLOMA</b></td>
</tr>
<tr>
  <td align="center" valign="top" ><table width="15%" border="0" cellspacing="0" cellpadding="0" class="year_border">
  <tr>
    <td align="center" class="class_year"><b><?=$sp_classyear?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top">&nbsp;</td>
</tr>

<!-- begin -->
<tr>
  <td align="left" valign="top">
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="31%" class="certificate_content">This is to certify that</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_sname?></b></td>
  </tr>
</table>

<!--  This is to certify that &nbsp;<b><?=$sp_sname?></b> -->
  
  
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
   <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="28%" class="certificate_content">Son/Daughter of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_gname?></b></td>
  </tr>
</table>
  
<!--  Son/Daughter of &nbsp;<b><?=$sp_gname?></b> -->
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
<table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="25%" class="certificate_content">appeared from </td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_dist?></b></td>
</tr>
</table>
  
  </td>
</tr>
<tr>
  <td align="left" valign="top">
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="22%" class="certificate_content">Centre of</td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_place?></b></td>
</tr>
</table>

 
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="25%" class="certificate_content"  >has passed the</td>
    <td align="center" valign="top" width="15%" class="line_text_bg" ><b><?=$sp_classyear?></b></td>
    <td align="left" valign="top" class="certificate_content23">&nbsp;&nbsp;in Surnandan Bharati at the Annual Examination held in the</td>
  </tr>
</table> 
  
  </td>
</tr>
<tr> 
  <td align="left" valign="top"  >
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="17%" class="certificate_content">year</td>
    <td width="10%" align="center" class="line_text_bg"><b><?=$sp_year?></b></td>
    <td width="15%" class="certificate_content234">&nbsp;&nbsp;in the stream of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_subject?></b></td>
  </tr>
</table>
 </td>
</tr>
<tr>
  <td align="left" valign="top">
 
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="40%" class="certificate_content">and that he / she was placed in</td>
    <td align="center" valign="top" width="10%" class="line_text_bg"> 
	<b><?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
	
	
	
   if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" ) 
	 { 
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
	}
  
    }
	
	
	
   ?></b>
  </td>
    <td align="center" valign="top" width="10%">Division</td>
    <td align="left" valign="top" class="line_text_bg" >
	<b><?php 
    if($sp_classyear!="7TH YEAR" || $sp_classyear!="8TH YEAR") 
	{ 
	    if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	    
   ?> </b>
  </td>
  </tr>
</table>

   </td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="18%" class="symbol"><img src="images/symbol.jpg" width="90" height="82" border="0" /></td>
    <td width="82%" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" valign="top" style="padding:0px 93px 0px 0px;"><img src="images/csign.jpg" border="0" /></td>
  </tr>
  <tr>
    <td align="right" valign="top" class="certificate_sign" >(Ritish Chakravarty)</td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="10%" class="certificate_footer1">Dated</td>
    <td align="left" valign="top" width="25%" class="certificate_footer2">Head of the Department </td>
    <td align="left" valign="top" width="15%" class="certificate_footer3">Registrar</td>
    <td align="left" valign="top" width="25%" class="certificate_footer4">All India Secretary</td>
  </tr>
</table></td>
  </tr>
</table></td>
  </tr>
</table>
</td>
</tr>

<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
</table>
</td></tr>
</table>

<!-- 1ST YEAR CERTIFICATE END -->

<? 
 }
 elseif($sp_classyear=="2ND YEAR" || $sp_classyear=="4TH YEAR" || $sp_classyear=="6TH YEAR" )
 {
?>

<!-- 2ND YEAR || 4TH YEAR || 6TH YEAR BEGIN -->

<table width="1000" border="0" cellspacing="0" cellpadding="0" align="center" >
<tr><td align="left" valign="top" class="certificate_bg">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
<tr><td align="left" valign="top">&nbsp;</td></tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top" class="certificate_header"  ><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="50%" class="serial_no"><b>Serial No. &nbsp;<?=$serial?></b> </td>
    <td class="roll_no"><b>Roll No. &nbsp;<?=$sp_roll?></b></td>
  </tr>
</table></td>
</tr>
<!--<tr>
  <td align="center" valign="top" class="diploma_no"><b>Junior Diploma</b></td>
</tr> -->
<tr>
  <td align="center" valign="top" style="padding:15px 0px 10px 0px;" ><table width="15%" border="0" cellspacing="0" cellpadding="0" class="year_border">
  <tr>
    <td align="center" class="class_year"><b><?=$sp_classyear?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top">&nbsp;</td>
</tr>

<tr>
  <td align="left" valign="top">
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="31%" class="certificate_content">This is to certify that</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_sname?></b></td>
  </tr>
</table>

<!--  This is to certify that &nbsp;<b><?=$sp_sname?></b> -->
  
  
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
   <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="28%" class="certificate_content">Son/Daughter of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_gname?></b></td>
  </tr>
</table>
  
<!--  Son/Daughter of &nbsp;<b><?=$sp_gname?></b> -->
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
<table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="25%" class="certificate_content">appeared from </td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_dist?></b></td>
</tr>
</table>
  
  </td>
</tr>
<tr>
  <td align="left" valign="top">
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="22%" class="certificate_content">Centre of</td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_place?></b></td>
</tr>
</table>

 
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="25%" class="certificate_content"  >has passed the</td>
    <td align="center" valign="top" width="15%" class="line_text_bg" ><b><?=$sp_classyear?></b></td>
    <td align="left" valign="top" class="certificate_content23">&nbsp;&nbsp;in Surnandan Bharati at the Annual Examination held in the</td>
  </tr>
</table> 
  
  </td>
</tr>
<tr> 
  <td align="left" valign="top"  >
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="17%" class="certificate_content">year</td>
    <td width="10%" align="center" class="line_text_bg"><b><?=$sp_year?></b></td>
    <td width="15%" class="certificate_content234">&nbsp;&nbsp;in the stream of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_subject?></b></td>
  </tr>
</table>
 </td>
</tr>
<tr>
  <td align="left" valign="top">
 
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="40%" class="certificate_content">and that he / she was placed in</td>
    <td align="center" valign="top" width="10%" class="line_text_bg"> 
	<b><?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
	
	
	
   if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" ) 
	 { 
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
	}
  
    }
	
	
	
   ?></b>
  </td>
    <td align="center" valign="top" width="10%">Division</td>
    <td align="left" valign="top" class="line_text_bg" >
	<b><?php 
    if($sp_classyear!="7TH YEAR" || $sp_classyear!="8TH YEAR") 
	{ 
	    if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	    
   ?> </b>
  </td>
  </tr>
</table>

   </td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="25%" class="symbol"><img src="images/symbol.jpg" border="0" /></td>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" valign="top" style="padding:0px 93px 0px 0px;"><img src="images/csign.jpg" border="0" /></td>
  </tr>
  <tr>
    <td align="right" valign="top" class="certificate_sign" >(Ritish Chakravarty)</td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="10%" class="certificate_footer1">Dated</td>
    <td align="left" valign="top" width="25%" class="certificate_footer2">Head of the Department </td>
    <td align="left" valign="top" width="15%" class="certificate_footer3">Registrar</td>
    <td align="left" valign="top" width="25%" class="certificate_footer4">All India Secretary</td>
  </tr>
</table></td>
  </tr>
</table></td>
  </tr>
</table>
</td>
</tr>

<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
</table>
</td></tr>
</table>

<!-- 2ND YEAR || 4TH YEAR || 6TH YEAR END -->

<?php 
 } 
 elseif($sp_classyear=="3RD YEAR")
 {
?>

<!-- 3RD YEAR BEGIN -->

<table width="1000" border="0" cellspacing="0" cellpadding="0" align="center" >
<tr><td align="left" valign="top" class="certificate_bg">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
<tr><td align="left" valign="top">&nbsp;</td></tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top" class="certificate_header"  ><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="50%" class="serial_no"><b>Serial No. &nbsp;<?=$serial?></b> </td>
    <td class="roll_no"><b>Roll No. &nbsp;<?=$sp_roll?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top" class="diploma_no"><b>SENIOR DIPLOMA</b></td>
</tr>
<tr>
  <td align="center" valign="top" ><table width="15%" border="0" cellspacing="0" cellpadding="0" class="year_border">
  <tr>
    <td align="center" class="class_year"><b><?=$sp_classyear?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top">&nbsp;</td>
</tr>


<tr>
  <td align="left" valign="top">
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="31%" class="certificate_content">This is to certify that</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_sname?></b></td>
  </tr>
</table>

<!--  This is to certify that &nbsp;<b><?=$sp_sname?></b> -->
  
  
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
   <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="28%" class="certificate_content">Son/Daughter of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_gname?></b></td>
  </tr>
</table>
  
<!--  Son/Daughter of &nbsp;<b><?=$sp_gname?></b> -->
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
<table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="25%" class="certificate_content">appeared from </td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_dist?></b></td>
</tr>
</table>
  
  </td>
</tr>
<tr>
  <td align="left" valign="top">
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="22%" class="certificate_content">Centre of</td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_place?></b></td>
</tr>
</table>

 
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="25%" class="certificate_content"  >has passed the</td>
    <td align="center" valign="top" width="15%" class="line_text_bg" ><b><?=$sp_classyear?></b></td>
    <td align="left" valign="top" class="certificate_content23">&nbsp;&nbsp;in Surnandan Bharati at the Annual Examination held in the</td>
  </tr>
</table> 
  
  </td>
</tr>
<tr> 
  <td align="left" valign="top"  >
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="17%" class="certificate_content">year</td>
    <td width="10%" align="center" class="line_text_bg"><b><?=$sp_year?></b></td>
    <td width="15%" class="certificate_content234">&nbsp;&nbsp;in the stream of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_subject?></b></td>
  </tr>
</table>
 </td>
</tr>
<tr>
  <td align="left" valign="top">
 
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="40%" class="certificate_content">and that he / she was placed in</td>
    <td align="center" valign="top" width="10%" class="line_text_bg"> 
	<b><?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
	
	
	
   if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" ) 
	 { 
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
	}
  
    }
	
	
	
   ?></b>
  </td>
    <td align="center" valign="top" width="10%">Division</td>
    <td align="left" valign="top" class="line_text_bg" >
	<b><?php 
    if($sp_classyear!="7TH YEAR" || $sp_classyear!="8TH YEAR") 
	{ 
	    if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	    
   ?>
    </b>
  </td>
  </tr>
</table>

   </td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="25%" class="symbol"><img src="images/symbol.jpg" border="0" /></td>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" valign="top" style="padding:0px 93px 0px 0px;"><img src="images/csign.jpg" border="0" /></td>
  </tr>
  <tr>
    <td align="right" valign="top" class="certificate_sign" >(Ritish Chakravarty)</td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="10%" class="certificate_footer1">Dated</td>
    <td align="left" valign="top" width="25%" class="certificate_footer2">Head of the Department </td>
    <td align="left" valign="top" width="15%" class="certificate_footer3">Registrar</td>
    <td align="left" valign="top" width="25%" class="certificate_footer4">All India Secretary</td>
  </tr>
</table></td>
  </tr>
</table></td>
  </tr>
</table>
</td>
</tr>


<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
</table>
</td></tr>
</table>
<!-- 3RD YEAR END -->
<?php 

 }
 elseif($sp_classyear=="5TH YEAR")
 {
 ?>
 <table width="1000" border="0" cellspacing="0" cellpadding="0" align="center" >
<tr><td align="left" valign="top" class="certificate_bg">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
<tr><td align="left" valign="top">&nbsp;</td></tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top" class="certificate_header"  ><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="50%" class="serial_no"><b>Serial No. &nbsp;<?=$serial?></b> </td>
    <td class="roll_no"><b>Roll No. &nbsp;<?=$sp_roll?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top" class="diploma_no"><b>SUR BHARATI &bull; CHITRA BHARATI </b></td>
</tr>
<tr>
  <td align="center" valign="top" class="diploma_no1"><b>NRITYA BHARATI &bull; ABRITTI BHARATI </b></td>
</tr>
<tr>
  <td align="center" valign="top" ><table width="15%" border="0" cellspacing="0" cellpadding="0" class="year_border">
  <tr>
    <td align="center" class="class_year"><b><?=$sp_classyear?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top">&nbsp;</td>
</tr>

<tr>
  <td align="left" valign="top">
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="31%" class="certificate_content">This is to certify that</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_sname?></b></td>
  </tr>
</table>

<!--  This is to certify that &nbsp;<b><?=$sp_sname?></b> -->
  
  
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
   <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="28%" class="certificate_content">Son/Daughter of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_gname?></b></td>
  </tr>
</table>
  
<!--  Son/Daughter of &nbsp;<b><?=$sp_gname?></b> -->
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
<table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="25%" class="certificate_content">appeared from </td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_dist?></b></td>
</tr>
</table>
  
  </td>
</tr>
<tr>
  <td align="left" valign="top">
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="22%" class="certificate_content">Centre of</td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_place?></b></td>
</tr>
</table>

 
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="25%" class="certificate_content"  >has passed the</td>
    <td align="center" valign="top" width="15%" class="line_text_bg" ><b><?=$sp_classyear?></b></td>
    <td align="left" valign="top" class="certificate_content23">&nbsp;&nbsp;in Surnandan Bharati at the Annual Examination held in the</td>
  </tr>
</table> 
  
  </td>
</tr>
<tr> 
  <td align="left" valign="top"  >
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="17%" class="certificate_content">year</td>
    <td width="10%" align="center" class="line_text_bg"><b><?=$sp_year?></b></td>
    <td width="15%" class="certificate_content234">&nbsp;&nbsp;in the stream of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_subject?></b></td>
  </tr>
</table>
 </td>
</tr>
<tr>
  <td align="left" valign="top">
 
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="40%" class="certificate_content">and that he / she was placed in</td>
    <td align="center" valign="top" width="10%" class="line_text_bg"> 
	<b><?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
	
	
	
   if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" ) 
	 { 
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
	}
  
    }
	
	
	
   ?></b>
  </td>
    <td align="center" valign="top" width="10%">Division</td>
    <td align="left" valign="top" class="line_text_bg" >
	<b>
	<?php 
    if($sp_classyear!="7TH YEAR" || $sp_classyear!="8TH YEAR") 
	{ 
	    if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	    
   ?> </b>
  </td>
  </tr>
</table>

   </td>
</tr>

<!--<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr> -->

<tr>
  <td align="left" valign="top">
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="25%" class="symbol"><img src="images/symbol.jpg" border="0" /></td>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" valign="top" style="padding:0px 93px 0px 0px;"><img src="images/csign.jpg" border="0" /></td>
  </tr>
  <tr>
    <td align="right" valign="top" class="certificate_sign" >(Ritish Chakravarty)</td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="10%" class="certificate_footer1">Dated</td>
    <td align="left" valign="top" width="25%" class="certificate_footer2">Head of the Department </td>
    <td align="left" valign="top" width="15%" class="certificate_footer3">Registrar</td>
    <td align="left" valign="top" width="25%" class="certificate_footer4">All India Secretary</td>
  </tr>
</table></td>
  </tr>
</table></td>
  </tr>
</table>
</td>
</tr>


<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
</table>
</td></tr>
</table>
 
 <?
  }
 elseif($sp_classyear=="7TH YEAR")
  {
?>



<!-- 7TH YEAR BEGIN -->
<table width="1000" border="0" cellspacing="0" cellpadding="0" align="center" >
<tr><td align="left" valign="top" class="certificate_bg">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
<tr><td align="left" valign="top">&nbsp;</td></tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top" class="certificate_header"  ><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="50%" class="serial_no"><b>Serial No. &nbsp;<?=$serial?></b> </td>
    <td class="roll_no"><b>Roll No. &nbsp;<?=$sp_roll?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top" class="diploma_no2"><b>&bull; SANGEET NANDAN &bull; NRITYA NANDAN &bull; CHITRA NANDAN &bull; ABRITTI NANDAN &bull;</b></td>
</tr>
<tr>
  <td align="center" valign="top" ><table width="15%" border="0" cellspacing="0" cellpadding="0" class="year_border">
  <tr>
    <td align="center" class="class_year"><b><?=$sp_classyear?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top">&nbsp;</td>
</tr>


<tr>
  <td align="left" valign="top">
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="31%" class="certificate_content">This is to certify that</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_sname?></b></td>
  </tr>
</table>

<!--  This is to certify that &nbsp;<b><?=$sp_sname?></b> -->
  
  
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
   <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="28%" class="certificate_content">Son/Daughter of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_gname?></b></td>
  </tr>
</table>
  
<!--  Son/Daughter of &nbsp;<b><?=$sp_gname?></b> -->
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
<table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="25%" class="certificate_content">appeared from </td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_dist?></b></td>
</tr>
</table>
  
  </td>
</tr>
<tr>
  <td align="left" valign="top">
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="22%" class="certificate_content">Centre of</td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_place?></b></td>
</tr>
</table>

 
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="25%" class="certificate_content"  >has passed the</td>
    <td align="center" valign="top" width="15%" class="line_text_bg" ><b><?=$sp_classyear?></b></td>
    <td align="left" valign="top" class="certificate_content23">&nbsp;&nbsp;in Surnandan Bharati at the Annual Examination held in the</td>
  </tr>
</table> 
  
  </td>
</tr>
<tr> 
  <td align="left" valign="top"  >
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="17%" class="certificate_content">year</td>
    <td width="10%" align="center" class="line_text_bg"><b><?=$sp_year?></b></td>
    <td width="15%" class="certificate_content234">&nbsp;&nbsp;in the stream of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_subject?></b></td>
  </tr>
</table>
 </td>
</tr>
<tr>
  <td align="left" valign="top">
 
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="40%" class="certificate_content">and that he / she was placed in</td>
    <td align="center" valign="top" width="10%" class="line_text_bg"> 
	<b><?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
	
	
	
   if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" ) 
	 { 
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
	}
  
    }
	
	
	
   ?></b>
  </td>
    <td align="center" valign="top" width="10%">Division</td>
    <td align="left" valign="top" class="line_text_bg" >
	<b><?php 
    if($sp_classyear!="7TH YEAR" || $sp_classyear!="8TH YEAR") 
	{ 
	    if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	    
   ?> </b>
  </td>
  </tr>
</table>

   </td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="25%" class="symbol"><img src="images/symbol.jpg" border="0" /></td>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" valign="top" style="padding:0px 93px 0px 0px;"><img src="images/csign.jpg" border="0" /></td>
  </tr>
  <tr>
    <td align="right" valign="top" class="certificate_sign" >(Ritish Chakravarty)</td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="10%" class="certificate_footer1">Dated</td>
    <td align="left" valign="top" width="25%" class="certificate_footer2">Head of the Department </td>
    <td align="left" valign="top" width="15%" class="certificate_footer3">Registrar</td>
    <td align="left" valign="top" width="25%" class="certificate_footer4">All India Secretary</td>
  </tr>
</table></td>
  </tr>
</table></td>
  </tr>
</table>
</td>
</tr>


<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
</table>
</td></tr>
</table>
<!-- 7TH YEAR END -->
<? } 

 elseif($sp_classyear=="8TH YEAR")
  {
?>

<table width="1000" border="0" cellspacing="0" cellpadding="0" align="center" >
<tr><td align="left" valign="top" class="certificate_bg">
<table width="100%" border="0" cellspacing="0" cellpadding="0">
<tr><td align="left" valign="top">&nbsp;</td></tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
<tr>
  <td align="left" valign="top" class="certificate_header"  ><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="50%" class="serial_no"><b>Serial No. &nbsp;<?=$serial?></b> </td>
    <td class="roll_no"><b>Roll No. &nbsp;<?=$sp_roll?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top" class="diploma_no"><b>SUR MANI &bull; NRITYA MANI </b></td>
</tr>
<tr>
  <td align="center" valign="top" class="diploma_no1"><b>ABRITTI MANI &bull; CHITRA MANI </b></td>
</tr>
<tr>
  <td align="center" valign="top" ><table width="15%" border="0" cellspacing="0" cellpadding="0" class="year_border">
  <tr>
    <td align="center" class="class_year"><b><?=$sp_classyear?></b></td>
  </tr>
</table></td>
</tr>
<tr>
  <td align="center" valign="top">&nbsp;</td>
</tr>

<tr>
  <td align="left" valign="top">
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="31%" class="certificate_content">This is to certify that</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_sname?></b></td>
  </tr>
</table>

<!--  This is to certify that &nbsp;<b><?=$sp_sname?></b> -->
  
  
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
   <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="28%" class="certificate_content">Son/Daughter of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_gname?></b></td>
  </tr>
</table>
  
<!--  Son/Daughter of &nbsp;<b><?=$sp_gname?></b> -->
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
<table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="25%" class="certificate_content">appeared from </td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_dist?></b></td>
</tr>
</table>
  
  </td>
</tr>
<tr>
  <td align="left" valign="top">
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td width="22%" class="certificate_content">Centre of</td>
<td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_place?></b></td>
</tr>
</table>

 
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="25%" class="certificate_content"  >has passed the</td>
    <td align="center" valign="top" width="15%" class="line_text_bg" ><b><?=$sp_classyear?></b></td>
    <td align="left" valign="top" class="certificate_content23">&nbsp;&nbsp;in Surnandan Bharati at the Annual Examination held in the</td>
  </tr>
</table> 
  
  </td>
</tr>
<tr> 
  <td align="left" valign="top"  >
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="17%" class="certificate_content">year</td>
    <td width="10%" align="center" class="line_text_bg"><b><?=$sp_year?></b></td>
    <td width="15%" class="certificate_content234">&nbsp;&nbsp;in the stream of</td>
    <td class="line_text_bg">&nbsp;&nbsp;<b><?=$sp_subject?></b></td>
  </tr>
</table>
 </td>
</tr>
<tr>
  <td align="left" valign="top">
 
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="40%" class="certificate_content">and that he / she was placed in</td>
    <td align="center" valign="top" width="10%" class="line_text_bg"> 
	<b><?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
	
	
	
   if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" ) 
	 { 
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
	}
  
    }
	
	
	
   ?></b>
  </td>
    <td align="center" valign="top" width="10%">Division</td>
    <td align="left" valign="top" class="line_text_bg" >
	<b>
	<?php 
    if($sp_classyear!="7TH YEAR" || $sp_classyear!="8TH YEAR") 
	{ 
	    if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	    
   ?>
   </b>
  </td>
  </tr>
</table>

   </td>
</tr>

<tr>
  <td align="left" valign="top">
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="25%" class="symbol"><img src="images/symbol.jpg" border="0" /></td>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" valign="top" style="padding:0px 93px 0px 0px;"><img src="images/csign.jpg" border="0" /></td>
  </tr>
  <tr>
    <td align="right" valign="top" class="certificate_sign" >(Ritish Chakravarty)</td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="10%" class="certificate_footer1">Dated</td>
    <td align="left" valign="top" width="25%" class="certificate_footer2">Head of the Department </td>
    <td align="left" valign="top" width="15%" class="certificate_footer3">Registrar</td>
    <td align="left" valign="top" width="25%" class="certificate_footer4">All India Secretary</td>
  </tr>
</table></td>
  </tr>
</table></td>
  </tr>
</table>
</td>
</tr>


<tr>
  <td align="left" valign="top">&nbsp;</td>
</tr>
</table>
</td></tr>
</table><!-- 8TH YEAR END -->
<? } 
    else
	{
?>

<table width="680" cellpadding="0" cellspacing="0" align="center" >
<tr><td class="certificate_bg2" align="left" valign="top" >
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="center" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td align="center" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td align="center" valign="top" class="certificate_header2">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="50%" style="padding:5px 0px 0px 80px;"><b>Serial No. &nbsp;<?=$serial?></b></td>
    <td align="left" valign="top" style="padding:5px 0px 0px 150px;"><b>Roll No. &nbsp;<?=$sp_roll?> </b></td>
  </tr>
</table></td>
  </tr>
  <tr>
    <td align="center" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td align="center" valign="top"><table width="18%" border="0" cellspacing="0" cellpadding="0" class="year_border">
  <tr>
    <td align="center" class="class_year"><b><?=$sp_classyear?></b></td>
  </tr>
</table></td>
  </tr>
  <tr>
    <td align="left" valign="top">&nbsp;</td>
  </tr>
 <tr>
  <td align="left" valign="top" >
  
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="40%" class="certificate_content3"> This is to certify that</td>
    <td align="left" valign="top" class="line_text_bg2"><b><?=$sp_sname?></b></td>
  </tr>
</table>

</td>
</tr>
<tr>
  <td align="left" valign="top" >
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="35%" class="certificate_content3">Son/Daughter of</td>
    <td align="left" valign="top" class="line_text_bg2"><b><?=$sp_gname?></b></td>
  </tr>
</table>
  </td>
</tr>
<tr>
  <td align="left" valign="top" >
  
    <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="30%" class="certificate_content3">appeared from</td>
    <td align="left" valign="top" class="line_text_bg2"><b><?=$sp_dist?></b></td>
  </tr>
</table>
  
 </td>
</tr>
<tr>
  <td align="left" valign="top">
  
   <table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="25%" class="certificate_content3">Centre of</td>
    <td align="left" valign="top" class="line_text_bg2"><b><?=$sp_place?></b></td>
  </tr>
</table>
 </td>
</tr>

<tr>
<td align="left" valign="top">
<table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td align="left" valign="top" width="30%" class="certificate_content3">has passed the</td>
<td align="left" valign="top" class="line_text_bg2"><b><?=$sp_classyear?></b></td>
</tr>
</table>
</td>
</tr>

<tr>
  <td align="left" valign="top" class="certificate_content3" > in Surnandan Bharati at the Annual Examination held in the </td>
</tr>
<tr> 
  <td align="left" valign="top"  >
 
 <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td align="left" valign="top" width="20%" class="certificate_content3">year</td>
<td align="center" valign="top" width="13%" class="line_text_bg2"><b><?=$sp_year?></b></td>
<td align="left" valign="top" width="25%" class="certificate_content34" >&nbsp;&nbsp;in the stream of</td>
<td align="left" valign="top" class="line_text_bg2"><b><?=$sp_subject?></b></td>
</tr>
</table> 

</td>
</tr>
<tr>
  <td align="left" valign="top" >
  
  
  <table width="90%" border="0" cellspacing="0" cellpadding="0">
<tr>
<td align="left" valign="top" width="52%" class="certificate_content3">and that he / she was placed in</td>
<td align="center" valign="top" width="13%" class="line_text_bg2">
  <b><?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
	
	
	
   if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" ) 
	 { 
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
	}
  
    }
	
	
	
   ?></b></td>
<td align="left" valign="top" width="10%" class="certificate_content34" >&nbsp;&nbsp;Division&nbsp;</td>
<td align="left" valign="top"  class="line_text_bg2">
   <b>
    <?php 
    if($sp_classyear!="7TH YEAR" || $sp_classyear!="8TH YEAR") 
	{ 
	    if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	    
   ?> </b></td>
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
    <td width="20%" class="symbol2"><img src="images/symbol.jpg" alt="img" border="0" /></td>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" valign="top" style="padding:0px 60px 0px 0px;"><img src="images/csign1.jpg" border="0" /></td>
  </tr>
  <tr>
    <td align="right" valign="top" class="certificate_sign2" >(Ritish Chakravarty)</td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top" width="14%" class="certificate_12">Dated</td>
    <td align="left" valign="top" width="34%" class="certificate_123">Head of the Department </td>
    <td align="left" valign="top" width="17%" class="certificate_124">Registrar</td>
    <td align="left" valign="top" width="35%" class="certificate_125">&nbsp;  All India Secretary</td>
  </tr>
</table>
</td>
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

<?php } ?>
</body>
</html>