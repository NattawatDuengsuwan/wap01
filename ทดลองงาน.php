 <!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Product Form</title>
</head>
<body>
<form action="insert.php" method="post" enctype="multipart/form-data">
    <p>Product ID :
        <input name="text_id" type="text" id="text_id" />
    </p>
    <p>Product Name :
        <input name="text_name" type="text" id="text_name" />
    </p>
    <p>Product Type :
        <select name="sel_type" id="sel_type">
            <option value="หนังสือ">หนังสือ</option>
            <option value="หนังสือการ์ตูน">หนังสือการ์ตูน</option>
            <option value="แม็กซะ">แม็กซะ</option>
        </select>
    </p>
    <p>Product Price :
        <input name="text_price" type="text" id="text_price" />
    </p>
    <p>Product Amount :
        <input name="text_amount" type="text" id="text_amount" />
    </p>
    <p>Product Detail :
        <textarea name="text_area"></textarea>
    </p>
    <p>Product Picture :
        <input name="file_pic" type="file" id="file_pic" />
    </p>
    <p>
        <input type="submit" name="Submit" value="Submit" />
    </p>
</form>
</body>
</html>