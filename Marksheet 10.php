<html>
<head>
<title>
marksheet
</title>
</head>
<body>
<?php
$totalno = 200;
$tot1 = 100;
$tot2 = 50;
$tot3 = 85;
$tot4 = 15;
$tot5 = 570;
$tot6 = 30;



$ur = $_POST['urdu'];
$urd = $_POST['urdu1'];
$ursum = $ur + $urd;
$totalur = 200;
$perur =($ursum/ $totalur)*100;

$eng = $_POST['english'];
$eng1 = $_POST['english1'];
$engsum = $eng + $eng1;
$totaleng = 200;
$pereng =($engsum/ $totaleng)*100;

$isl = $_POST['islamic'];
$isl1 = $_POST['islamic1'];
$islsum = $isl + $isl1;
$totalisl = 100;
$perisl =($islsum/ $totalisl)*100;

$pak = $_POST['pakistan'];
$pak1 = $_POST['pakistan1'];
$paksum = $pak + $pak1;
$totalpak = 100;
$perpak =($paksum / $totalpak)*100;

$chem = $_POST['chemistry'];
$prac = $_POST['practical'];
$chem1 = $_POST['chemistry1'];
$prac1 = $_POST['practical1'];
$chemsum = $chem + $chem1;
$totalchem = 170;

$pracsum = $prac + $prac1;
$totalprac = 30;




$totalper = ($chemsum + $pracsum) / ($totalchem+$totalprac)*100 ;



$phy = $_POST['physics'];
$prac2 = $_POST['practical2'];
$phy1 = $_POST['physics1'];
$prac3 = $_POST['practical3'];
$physum = $phy + $phy1;
$totalphy = 170;

$prac2sum = $prac2 + $prac3;
$totalprac = 30;

$totaper =($physum + $prac2sum)/ ($totalphy + $totalprac)*100;


$math = $_POST['mathematics'];
$math1 = $_POST['mathematics1'];
$mathsum = $math + $math1;
$totalmath = 200;
$permath =($mathsum/ $totalmath)*100;

$total5= $tot1 +$tot1 + $tot1+ $tot2 + $tot2+ $tot3  + $tot3 + $tot4 + $tot4 ;
$total6= $tot1 +$tot1 + $tot1+ $tot2 + $tot2+ $tot3  + $tot3 + $tot4 + $tot4 ;

$obtain= $ursum + $engsum + $islsum + $paksum + $chemsum + $physum + $mathsum + $pracsum + $prac2sum;

$totalmark = $totalur + $totaleng +$totalisl + $totalpak + $totalchem + $totalphy + $totalmath + $totalprac + $totalprac ;

$gain = $ur + $eng + $isl + $pak + $chem + $phy + $math + $prac + $prac2;
$prr = $prac + $prac2;

$gain2 = $urd + $eng1 + $isl1 + $pak1 + $chem1 + $phy1 + $math1 + $prac1 + $prac3;
$prrr = $prac1 + $prac3;

$overall = $obtain/ $totalmark *(100);

?>
<div style= " height:500px; background-color:green; border:3px solid black; padding 24px 50px 75px; 100px"><img src= "image/cb-logo.png "width="130px" height="100px" style="float>
<form method = "post" action = "marksheet.php"><br /><br />
Urdu l <input type = "text" name="urdu" value="<?php echo $ur; ?>">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Urdu ll <input type = "text" name="urdu1" value="<?php echo $urd; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
English <input type = "text" name="english" value="<?php echo $eng; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
English1 <input type = "text" name="english1" value="<?php echo $eng1; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <br /><br /> <br /> <br />
Islamic <input type = "text" name="islamic" value="<?php echo $isl; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Islamic1 <input type = "text" name="islamic1" value="<?php echo $isl1; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Pakistan Study <input type = "text" name="pakistan" value="<?php echo $pak; ?>"> &nbsp; &nbsp; &nbsp; &nbsp;
Pakistan Study1 <input type = "text" name="pakistan1" value="<?php echo $pak1; ?>"> <br /> <br /> <br /> <br / >
Chemistry <input type = "text" name="chemistry" value="<?php echo $chem; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Practical <input type = "text" name="practical" value="<?php echo $prac; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Chemistry1 <input type = "text" name="chemistry1" value="<?php echo $chem1; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Practical1 <input type = "text" name="practical1" value="<?php echo $prac1; ?>"> <br /><br /><br /><br />
Physics <input type = "text" name="physics" value="<?php echo $phy; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Practical2 <input type = "text" name="practical2" value="<?php echo $prac2; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Physics1 <input type = "text" name="physics1" value="<?php echo $phy1; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Practical3 <input type = "text" name="practical3" value="<?php echo $prac3; ?>"><br /><br /><br /><br />
Mathematics <input type = "text" name="mathematics" value="<?php echo $math; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
Mathematics1 <input type = "text" name="mathematics1" value="<?php echo $math1; ?>"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;


<input type="submit" value="send">
</form>
</style>
</div>
<br /><br />
<table width="1200px" border="2px" height="300" >
<tr>
<th rowspan="3" style="background-color:green">Subject</th>
<th colspan="4" style="background-color:green">Part l Marks</th>
<th colspan="4" style="background-color:green">Part ll Marks</th>
<th colspan="4" style="background-color:green">Combined</th>
<th rowspan="3" style="background-color:green">%</th>
<th rowspan="3" style="background-color:green">Remarks</th>



</tr>

<tr>
<th colspan="2" style="background-color:yellowgreen">Max.</th>
<th colspan="2" style="background-color:yellowgreen">Secured</th>
<th colspan="2" style="background-color:yellowgreen">Max.</th>
<th colspan="2" style="background-color:yellowgreen">Secured</th>
<th colspan="2" style="background-color:yellowgreen">Max.</th>
<th colspan="2" style="background-color:yellowgreen">Secured</th>



</tr>

<tr>
<td style="background-color:yellowgreen">Th.</td>
<td style="background-color:yellowgreen">Pr.</td>
<td style="background-color:yellowgreen">Th.</td>
<td style="background-color:yellowgreen">Pr.</td>
<td style="background-color:yellowgreen">Th.</td>
<td style="background-color:yellowgreen">Pr.</td>
<td style="background-color:yellowgreen">Th.</td>
<td style="background-color:yellowgreen">Pr.</td>
<td style="background-color:yellowgreen">Th.</td>
<td style="background-color:yellowgreen">Pr.</td>
<td style="background-color:yellowgreen">Th.</td>
<td style="background-color:yellowgreen">Pr.</td>

</tr>
<tr>
    <td style="background-color:#C3FDB8">Urdu Normal</td>
<td style="background-color:#C3FDB8"><?php echo $tot1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $ur; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $tot1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $urd; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $totalur; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $ursum; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $perur; ?></td>
<td>
<?php
if($ur < 32 ){
echo "Fail";
}
elseif($urd <32){
echo "Fail";
}
else {
echo "Pass";
}
?>
</td>
</tr>

<tr>
<td style="background-color:#C3FDB8">English Normal</td>
<td style="background-color:#C3FDB8"><?php echo $tot1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $eng; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $tot1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $eng1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $totaleng; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $engsum; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $pereng; ?></td>
<td>
<?php
if($eng < 32 ){
echo "Fail";
}
elseif($eng1 < 32){
echo "Fail";
}
else {
echo "Pass";
}
?>
</td>
</tr>

<tr>
    <td style="background-color:#C3FDB8">Islamic Studies</td>
<td style="background-color:#C3FDB8"><?php echo $tot2; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $isl; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $tot2; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $isl1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $totalisl; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $islsum; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $perisl; ?></td>
<td>
<?php
if($isl < 32 ){
echo "Fail";
}
elseif($isl1 <32){
echo "Fail";
}
else {
echo "Pass";
}
?>

</td>
</tr>

<tr>
    <td style="background-color:#C3FDB8">Pakistan Studies</td>
<td style="background-color:#C3FDB8"><?php echo $tot2; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $pak; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $tot2; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $pak1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $totalpak; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $paksum; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $perpak; ?></td>
<td>
<?php
if($pak < 25 ){
echo "Fail";
}
elseif($pak1 <25){
echo "Fail";
}
else {
echo "Pass";
}
?>

</td>

</tr>

<tr>
    <td style="background-color:#C3FDB8">Chemistry</td>
<td style="background-color:#C3FDB8"><?php echo $tot3; ?></td>
<td style="background-color:#C3FDB8"><?php echo $tot4; ?></td>
<td style="background-color:#C3FDB8"><?php echo $chem; ?></td>
<td style="background-color:#C3FDB8"><?php echo $prac; ?></td>
<td style="background-color:#C3FDB8"><?php echo $tot3; ?></td>
<td style="background-color:#C3FDB8"><?php echo $tot4; ?></td>
<td style="background-color:#C3FDB8"><?php echo $chem1; ?></td>
<td style="background-color:#C3FDB8"><?php echo $prac1; ?></td>
<td style="background-color:#C3FDB8"><?php echo $totalchem; ?></td>
<td style="background-color:#C3FDB8"><?php echo $totalprac; ?></td>
<td style="background-color:#C3FDB8"><?php echo $chemsum; ?></td>
<td style="background-color:#C3FDB8"><?php echo $pracsum; ?></td>
<td style="background-color:#C3FDB8"><?php echo $totalper; ?></td>

<td><?php
if($chem < 32 ){
echo "Fail";
}
elseif($prac <6){
echo "Fail";
}

elseif($chem1 <32){
echo "Fail";
}

elseif($prac1 <6){
echo "Fail";
}
else {
echo "Pass";
}


?>
</td>

</tr>

<tr>
    <td style="background-color:#C3FDB8">Physics</td>
<td style="background-color:#C3FDB8"><?php echo $tot3; ?></td>
<td style="background-color:#C3FDB8"><?php echo $tot4; ?></td>
<td style="background-color:#C3FDB8"><?php echo $phy; ?></td>
<td style="background-color:#C3FDB8"><?php echo $prac2; ?></td>
<td style="background-color:#C3FDB8"><?php echo $tot3; ?></td>
<td style="background-color:#C3FDB8"><?php echo $tot4; ?></td>
<td style="background-color:#C3FDB8"><?php echo $phy1; ?></td>
<td style="background-color:#C3FDB8"><?php echo $prac3; ?></td>
<td style="background-color:#C3FDB8"><?php echo $totalphy; ?></td>
<td style="background-color:#C3FDB8"><?php echo $totalprac; ?></td>
<td style="background-color:#C3FDB8"><?php echo $physum; ?></td>
<td style="background-color:#C3FDB8"><?php echo $prac2sum; ?></td>
<td style="background-color:#C3FDB8"><?php echo $totaper; ?></td>

<td>
<?php
if($phy < 32 ){
echo "Fail";
}
elseif($prac2 < 6 ){
echo "Fail";
}
elseif($phy1 <32){
echo "Fail";
}
elseif($prac3 < 6 ){
echo "Fail";
}
else {
echo "Pass";
}
?>
</td>
</tr>


<tr>
    <td style="background-color:#C3FDB8">Mathematics</td>
<td style="background-color:#C3FDB8"><?php echo $tot1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $math; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $tot1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $math1; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $totalmath; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $mathsum; ?></td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8"><?php echo $permath; ?></td>
<td>
<?php
if($math < 32 ){
echo "Fail";
}
elseif($math1 <32){
echo "Fail";
}
else {
echo "Pass";
}
?>
</td>
</tr>

<tr>
    <td style="background-color:#C3FDB8"><center>Total</center></td>
<td style="background-color:#C3FDB8"><center><?php echo $total5; ?></center></td>
<td style="background-color:#C3FDB8"><center><?php echo $tot6; ?></center></td>
<td style="background-color:#C3FDB8"><center><?php echo $gain; ?></center></td>
<td style="background-color:#C3FDB8"><center><?php echo $prr; ?></center></td>
<td style="background-color:#C3FDB8"><?php echo $total6; ?></td>
<td style="background-color:#C3FDB8"><?php echo $tot6; ?></td>
<td style="background-color:#C3FDB8"><center><?php echo $gain2; ?></center></td>
<td style="background-color:#C3FDB8"><center><?php echo $prrr; ?></center></td>
<td style="background-color:#C3FDB8" colspan="2"><center><?php echo $totalmark; ?></center></td>

<td  style="background-color:#C3FDB8" colspan="2"><center><?php echo $obtain; ?></center></td>

<td style="background-color:#C3FDB8"><?php echo $overall; ?></td>


<td>
<?php
if($perur < 32){
echo "Fail";
}
elseif($pereng < 32){
echo "Fail";
}

elseif($perisl <32){
echo "Fail";
}

elseif($perpak < 32){
echo "Fail";
}

elseif($totalper < 32){
echo "Fail";
}

elseif($totaper < 32){
echo "Fail";
}

elseif($permath < 32){
echo "Fail";
}

elseif($overall > 80)
{
echo "A+";
}

elseif($overall > 70)
{
echo "A";
}

elseif($overall > 60)
{
echo "B";
}
elseif($overall > 50)
{
echo "C";
}
elseif($overall > 40)
{
echo "D";
}
elseif($overall < 40)
{
echo "Fail";
}
?>
</td>

</tr>
<tr>
   





<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td style="background-color:#C3FDB8">--</td>
<td>--</td>

</tr>
<tr>
    <td style="background-color:#C3FDB8"><center>In Words</center></td>
<td colspan="14">--</td>

</tr>
</body>
</html>