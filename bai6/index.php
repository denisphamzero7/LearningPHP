<?php
// // điều kiện
// $hau =2;
// if($hau>1){
//     echo 'hau lớn hơn';
// }else{
//     echo ' hau nho hơn';
// }
// // switch
// switch ($hau):
//     case 2:
//         echo 'hau =2';
//         break;
//     case 3:
//          echo 'hau = 4';
//          break;
//     default:
//       echo'không biết';
//       break;
// endswitch;
// toán tử 3 ngôi
// $age =16;

// $ketqua = ($age>18)? "đã cưới vợ được rồi": " mày tuổi gì";
// echo $ketqua;

// điều kiện lồng nhau
$so =6;
$docthan = true;
if($so>18){
    if($docthan){
        echo "chưa lấy vợ";
    }else{
        echo " Đã lấy vợ";
    }
}else{
    echo "Trai tơ";
}
?>