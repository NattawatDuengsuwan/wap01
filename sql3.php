<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1250" />
<title>Untitled Document</title>
</head>

<body>

<table width="505" border="1">
  <tr>
    <th width="41" scope="col">Edit</th>
    <th width="34" scope="col">Del</th>
    <th width="28" scope="col">ID</th>
    <th width="40" scope="col">Name</th>
    <th width="41" scope="col">Type</th>
    <th width="52" scope="col">Price</th>
    <th width="57" scope="col">Amount</th>
    <th width="81" scope="col">Pictare</th>
    <th width="73" scope="col">Detail</th>
  </tr>

<?php
	include "connect.php" ;
	$sql = "select * from product";
  $query = mysqli_query($connect,$sql);
	while ($rs = mysqli_fetch_assoc($query)) 
  {
    $a = $rs['pro_id'];
	?>
  
  <tr>
    <td><a href="edit.php?id=<?php echo $a ; ?>">edit </a></td>
    <td></td>
    <td><?php echo $rs ['pro_id'];?></td>
    <td><?php echo $rs ['pro_name']; ?></td>
    <td><?php echo $rs ['pro_type']; ?></td>
    <td><?php echo $rs ['pro_price']; ?></td>
    <td><?php echo $rs ['pro_amoung']; ?></td>
    <td><?php echo $rs ['pro_detail']; ?></td>
    <td><?php echo $rs ['pro_pic']; ?></td>
    
    <?php } ?>
  </tr>
</table>
</body>
</html>
