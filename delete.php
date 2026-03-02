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

$newRows = [];
$found = false;


foreach ($rows as $row) {

    $columns = explode("|", $row);


    if ($columns[0] != $id) {
        $newRows[] = $row;
    } else {
        $found = true;
    }
}


file_put_contents("data.txt", implode("\n", $newRows) . "\n");


if ($found) {
    echo "Record deleted successfully.";
} else {
    echo "Record not found.";
}

?>