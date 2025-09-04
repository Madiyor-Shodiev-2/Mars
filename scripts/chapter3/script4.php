<?php

//64-bit

$number10 = 123_123_123; // Десятычная система вычесления (decimal system)
$number2  = 0B1111_1111_1111_1111_1111_1111_1111_1111_1111_1111_1111_1111_1111_1111_1111_111; // Двоичная система вычесления (binary system)

$number8  = 01234567;
$number8  = 0o1234567; //Восмеричная система вычесления (octal system)
$number8  = 0O1234567;
   
$number16 = 0xFFFFFFFFFFFFFFF; //Шеснадцатеричная система вычесления (hexdecimal system)

echo "10: "  . $number10  . "<br>";
echo "2:  "  . $number2   . "<br>";
echo "8:  "  . $number8   . "<br>";
echo "16: "  . $number16  . "<br>";

$number = 1243.51;
$number2 = round(1243.51);
$number3 = round(25/7);
$number4 = (int) 1243.51;
$number5 = (integer) FALSE;
$number6 = (integer) TRUE;
$number7 = (int) "asdasd";
$number8 = ((int)"asdasd" == 0);

echo "1: $number <br>";
echo "2: $number2 <br>";
echo "3: $number3 <br>";
echo "4: $number4 <br>";
echo "5: $number5 <br>";
echo "6: $number6 <br>";
echo "7: $number7 <br>";
echo "8: $number8 <br>";

/**
 * round bu agarda 5.1 bosa oldinga 5 dan pas bosa orqaga hatlaydi
 * intdiv agarda bolinganda haqiqiy son qaytarmaydi, oddiy son qaytaradi
 * (int) / (integer) songa hatlaganda hamma kasr soni otvoradi
 * true va false intga hatlaganda 1 va 0 qaytaradi
 * stringda son bolsa uni intga kochirib string tarafni otvoradi
 * array() 0 qaytaradi agarda bosh bolsa bosh bomasa 1 ni qaytaradi
 * resource intga kochirganda dastur qoygan unikal raqam qaytaradi
 * string, null, inf, nan, -inf -> 0 ga teng
 */






/**
 * decimal system
 * binary system
 * octal system
 * hexdecimal system
 */

/**
 * 8bit -> 0 0 0 0 0 0 0 0
 * 16bit -> 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0
 * 32bit -> 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0
 * 64bit -> 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0
 * 
 * 
 * 2^0 -> 1
 * 2^1 -> 2
 * 2^2 -> 4
 * 2^3 -> 8
 * 2^4 = 16
 * 2^5 = 32
 * 2^6 = 64
 * 2^7 = 128
 * 2^8 = 256
 * 
 * 0 0 0 0 0 0 0 1 -> 1
 * 0 0 0 0 0 0 1 0 -> 2
 * 0 0 0 0 0 1 0 0 -> 4
 * 0 0 0 0 1 0 0 0 -> 8
 * 0 0 0 1 0 0 0 0 -> 16
 * 0 0 1 0 0 0 0 0 -> 32
 * 0 1 0 0 0 0 0 0 -> 64  
 * 1 0 0 0 0 0 0 0 -> 128
 * 1 1 1 1 1 1 1 1 -> 256
 */

