<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>ผลลัพธ์</title>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    td, th {
        border: 1px solid #999;
        padding: 6px;
        text-align: center;
    }
</style>
</head>

<body>
<?php
$base = isset($_POST['base']) ? (int)$_POST['base'] : 0;
$multiplier = isset($_POST['multiplier']) ? (int)$_POST['multiplier'] : 0;
$answer = isset($_POST['answer']) ? (int)$_POST['answer'] : 0;

$correct = $base * $multiplier;

echo "<h2>ผลการตรวจคำตอบ</h2>";
echo "$base x $multiplier = $correct<br />";
if ($answer == $correct) {
    echo "<span style='color:green;'>✔️ คำตอบถูกต้อง!</span><br />";
} else {
    echo "<span style='color:red;'>❌ คำตอบผิด</span><br />";
}

echo "<hr />";
echo "<h3>ตารางสูตรคูณแม่ 2 ถึง 12 </h3>";

echo "<table>";

echo "<tr>";
for ($i = 2; $i <= 12; $i++) {
    echo "<th>แม่ $i</th>";
}
echo "</tr>";


for ($j = 1; $j <= 12; $j++) {
    echo "<tr>";
    for ($i = 2; $i <= 12; $i++) {
        echo "<td>$i x $j = " . ($i * $j) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>
</body>
</html>
