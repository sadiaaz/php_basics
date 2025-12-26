<?php
$inserttable =$_POST['insert'];
$start =$_POST['starts'];
$end =$_POST['last'];
?>

<form method="post" action="inserttable.php"> 
INSERT THE NUMBER<input type="number" name="insert"><br />
WRITE STARTER NUMBER<input type="number" name="starts"><br />
WRITE END NUMBER<input type="number" name="last"><br />

<input type="submit" value="GET YOUR TABLE"/>
</form>

<?php
for ($a = $start; $a <=$end; $a++)
	{
		echo "$inserttable X ".$a." = " .$a*$inserttable."<br />";
	
	} 
?>




