<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1250" />
<title>Untitled Document</title>
</head>

<body>
 <?php
 	$a = $_POST['text_id'];
	$b = $_POST['text_name'];
	$c = $_POST['sel_type'];
	$d = $_POST['text_price'];
	$e = $_POST['text_amount'];
	$f = $_POST['textarea'];
	$g = $_FILES['file_pic']["name"];
	copy($_FILES['file_pic']["tmp_name"],"img/".$_FILES['file_pic']["name"]);
	$connect = mysqli_connect('127.0.0.1','root','','shop');
	 if (!$connect) {die ("Connect failed: ".mysqli_connect_error()) ;}
	 $sql = "insert into  product (pro_id,pro_name,pro_type,pro_price,pro_amoung,pro_detail,pro_pic) values('$a','$b','$c','$d','$e','$f','$g')";
	$query = mysqli_query($connect,$sql) ;
	if($query)
	{ echo"Insert Data OK ";}
	else
	{ echo "Insert Data Fail " ;}
 ?>
</body>
</html>
