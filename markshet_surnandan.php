<?php
include("includes/applicationtop.php");
include("authcheck.php");
$id=$_REQUEST[id];
$get_data=getRecord(TABLE_PROJECTDATA,$id,"sp_id","*","","","","","","");  // DATA FETCH
$sp_dist=$get_data[0][sp_dist];
$sp_place=$get_data[0][sp_place];
$sp_year=$get_data[0][sp_year];
$sp_sname=$get_data[0][sp_sname];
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
<title><?php echo $sp_roll; ?></title>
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
	margin:70px 0px 0px 160px;
	padding:0px;
	background:#FFFFFF;
	background-attachment:scroll;
	background-position:top;
	}
</style>



</head>
<body>

<?php if($sp_classyear!="7TH YEAR" && $sp_classyear!="8TH YEAR") 
     { 
?>

<table width="790" border="0" cellspacing="0" cellpadding="0" align="center" class="marksheet_border">
  <tr><td align="left" valign="top"><img src="images/marksheet_header.jpg" alt="img" border="0" /></td></tr>
  <tr>
    <td align="left" valign="top" class="marksheet_background">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	
  <tr>
    <td align="left" valign="top">
	<table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="65%" align="left" valign="top" class="marksheet_text_decoration">Sri / Smt &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_sname;?>&nbsp;&nbsp;  &nbsp;</td>
    <td align="left" valign="top" class="marksheet_text_decoration" >&nbsp; Roll No  &nbsp;&nbsp;&nbsp;<b><?php echo $sp_roll; ?></b></td>
  </tr>
  <tr>
    <td align="left" valign="top" colspan="2" >
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="51%" align="left" valign="top" class="marksheet_text_decoration" >appearing in the &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_classyear;?>&nbsp;&nbsp;&nbsp;</td>
    <td width="49%" align="left" valign="top" class="marksheet_text_decoration" >Examination in the Stream of  &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_subject; ?></td>
  </tr>
</table></td>
  </tr>
  
  <tr>
    <td align="left" valign="top" class="marksheet_text_decoration" colspan="2"  >from (Name of the Centre)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_dist;?>,&nbsp;&nbsp;<?php echo $sp_place; ?></td>
   </tr>
</table>

</td>
  </tr>
  
  
  <tr>
    <td align="left" valign="top" class="marksheet_text_decoration">held in the year &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_year;?></td>
  </tr>
  
  <tr>
    <td align="left" valign="top" class="marksheet_text_decoration">scored the following marks. </td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="1" cellpadding="0" cellspacing="0" align="center"  >
<!-- First row -->
<tr>
<td rowspan="3" align="left" width="17%">&nbsp;</td>
</tr>

<!-- Second row -->

<tr>
<td colspan="2" align="center" class="marksheet_text_score"  >THEORETICAL</td>
<td colspan="2" align="center" class="marksheet_text_score" >PRACTICAL</td>
<td rowspan="4"  align="center" class="marksheet_text_score" >TOTAL</td>
<td rowspan="4"  align="left" valign="top" width="13%" class="marksheet_text_score12" ><p>DIST. 80%  1ST.DIV. 60%  2ND.DIV.45%  3RD.DIV.30%</p>
  </td>
<td rowspan="4"  align="center"  width="1%"  class="marksheet_text_score" >DIVISION</td>
<td rowspan="4"  align="center" class="marksheet_text_score" >DISTINCTION</td>
</tr>

<!-- Third row -->

<tr>
<td align="center" class="marksheet_text_score" >PAPER I </td>
<td align="center" class="marksheet_text_score" >PAPER II </td>
<td align="center" class="marksheet_text_score" >PAPER I </td>
<td align="center" class="marksheet_text_score"  >PAPER II </td>
</tr>

  <tr>
  <td align="center" class="marksheet_text_score" >FULL MARKS </td>
  <td align="center" class="marksheet_text_score" >100</td>
  <td align="center" class="marksheet_text_score" >100</td>
  <td align="center" class="marksheet_text_score" >100</td>
  <td align="center" class="marksheet_text_score" >100</td>
  
  </tr>
  <tr>
    <td  align="center" class="marksheet_text_score" >PASS MARKS </td>
    <td align="center" class="marksheet_text_score" >30</td>
    <td align="center" class="marksheet_text_score" >30</td>
    <td align="center" class="marksheet_text_score" >30</td>
    <td align="center" class="marksheet_text_score" >30</td>
    
  </tr>
  <tr>
    <td  align="center" class="marksheet_text_score" height="30" >MARKS OBTAINED </td>
    <td align="center" class="marksheet_text_score" ><?=$sp_tfirst?></td>
    <td align="center" class="marksheet_text_score" ><?=$sp_tsecond?></td>
    <td align="center" class="marksheet_text_score" ><?=$sp_pfirst?></td>
    <td align="center" class="marksheet_text_score" ><?=$sp_psecond?></td>
    <td align="center" class="marksheet_text_score" >
	<?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
    if($total!="0") { echo $total;}
   ?>
   </td>
    <td colspan="2" align="center">
	<?php
     if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" || $sp_classyear=="6 MONTH" || $sp_classyear=="ONE YEAR") 
	 { 
	 
	 if($sp_pfirst!="A")
	 {
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	 
	 }
	 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	if($sp_tfirst!="A" && $sp_pfirst!="A")
	{
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	}
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="" && $sp_psecond!="A")
	{
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	}
	
		
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
		
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	
	}
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
    }
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
   }
 
 
	}
  
    }
	    
  ?></td>
    <td align="center" class="marksheet_text_score" >
	 <?php
    if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA" || $sp_classyear=="6 MONTH" || $sp_classyear=="ONE YEAR")
	  {
	  
	  if($sp_pfirst!="A")
	  {
	 if($division>="80") {echo "DISTINCTION";} 
	  }
	  
	  } 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR")
	  {
	  
	  if($sp_tfirst!="A" && $sp_pfirst!="A")
      {
	  if($division>="80") {echo "DISTINCTION";} 
	  }
	  
	  } 
     elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	 {
	  
	  if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A")
	 {
	  
	  if($division>="80") {echo "DISTINCTION";}
	 
     }
	 	   
	 }
	
	elseif($sp_classyear=="7TH YEAR")
	{
	 
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
	}
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	
	
	}
	    
  ?>
  </td>
  </tr>
</table>
</td>
  </tr>
  <tr>
    <td align="right" valign="top" style="padding:5px 0px 5px 0px;"><img src="images/sign.jpg" alt="sign" border="0" /></td>
  </tr>
</table>
</td>
  </tr>
</table>
<? } 

  elseif($sp_classyear=="7TH YEAR")
  {
?>

<table width="790" border="0" cellspacing="0" cellpadding="0" align="center" class="marksheet_border">
  <tr><td align="left" valign="top"><img src="images/marksheet_header.jpg" alt="img" border="0" /></td></tr>
  <tr>
    <td align="left" valign="top" class="marksheet_background">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	
<tr>
<td align="left" valign="top">
<table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="65%" align="left" valign="top" class="marksheet_text_decoration">Sri / Smt &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_sname;?>&nbsp;&nbsp;  &nbsp;</td>
    <td align="left" valign="top" class="marksheet_text_decoration" >&nbsp; Roll No  &nbsp;&nbsp;&nbsp;<b><?php echo $sp_roll; ?></b></td>
  </tr>
  <tr>
    <td align="left" valign="top" colspan="2" >
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="51%" align="left" valign="top" class="marksheet_text_decoration" >appearing in the &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_classyear;?>&nbsp;&nbsp;&nbsp;</td>
    <td width="49%" align="left" valign="top" class="marksheet_text_decoration" >Examination in the Stream of  &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_subject; ?></td>
  </tr>
</table></td>
  </tr>
  
<tr>
    <td align="left" valign="top" class="marksheet_text_decoration" colspan="2"  >from (Name of the Centre)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_dist;?>,&nbsp;&nbsp;<?php echo $sp_place; ?></td>
   </tr>
  
</table>
</td>
</tr>


 <tr>
    <td align="left" valign="top" class="marksheet_text_decoration">held in the year &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_year;?></td>
  </tr>

  
  
  <tr>
    <td align="left" valign="top" class="marksheet_text_decoration">scored the following marks. </td>
  </tr>
  
  <tr>
    <td align="left" valign="top"><table width="100%" border="1" cellpadding="0" cellspacing="0" align="center"  >
<!-- First row -->
<tr>
<td rowspan="3" align="left" width="17%">&nbsp;</td>
</tr>

<!-- Second row -->

<tr>
<td colspan="2" align="center" class="marksheet_text_score"  >THEORETICAL</td>
<td colspan="2" align="center" class="marksheet_text_score" >PRACTICAL</td>
<td rowspan="2"  align="center" class="marksheet_text_score" >M.P.</td>
<td rowspan="2"  align="center" class="marksheet_text_score" >TOTAL</td>
<td rowspan="4"  align="left" valign="top" width="13%" class="marksheet_text_score12" >DIST. 80% 1ST.DIV.60% 2ND DIV.45% 3RD DIV.30%</td>
<td rowspan="4"  align="center"  width="1%"  class="marksheet_text_score" >DIVISION</td>
<td rowspan="4"  align="center" class="marksheet_text_score" >DISTINCTION<br />
80% &amp; above</td>
</tr>

<!-- Third row -->

<tr>
<td height="24" align="center" class="marksheet_text_score" >PAPER I </td>
<td align="center" class="marksheet_text_score" >PAPER II </td>
<td align="center" class="marksheet_text_score" >PAPER I </td>
<td align="center" class="marksheet_text_score"  >PAPER II </td>
</tr>

  <tr>
  <td height="25" align="center" class="marksheet_text_score" >FULL MARKS </td>
  <td align="center" class="marksheet_text_score" >100</td>
  <td align="center" class="marksheet_text_score" >100</td>
  <td align="center" class="marksheet_text_score" >100</td>
  <td align="center" class="marksheet_text_score" >100</td>
  <td align="center" class="marksheet_text_score" >100</td>
  <td align="center" class="marksheet_text_score" >500</td>
  </tr>
  <tr>
    <td height="24"  align="center" class="marksheet_text_score" >PASS MARKS </td>
    <td align="center" class="marksheet_text_score" >30</td>
    <td align="center" class="marksheet_text_score" >30</td>
    <td align="center" class="marksheet_text_score" >30</td>
    <td align="center" class="marksheet_text_score" >30</td>
	<td align="center" class="marksheet_text_score" >30</td>
    <td align="center" class="marksheet_text_score" >150</td>
  </tr>
  <tr>
    <td  align="center" class="marksheet_text_score" height="28"  >MARKS OBTAINED </td>
    <td align="center" class="marksheet_text_score" ><?=$sp_tfirst?></td>
    <td align="center" class="marksheet_text_score" ><?=$sp_tsecond?></td>
    <td align="center" class="marksheet_text_score" ><?=$sp_pfirst?></td>
    <td align="center" class="marksheet_text_score" ><?=$sp_psecond?></td>
	 <td align="center" class="marksheet_text_score" ><?=$sp_pmp?></td>
    <td align="center" class="marksheet_text_score" >
	<?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
    if($total!="0") { echo $total;}
   ?></td>
    <td colspan="2" align="center">
	<?php
     if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA") 
	 { 
	 
	 if($sp_pfirst!="A")
	 {
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	 
	 }
	 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	if($sp_tfirst!="A" && $sp_pfirst!="A")
	{
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	}
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="" && $sp_psecond!="A")
	{
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	}
	
		
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
		
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	
	}
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
    }
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
   }
 
 
	}
  
    }
	    
  ?></td>
    <td align="center" class="marksheet_text_score" >
	<?php
    if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA")
	  {
	  
	  if($sp_pfirst!="A")
	  {
	 if($division>="80") {echo "DISTINCTION";} 
	  }
	  
	  } 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR")
	  {
	  
	  if($sp_tfirst!="A" && $sp_pfirst!="A")
      {
	  if($division>="80") {echo "DISTINCTION";} 
	  }
	  
	  } 
     elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	 {
	  
	  if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A")
	 {
	  
	  if($division>="80") {echo "DISTINCTION";}
	 
     }
	 	   
	 }
	
	elseif($sp_classyear=="7TH YEAR")
	{
	 
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
	}
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	
	
	}
	    
  ?></td>
  </tr>
</table>
</td>
  </tr>
  <tr>
    <td align="right" valign="top"><img src="images/sign.jpg" alt="sign" border="0" /></td>
  </tr>
</table>
</td>
  </tr>
</table>



<?php 
 }
 elseif($sp_classyear=="8TH YEAR")
 {
?>
<table width="790" border="0" cellspacing="0" cellpadding="0" align="center" class="marksheet_border">
  <tr><td align="left" valign="top"><img src="images/marksheet_header.jpg" alt="img" border="0" /></td></tr>
  <tr>
    <td align="left" valign="top" class="marksheet_background">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	
	<tr>
	<td align="left" valign="top">
	<table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="65%" align="left" valign="top" class="marksheet_text_decoration">Sri / Smt &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_sname;?>&nbsp;&nbsp;  &nbsp;</td>
    <td align="left" valign="top" class="marksheet_text_decoration" >&nbsp; Roll No  &nbsp;&nbsp;&nbsp;<b><?php echo $sp_roll; ?></b></td>
  </tr>
  <tr>
    <td align="left" valign="top" colspan="2" >
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="51%" align="left" valign="top" class="marksheet_text_decoration" >appearing in the &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_classyear;?>&nbsp;&nbsp;&nbsp;</td>
    <td width="49%" align="left" valign="top" class="marksheet_text_decoration" >Examination in the Stream of  &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_subject; ?></td>
  </tr>
</table></td>
  </tr>
  
 <tr>
    <td align="left" valign="top" class="marksheet_text_decoration" colspan="2"  >from (Name of the Centre)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_dist;?>,&nbsp;&nbsp;<?php echo $sp_place; ?></td>
   </tr>
  
</table>
	</td>
	</tr>
	
	
	<tr>
    <td align="left" valign="top" class="marksheet_text_decoration">held in the year &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $sp_year;?></td>
  </tr>
  
  <tr>
    <td align="left" valign="top" class="marksheet_text_decoration">scored the following marks. </td>
  </tr>
  
  <tr>
    <td align="left" valign="top">
	<table width="100%" border="1" cellpadding="0" cellspacing="0" align="center"  >
<!-- First row -->
<tr>
<td rowspan="3" align="left" width="17%">&nbsp;</td>
</tr>

<!-- Second row -->

<tr>
<td colspan="2" align="center" class="marksheet_text_score" >PRACTICAL</td>
<td rowspan="2"  align="center" class="marksheet_text_score" >M.P</td>
<td rowspan="2"  align="center" class="marksheet_text_score" >TOTAL</td>
<td rowspan="4"  align="left" valign="top" width="11%" class="marksheet_text_score12" >DIST. 80% 1ST.DIV.60% 2ND.DIV.45% 2ND.DIV.30%</td>
<td rowspan="4"  align="center"  width="1%"  class="marksheet_text_score" >DIVISION</td>
<td rowspan="4"  align="center" class="marksheet_text_score" >DISTINCTION<br />
80% &amp; above</td>
</tr>

<!-- Third row -->

<tr>
<td align="center" class="marksheet_text_score" >PAPER I </td>
<td align="center" class="marksheet_text_score"  >PAPER II </td>
</tr>

  <tr>
  <td height="26" align="center" class="marksheet_text_score" >FULL MARKS </td>
  <td align="center" class="marksheet_text_score" ><?=$sp_practical1?></td>
  <td align="center" class="marksheet_text_score" ><?=$sp_practical2?></td>
  <td align="center" class="marksheet_text_score" ><?=$sp_practical3?></td>
  <td align="center" class="marksheet_text_score" >
   <?php 
    $string=($sp_practical1+$sp_practical2+$sp_practical3);
    $total = preg_replace("/[^0-9]/","", $string); 
    if($total!="0") { echo $total;}
   ?></td>
  </tr>
  <tr>
    <td height="26"  align="center" class="marksheet_text_score" >PASS MARKS </td>
    <td align="center" class="marksheet_text_score" ><?php if($sp_practical1=="100") { echo "30";} elseif($sp_practical1=="200") { echo "60";} ?></td>
    <td align="center" class="marksheet_text_score" ><?php if($sp_practical2=="100") { echo "30";} elseif($sp_practical2=="200") { echo "60";} ?></td>
	<td align="center" class="marksheet_text_score" ><?php if($sp_practical3=="100") { echo "30";} elseif($sp_practical3=="200") { echo "60";} ?></td>
    <td align="center" class="marksheet_text_score" ><?php  if($sp_practical1=="100" && $sp_practical2=="100" && $sp_practical3=="200" ) {echo "120";} elseif($sp_practical1=="200" && $sp_practical2=="200" && $sp_practical3=="100") { echo "150";}?></td>
  </tr>
  <tr>
    <td  align="center" class="marksheet_text_score" height="30" >MARKS OBTAINED </td>
    <td align="center" class="marksheet_text_score" ><?=$sp_pfirst?></td>
    <td align="center" class="marksheet_text_score" ><?=$sp_psecond?></td>
	 <td align="center" class="marksheet_text_score" ><?=$sp_pmp?></td>
    <td align="center" class="marksheet_text_score" >
	<?php 
    $string=($sp_tfirst+$sp_tsecond+$sp_pfirst+$sp_psecond+$sp_pmp);
    $total = preg_replace("/[^0-9]/","", $string); 
    if($total!="0") { echo $total;}
    ?>
    </td>
    <td colspan="2" align="center">
	 <?php
     if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA") 
	 { 
	 
	 if($sp_pfirst!="A")
	 {
	
	  $division=(($total/100)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	 { echo "FIRST" ;} 
	 
	 }
	 
	
	 }
	 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR") 
	{ 
	
	if($sp_tfirst!="A" && $sp_pfirst!="A")
	{
	
	$division=(($total/200)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	}
	
	}
  
    elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	{ 
	
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A")
	{
	
	$division=(($total/400)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60")
	{ echo "FIRST" ;} 
	
	}
	
		
	}
	
	elseif($sp_classyear=="7TH YEAR")
	{ 
		
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$division=(($total/500)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
	
	}
	 
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{ 
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
    }
 

    }
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
 $division=(($total/$fullmarks)*100); if($division>="30" && $division<"45") {echo "THIRD";} elseif($division>="45" && $division<"60"){ echo "SECOND";} elseif($division>="60"){ echo "FIRST" ;} 
 
   }
 
 
	}
  
    }
	    
  ?>
    </td>
    <td align="center" class="marksheet_text_score" >
	<?php
    if($sp_classyear=="ADYA" || $sp_classyear=="MADHYA")
	  {
	  
	  if($sp_pfirst!="A")
	  {
	 if($division>="80") {echo "DISTINCTION";} 
	  }
	  
	  } 
    elseif($sp_classyear=="PURNA" || $sp_classyear=="1ST YEAR" || $sp_classyear=="2ND YEAR" || $sp_classyear=="3RD YEAR" || $sp_classyear=="4TH YEAR")
	  {
	  
	  if($sp_tfirst!="A" && $sp_pfirst!="A")
      {
	  if($division>="80") {echo "DISTINCTION";} 
	  }
	  
	  } 
     elseif($sp_classyear=="5TH YEAR" || $sp_classyear=="6TH YEAR") 
	 {
	  
	  if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A")
	 {
	  
	  if($division>="80") {echo "DISTINCTION";}
	 
     }
	 	   
	 }
	
	elseif($sp_classyear=="7TH YEAR")
	{
	 
	if($sp_tfirst!="A" && $sp_tsecond!="A" && $sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	if($division>="80") {echo "DISTINCTION";} 
	}
	
	}
	
	elseif($sp_classyear=="8TH YEAR")
	{
	
	if($sp_practical1=="200"  &&  $sp_practical2=="200"  &&  $sp_practical3=="100")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";} 
	
	}
	
    }
	
	elseif($sp_practical1=="100"  &&  $sp_practical2=="100"  &&  $sp_practical3=="200")
	{
	
	if($sp_pfirst!="A" && $sp_psecond!="A" && $sp_pmp!="A")
	{
	
	$fullmarks=($sp_practical1+$sp_practical2+$sp_practical3);
	$division=(($total/$fullmarks)*100); 
	if($division>="80") {echo "DISTINCTION";}
	
	}
	
	
	}
	
	
	}
	    
  ?>
  </td>
  </tr>
</table>
</td>
  </tr>
  <tr>
    <td align="right" valign="top"><img src="images/sign.jpg" alt="sign" border="0" /></td>
  </tr>
</table>
</td>
  </tr>
</table>

<?php 

} 

?>

</body>
</html>
