
<form method="post" action="complete.php">
no1<input type="number" name="fvalue"/><br />
no2<input type="number" name="svalue"/><br />
<input type="submit" value="+" name="add"/><br />
<input type="submit" value="-" name="min"/><br />
<input type="submit" value="/" name="div" /><br />
<input type="submit" value="*" name="product" /><br />
</form>
<h5>Result</h5>
<?php

if(isset($_POST['add']))
{
$fnum = $_POST['fvalue'];
$snum = $_POST['svalue'];
$result = $fnum + $snum;
echo "ADD".$result;
}
if(isset($_POST['min']))
{
$fnum = $_POST['fvalue'];
$snum = $_POST['svalue'];
$result = $fnum - $snum;
echo "SUBTRACT".$result;
}
if(isset($_POST['product']))
{
$fnum = $_POST['fvalue'];
$snum = $_POST['svalue'];
$result = $fnum * $snum;
echo "PRODUCT".$result;
}
if(isset($_POST['div']))
{
$fnum = $_POST['fvalue'];
$snum = $_POST['svalue'];
$result = $fnum / $snum;
echo "DIVISION".$result;
}

?>