<?php
$num = $_POST['no'];
?>
<form method="POST" action="usertable.php">
Enter a number:
<input type="text" name="no">
<input type="Submit" value="Get Multiplication Table">

</form>
<?php

for ($a =1; $a<=10; $a++)
	{
		echo "$num X ".$a." = " .$a*$num ."<br />";
	}
?>