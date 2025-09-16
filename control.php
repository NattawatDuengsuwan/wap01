<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1250" />
<title>Untitled Document</title>
</head>

<body>
<?php
	$a =$_POST['textfield'];
	$b =$_POST['textfield2'];
	$c =$_POST['textfield3'];
	$total =$a+$b+$c ;
	if ($total >=80)
	{
	 echo $total."Your grade is A";
	}
	elseif ($total >=70)
	{
	 echo $total."Your grade is B";
	}
	elseif ($total >=60)
	{
	 echo $total."Your grade is C";
	}
	elseif ($total >=50)
	{
	echo $total."Your grade is D";
	}
	else
	echo $total."Your grade is F";
?>
</body>

</html>
