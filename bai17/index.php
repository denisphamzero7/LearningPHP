<?php
/* 
array_unshift($array,$value): thêm phần tử đầu của mảng
array_shift($array): xóa phần tử đầu của mảng
array_filter($array,"callback"): Lọc dữ liệu theo điều kiện cụ thể
array_unique($array): Lọc ra các phần tử trùng lặp
array_merge($arr1,$arr2): Nối 2 mảng lại với nhau
explode($delimiter,$tring): Tắch chuỗi thành mảng
implode($delimiter,$array): Gộp mảng thành chuỗi
*/
//  $hieu = [1,2,3,4,5,6,7,8,9];
//  array_unshift($hieu,3);
//  array_shift($hieu);
//  var_dump($hieu);
//  foreach($hieu as $item){
//     echo $item,' ';
//  }
//  // đọc mảng nhanh hơn
//  echo '<pre>';
//  print_r($hieu);
// echo '</pre>';
// lọc các phần tử
// $number = [1,2,3,4,5,6,3,7];
// $result =array_filter($number,function($number){
//     return $number%2== 0;
// });

// lọc các phần tử trùng lặp
// $number = [1,2,3,4,5,6,3,7];
// $hau =['nodejs','php'];
// // Nối 2 mảng lại với nhau
// $result = array_merge($number,$hau);

// lọc các phần tử trùng lặp
// $result =array_unique($number);

// tách chuỗi thành mảng
$mang =" Học php, hay lắm";
$man1 = explode(',',$mang);
// gộp chuổi thành mảng
$man0= ['Học','đi','người'];
$chuo_moi = implode(' ',$man0);
 echo '<pre>';
 print_r($chuo_moi);
echo '</pre>';




?>