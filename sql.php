<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1250" />
<title>Untitled Document</title>
</head>

<body>
<form action="sql2.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
  Product ID :
  <label>
  <input name="text_id" type="text" id="text_id" />
  </label>
  <p>
    ProductName :
    <label>
    <input name="text_name" type="text" id="text_name" />
    </label>
  </p>
  <p>ProductType :  
    <label>
    <select name="sel_type" id="sel_type">
      <option value="หนังสือ1">หนังสือนิยาย</option>
      <option value="หนังสือ2">หนังสือการ์ตูน</option>
      <option value="หนังสือ3">มังงะ</option>
    </select>
    </label>
  </p>
  <p>ProductPrice : 
    <label>
    <input name="text_price" type="text" id="text_price" />
    </label>
  </p>
  <p>ProductAmount : 
    <label>
    <input name="text_amount" type="text" id="text_amount" />
    </label>
  </p>
  <p>ProductDetai : 
    <label>
    <textarea name="textarea"></textarea>
    </label>
  </p>
  <p>ProductPicture :
    <label>
    <input name="file_pic" type="file" id="file_pic" />
    </label>
</p>
  <p>
    <label>
    <input type="submit" name="Submit" value="Submit" />
    </label>
  </p>
</form>
</body>
</html>
