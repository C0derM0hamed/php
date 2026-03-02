<?php

if (!isset($_GET['id'])) {
    echo "No ID provided.";
    exit;
}

$id = trim($_GET['id']);


if (!file_exists("data.txt")) {
    echo "No data file found.";
    exit;
}


$rows = file("data.txt");

$found = false; 

foreach ($rows as $row) {

    $columns = explode("|", $row);

 
    if ($columns[0] == $id) {

        $found = true;

        echo "<h2>Student Details</h2>";
        echo "<table border='1' cellpadding='8'>";

        echo "<tr><td>ID</td><td>" . $columns[0] . "</td></tr>";
        echo "<tr><td>First Name</td><td>" . $columns[1] . "</td></tr>";
        echo "<tr><td>Last Name</td><td>" . $columns[2] . "</td></tr>";
        echo "<tr><td>Address</td><td>" . $columns[3] . "</td></tr>";
        echo "<tr><td>Country</td><td>" . $columns[4] . "</td></tr>";
        echo "<tr><td>Gender</td><td>" . $columns[5] . "</td></tr>";
        echo "<tr><td>Username</td><td>" . $columns[6] . "</td></tr>";

 
        echo "<tr><td>Skills</td><td>";
        $skillsArray = explode(",", $columns[7]);
        foreach ($skillsArray as $skill) {
            echo $skill . "<br>";
        }
        echo "</td></tr>";

        echo "<tr><td>Department</td><td>" . $columns[8] . "</td></tr>";

        echo "</table>";

        break; 
    }
}


if (!$found) {
    echo "Record not found.";
}

?>