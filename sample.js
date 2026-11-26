<?php
function add_numbers(int $number1, int $number2): int
{
    // Function body
    $returnValue = $number1 + $number2;
    return $returnValue;
};

function sum_numbers(int $num1, int $num2): int
{
    // Function body
    return $num1 + $num2;
};

try {
    //code...
} catch (Exception $e) {
    //throw $th;
}

if (have_posts());
while (have_posts()) {
    the_post();
}
