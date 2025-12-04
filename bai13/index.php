<?php
/* hàm isset() và empty()
Hàm isset() để kiểm tra xem 1 biến có tồn taik hay không. Trả về kết quả true hoặc false
Hàm empty() kiểm tra biến đó có rỗng không. nếu true thì biến a rỗng




*/
$a =9;
var_dump(empty($a));
if(empty($a)){
    echo 'biến a rỗng';
}else{
    echo' biến a không rỗng';
}
var_dump(isset($a));

?>