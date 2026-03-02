<?php
$gender = $_POST['Gender'];
$firstName = $_POST['FirstName'];
$lastName = $_POST['LastName'];
$skills = $_POST['skills'];
$department = $_POST['department'];
$address = $_POST['Address'];

if ($gender == "Male"){
    echo "Welcome Mr. " . $firstName . " " . $lastName;
}
else {
    echo "Welcome Ms. " . $firstName . " " . $lastName;
}

echo "<h1>Name : $firstName $lastName</h1>";
echo "<h1>Address : $address</h1>";
    foreach ($skills as $skill) {
        echo "<h1>Skill : $skill</h1>";
    }

echo "<h1>Department : $department</h1>";



$fp = fopen("data.txt","a");

fwrite($fp, $firstName .",".$lastName.",".$address .",");

foreach ($skills as $skill) {
    fwrite($fp, $skill . ",");
}
fwrite($fp, $department  . "\n");

fclose($fp);
?>