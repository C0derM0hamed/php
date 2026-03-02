<link rel="stylesheet" href="style.css">
<?php
if (!file_exists("data.txt")) {
    echo "No data found.";
    exit;
}

$rows = file("data.txt");

echo "<table border='1'>";
echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Adress</th>
<th>Country</th>
<th>Gender</th>
<th>Skills</th>
<th>Department</th>
<th>Actions</th></tr>";

foreach($rows as $r){
    $r = trim($r);
    if(empty($r)){
        continue;
    }
    $columns = explode("|", $r);
    echo "<tr>";
    echo "<td>" . $columns[0] . "</td>";
    echo "<td>" . $columns[1] . " " . $columns[2] . "</td>";
    echo "<td>" . $columns[3] . "</td>";
    echo "<td>" . $columns[4] . "</td>";    
    echo "<td>" . $columns[5] . "</td>";
    echo "<td>" . $columns[6] . "</td>";
    echo "<td>" . $columns[7] . "</td>";
    echo "<td><a href='edit.php?id=" . $columns[0] . "'>Edit</a> |
     <a href='delete.php?id=" . $columns[0] . "'>Delete</a></td>";
    echo "</tr>";
    
}
echo "</table>";
?>
