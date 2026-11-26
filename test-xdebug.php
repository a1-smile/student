<?php
//  xdebug test
$a = 1;
$array1 = [$a];
$array = $array1;
$b = $a + 1;
$array[] = $b;
$array2 = $array;
$c = $b + 1;
$array[] = $c;
$array3 = $array;
//  グローバル変数の$_POST['input_text']に文字列 'hollow world'を書き込む
$_POST['input_text'] = 'hollow world';
$input_text = $_POST['input_text'];
