<?php
echo "Hello, PHP!";

//this variable stores my Name
$name = "Muqaddas";

#this variable stores my age
$age = 20;
$district = "Sudhnoti";
echo "<br>";
echo "<br>";
/*
For multiple line comments
*/
echo "Asslamualikum $name , you are $age years old & you live in $district.";
echo  "<br>";
echo "<br>";
// ....................
// Store personal information
$name = "Muqaddas";
$age = 20;
$profession = "Software Engineering Student";
$city = "Azad Kashmir";

// Display personal information
echo "Hello! My name is $name.";
echo "<br>";

echo "I am $age years old.";
echo "<br>";

echo "I am a $profession.";
echo "<br>";

echo "I am from $city.";
echo "<br>";
echo "<br>";
$marks = 75;
if ($marks >= 80) {
    echo "Grade A";
}
else if ($marks >= 70) {
    echo "Grade B";
}
else if ($marks >= 60) {
    echo "Grade C";
}
else {
    echo "Fail";
}
echo "<br>";
echo "<br>";
$fruits = ["Apple","Mango","Grapes"];

foreach ($fruits as $fruit){
    echo $fruit;
    echo "<br>";
}

echo "<br>";
echo "<br>";


$person =[
    "name "=>" Ali",
    "age "=>" 27",
    "profession " => " Businessman"
];
// echo $person["name"];
// echo "<br>";
// echo $person["age"];

foreach ($person as $key => $value) {
    echo $key . ":" . $value;
    echo "<br>";
}

echo "<br>";
echo "<br>";


function area($w , $h){
    return $w * $h;
}
$result = area(5,4);
echo $result ;

echo "<br>";
echo "<br>";

for ($i=1 ; $i<=5 ; $i++){
    echo $i;
    echo "<br>";
}

echo "<br>";
echo "<br>";

$number = 5; 
for ($i = 1 ; $i <= 10 ; $i++){
$result = $number * $i ;
echo "$number x $i = $result";
echo "<br>";
}

echo "<br>";
echo "<br>";

$numbers = [12,45,7,89,23];
function findBiggest($numbers){
    $biggest = $numbers [0];

    foreach ($numbers as $numberr){
        if ($numberr > $biggest){
            $biggest = $numberr;
        }
    }
     return $biggest;
}

$result = findBiggest($numbers);
echo "The biggest number is :" . $result;

//....................................


?>

<?php

$name = "Muqaddas";

?>

<!DOCTYPE html>
<html>
<body>

    <h1>Hello <?= $name ?></h1>

    <p>Welcome to PHP development.</p>

</body>
</html>