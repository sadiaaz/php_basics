<?php
$alpha =$_POST['texthere']
?>

<form method="post" action="switchuser.php">
Type Your Small Alphabet here<input type="text" name="texthere"/><br />
<input type="submit" value="your text" /><br />
</form>
<h3>RESULT</h3>

<?php
switch($alpha)
{
	case 'a':
	case 'A':
	echo "A for Apple";
	break;
	
	case 'b':
	case 'B':
	echo "B for Ball";
	break;
	
	
	case 'c':
	case 'C':
	echo "CAT";
	break;
	
	case 'd':
	case 'D':
	echo "DOG";
	break;
	
	case 'e':
	case 'E':
	echo "ELEPHANT";
	break;
	
	case 'f':
	case 'F':
	echo "FISH";
	break;
	
	case 'g':
	case 'G':
	echo "Giraff";
	break;
	
	case 'h':
	case 'H':
	echo "Hen";
	break;
	
	case 'i':
	case 'I':
	echo "iglo";
	break;
	
	case 'j':
	case 'J':
	echo " Jelly FISH";
	break;
	
	case 'k':
	case 'K':
	echo "King";
	break;
	
	case 'l':
	case 'L':
	echo "Little star";
	break;
	
	case 'm':
	case 'M':
	echo "Monkey";
	break;
	
	case 'n':
	case 'N':
	echo "North";
	break;
	
	case 'o':
	case 'O':
	echo "OPERA";
	break;
	
	case 'p':
	case 'P':
	echo "Para";
	break;
	
	case 'q':
	case 'Q':
	echo "Quora";
	break;
	
	case 'r':
	case 'R':
	echo "royal";
	break;
	
	case 's':
	case 'S':
	echo "sum";
	break;
	
	case 't':
	case 'T':
	echo "FISH";
	break;
	
	case 'u':
	case 'U':
	echo "undone";
	break;
	
	case 'v':
	case 'V':
	echo "verify";
	break;
	
	case 'w':
	case 'W':
	echo "wall";
	break;
	
	case 'x':
	case 'X':
	echo " xampp FISH";
	break;
	
	case 'y':
	case 'Y':
	echo "Yellow";
	break;
	
	case 'z':
	case 'Z':
	echo "zofishan";
	break;
	break;
	default:
	echo "Try another number";
}
?>



