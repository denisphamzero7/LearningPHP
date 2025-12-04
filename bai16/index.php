<?php
/* 
Các hàm xử lý mảng.
// count(): đếm số lượng phần tử trong mảng
// in_array($value, $array): Kiểm tra xem value có tồn tại trong array không
// array_key($array): Lấy ra các key của array đay
// array_value($array): Lấy ra các value của array
// sort($array): Sắp xếp tăng dần
// rsort($array): sắp xếp giảm dần
// array_push($array,$value): đẩy value cuối vào mảng
// array_pop($array,$value): xóa value cuối trong mảng

*/
// count()
// $arr = ['PHP','MYSQL','VUJS','REACT','NODEJS'];

// echo count($arr);
// // in_array()
// echo in_array('REACT',$arr);// TRẢ VỀ TRUE OR FALSE

// // array_key()
// $keys= array_keys($arr);

// foreach($keys as $item){
//     echo $item;
// }
// $value = array_values($arr);
// foreach($value as $item){
//     echo $item,' ';
// }
// dùng mảng không echo

// sort ($arr)
$hau = [5,4,3,6,1,2,8,9];
sort($hau);
foreach($hau as $item){
    echo $item;
    echo '<br>';
}

// rsort($arr)
$hau = [5,4,3,6,1,2,8,9];
rsort($hau);
foreach($hau as $item){
    echo $item;
    echo '<br>';
}

// array_push($arr,$value)
// $mang1 =['php','nodejs'];
// array_push($mang1,'vuejs');

// foreach($mang1 as $item){
//     echo $item;
//     echo "<br>";
// }
// array_pop($arr,$value)

$mang1 =['php','nodejs'];
array_pop($mang1);

foreach($mang1 as $item){
    echo $item;
    echo "<br>";
}
?>