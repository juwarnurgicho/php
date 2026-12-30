<?php
// echo "hello world", "uuyhuj";
// echo "<br>";
//$x = 23;
// print $x;
// var_dump($x);
// function shownum()
// {
//     global $x;

//     echo ($x);
// }
// shownum();
// $y = 2.3;

// $z = "hi guys";
// $b = $y == $z;
// $x = 23;
// $c = array("hree", "school", "hello");
// var_dump($x);
// echo "<br>";
// echo "<br>";
// var_dump($y);
// echo "<br>";
// echo "<br>";
// var_dump($z);
// echo "<br>";
// echo "<br>";
// var_dump($b);
// echo "<br>";
// echo "<br>";
// var_dump($c);
// echo "<br>";
// echo "<br>";
// define("pi", 3.14);
// function constv()
// {
//     echo pi;
// }
// constv();
// $f = "hello guys";
// echo strlen($f);
// echo "<br>";
// echo str_replace($f, "hello guys", "hello worlid");
// echo "<br>";
// echo str_word_count($f);
// echo "<br>";
// echo "<br>";
// echo strtoupper($f);
// echo "<br>";
// echo "<br>";
// echo strtolower($f);

//artmtic operation
function showAllOperators()
{
    $x = 10;
    $y = 3;

    // 1. ARITHMETIC OPERATORS (Math)
    echo "<h3>1. Arithmetic</h3>";
    echo "Addition (+): " . ($x + $y) . "<br>";       // 13
    echo "Subtraction (-): " . ($x - $y) . "<br>";    // 7
    echo "Multiplication (*): " . ($x * $y) . "<br>"; // 30
    echo "Division (/): " . ($x / $y) . "<br>";       // 3.333...
    echo "Modulus/Remainder (%): " . ($x % $y) . "<br>"; // 1
    echo "Exponentiation (**): " . ($x ** $y) . "<br>";  // 1000 (10^3)

    // 2. ASSIGNMENT OPERATORS (Storing & updating values)
    echo "<h3>2. Assignment</h3>";
    $a = 10;       // Basic assignment
    $a += 5;       // Same as $a = $a + 5 (15)
    $a -= 3;       // Same as $a = $a - 3 (12)
    $a *= 2;       // Same as $a = $a * 2 (24)
    $a /= 4;       // Same as $a = $a / 4 (6)
    $a %= 4;       // Same as $a = $a % 4 (2)
    echo "Final value of \$a: " . $a . "<br>";

    // 3. COMPARISON OPERATORS (Returns true/false)
    echo "<h3>3. Comparison</h3>";
    var_dump(5 == "5");   // true (Equal value)
    var_dump(5 === "5");  // false (Identical: same value AND same type)
    var_dump(5 != 10);    // true (Not equal)
    var_dump(5 !== "5");  // true (Not identical)
    var_dump(10 > 5);     // true (Greater than)
    var_dump(10 <= 10);   // true (Less than or equal to)
    echo "Spaceship (5 <=> 10): " . (5 <=> 10) . "<br>"; // -1 (less), 0 (equal), 1 (greater)

    // 4. INCREMENT / DECREMENT OPERATORS
    echo "<h3>4. Increment / Decrement</h3>";
    $count = 5;
    echo "Pre-increment (++\$count): " . (++$count) . "<br>"; // Adds 1 first, prints 6
    echo "Post-increment (\$count++): " . ($count++) . "<br>"; // Prints 6, then adds 1 (now 7)
    echo "Pre-decrement (--\$count): " . (--$count) . "<br>";  // Subtracts 1 first, prints 6

    // 5. LOGICAL OPERATORS
    echo "<h3>5. Logical</h3>";
    var_dump(true && false); // false (AND)
    var_dump(true || false); // true (OR)
    var_dump(!true);         // false (NOT)
    var_dump(true xor true); // false (XOR: true if ONLY ONE is true)

    // 6. STRING OPERATORS
    echo "<h3>6. String</h3>";
    $text = "Hello ";
    $text .= "PHP!"; // Concatenation assignment (joins strings)
    echo $text . "<br>"; // Hello PHP!

    // 7. ARRAY OPERATORS
    echo "<h3>7. Array</h3>";
    $arr1 = ["a" => "red", "b" => "green"];
    $arr2 = ["b" => "yellow", "c" => "blue"];
    print_r($arr1 + $arr2); // Union (keeps keys from $arr1 if duplicates exist)
    echo "<br>";

    // 8. CONDITIONAL OPERATORS (Ternary & Null Coalescing)
    echo "<h3>8. Conditional</h3>";
    $age = 20;
    // Ternary (?:) - shorthand if/else
    echo ($age >= 18) ? "Adult<br>" : "Minor<br>";

    // Null Coalescing (??) - returns first non-null value
    $username = null;
    echo $username ?? "Guest<br>"; // Guest
}

showAllOperators();
