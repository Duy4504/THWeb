<?php
// Hàm giúp lấy giá trị từ $_GET hoặc $_POST một cách an toàn
function getIndex($index, $default = "")
{
    if (isset($_GET[$index])) {
        return $_GET[$index]; // Trả về giá trị nếu tồn tại trong $_GET
    }
    return $default; // Nếu không tồn tại, trả về giá trị mặc định
}

// Lấy giá trị 'id' từ URL
$id = getIndex('id');

// Kiểm tra xem giá trị 'id' có hợp lệ không
if ($id != "") {
    echo "ID nhận được là: " . htmlspecialchars($id); // In ra ID nhận được
} else {
    echo "Không có ID trong URL!"; // Nếu không có 'id', thông báo lỗi
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab5_3/2</title>
</head>
<body>
    <p><a href="1.php">Quay lại trang chọn sản phẩm</a></p>
</body>
</html>
