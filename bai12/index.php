<?php
/* Biến toàn cục và biến cục bộ
Biến tòa cục: dùng toàn bộ chương trình, khai báo bên ngoài và sử dụng ở bất kỳ đâu
biến cục bộ: dùng trong 1 hàm hoặc 1 khối lệnh cụ thể.


*/
$name = ' phạm ngọc hậu';
function username(){
    global $name;
    echo $name;
}
username();


function username(){
    global $name;
    echo $name;
}
username();

?>