<?php
/* 
Mảng (array)

mảng chỉ mục: Bắt đầu bằng số o
mảng kết hợp
mảng đa chiều



*/

// mảng chỉ mục
// $car = ['rolroll','kia','Huyndai','toyota'];
 

// foreach($car as $chi_muc=>$value){
//     echo "$value <br>";
// }

// Mảng kết hợp
// $car=[
//     'toyota'=>'camry,ios',
//     'kia' =>'morning, seltos',
//     'huyndai'=>'i10',
//     'mec'=>'GLC,C200,C300'
// ];
// // echo $car['kia'];
// foreach ($car as $key=>$value){
//     echo $value;
//     echo '<br>';
// }
// Mảng 2 chiều
$brand = ['Toyota'=>['camry','vios','venom','fortuner'],
           'KIA'=>['morning','seltos','sonet','k3','k5'],
           'Huyndai'=>['i10','sentafe','accent']
        ];

// echo $brand['Toyota'][0];// lấy phần tử thứ nhất của mảng toyota

// lấy danh sách 
foreach ($brand as $key => $value){
    echo "hãng xe $key :";
    foreach($value as $item){
        echo $item,", ";
    }
    echo "<br>";
    
}

?>