<?php
// รับค่าจาก form
$a = $_POST['text_id'];
$b = $_POST['text_name'];
$c = $_POST['sel_type'];
$d = $_POST['text_price'];
$e = $_POST['text_amount'];
$f = $_POST['text_area'];

// จัดการอัปโหลดไฟล์
$g = $_FILES['file_pic']['name'];
$tmp_name = $_FILES['file_pic']['tmp_name'];
$upload_dir = "uploads/"; 
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}
move_uploaded_file($tmp_name, $upload_dir.$g);

// เชื่อมต่อฐานข้อมูล
$connect = mysqli_connect("127.0.0.1","root","","shot", 81);
if (!$connect) {
    die("Connect failed: " . mysqli_connect_error());
}

// query insert
$sql = "INSERT INTO product (pro_id, pro_name, pro_type, pro_price, pro_amoung, pro_detail, pro_pic) 
        VALUES ('$a','$b','$c','$d','$e','$f','$g')";

$query = mysqli_query($connect,$sql);

if($query){
    echo "Insert Data OK";
} else {
    echo "Insert Data Fail: " . mysqli_error($connect);
}
?>