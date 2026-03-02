<link rel="stylesheet" href="style.css">
<?php

if (!isset($_GET['id'])) {
    echo "No ID provided.";
    exit;
}

$id = trim($_GET['id']);

if (!file_exists("data.txt")) {
    echo "Data file not found.";
    exit;
}

$rows = file("data.txt");

$student = null;

foreach ($rows as $row) {
    $columns = explode("|", $row);

    if (count($columns) < 9) continue;

    if ($columns[0] == $id) {
        $student = [
            "id" => $columns[0],
            "first" => $columns[1],
            "last" => $columns[2],
            "address" => $columns[3],
            "country" => $columns[4],
            "gender" => $columns[5],
            "username" => $columns[6],
            "skills" => explode(",", $columns[7]),
            "department" => $columns[8]
        ];
        break;
    }
}

if (!$student) {
    echo "Record not found.";
    exit;
}
?>

<h2>Edit Student</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $student['id'] ?>">

First Name:
<input type="text" name="FirstName"
value="<?= htmlspecialchars($student['first']) ?>"><br><br>

Last Name:
<input type="text" name="LastName"
value="<?= htmlspecialchars($student['last']) ?>"><br><br>

Address:
<input type="text" name="Address"
value="<?= htmlspecialchars($student['address']) ?>"><br><br>

Country:
<input type="text" name="country"
value="<?= htmlspecialchars($student['country']) ?>"><br><br>

Gender:
<input type="radio" name="Gender" value="Male"
<?= $student['gender'] == "Male" ? "checked" : "" ?>> Male

<input type="radio" name="Gender" value="Female"
<?= $student['gender'] == "Female" ? "checked" : "" ?>> Female
<br><br>

Skills:
<input type="checkbox" name="skills[]" value="PHP"
<?= in_array("PHP", $student['skills']) ? "checked" : "" ?>> PHP

<input type="checkbox" name="skills[]" value="HTML"
<?= in_array("HTML", $student['skills']) ? "checked" : "" ?>> HTML

<input type="checkbox" name="skills[]" value="CSS"
<?= in_array("CSS", $student['skills']) ? "checked" : "" ?>> CSS
<br><br>

Department:
<input type="text" name="department"
value="<?= htmlspecialchars($student['department']) ?>"><br><br>

<input type="submit" value="Update">

</form>