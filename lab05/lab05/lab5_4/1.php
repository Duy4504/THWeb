<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Lab5_3/1</title>
    <style>
        fieldset { width: 50%; margin: 100px auto; }
    </style>
</head>
<body>
<?php
// Tạo mảng sản phẩm
$arr = array();
$r = array("id" => 1, "name" => "Product1");
$arr[] = $r;
$r = array("id" => 2, "name" => "Product2");
$arr[] = $r;
$r = array("id" => 3, "name" => "Product3");
$arr[] = $r;
$r = array("id" => 4, "name" => "Product4");
$arr[] = $r;
?>

<fieldset>
    <legend>Chọn sản phẩm</legend>
    <!-- Tạo các liên kết để chuyển hướng tới 2.php với tham số id -->
    <?php
    foreach ($arr as $item) {
        echo '<a href="2.php?id=' . $item['id'] . '">' . $item['name'] . '</a><br>';
    }
    ?>
</fieldset>

</body>
</html>
