<?php

//task 1: create database
try

{
    $conn = mysqli_connect("localhost","root","");
    mysqli_set_charset($conn,"utf8mb4");

    mysqli_query($conn, "CREATE DATABASE IF NOT EXIST library");
    mysqli_query($conn,"library");
}

catch(mysqli_sql_exception $e)
{
    die("Connection failed : "."".$e->getMessage());
}



//task 2 : create the patient table
$sql = "CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    department VARCHAR(50) NOT NULL
)";

mysqli_query($conn, $sql);


//task 3 : insert 4 patient 
$patient = [
    ["Mahim", 40, "MEDICINE"],
    ["Rafi",20,"Neural"],
    ["Shaddy",20,"Dermatatologist"],
];

$stmt = mysqli_prepare($conn, "INSERT INTO books (name, age,department) VALUES (?, ?, ?)");

foreach ($patients as $patient) {
    $name = $patient[0];
    $age = $patient[1];
    $department= $patient[2];

    mysqli_stmt_bind_param($stmt, "ssi", $name, $age, $department);
    mysqli_stmt_execute($stmt);

    echo "New patient added. ID: " . mysqli_insert_id($conn) . "<br>";
}


//task 4 :show all patient

$stmt = mysqli_prepare($conn, "SELECT id, name, age, department FROM patients WHERE age >= ? ORDER BY id");

$minAge = 40;

mysqli_stmt_bind_param($stmt, "i", $minAge);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

echo "<h3>Patients aged 40 or older</h3>";

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Department</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>" . $row["id"] . "</td><td>"
        . htmlspecialchars($row["name"]) . "</td><td>"
        . $row["age"] . "</td><td>"
        . htmlspecialchars($row["department"]) . "</td></tr>";
}

echo "</table>";



//task 5 : update 

$id = 1;
$newDepartment = "Cardiology";

$stmt = mysqli_prepare($conn, "UPDATE patients SET department = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $newDepartment, $id);
mysqli_stmt_execute($stmt);

echo "<p>" . mysqli_stmt_affected_rows($stmt) . " row updated</p>";


//task 6 : delete

$id = 4;

$stmt = mysqli_prepare($conn, "DELETE FROM patients WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

echo "<p>" . mysqli_stmt_affected_rows($stmt) . " row deleted</p>";



//task 7 : show all patient and close connection

$result = mysqli_query($conn, "SELECT id, name, age, department FROM patients ORDER BY id");

echo "<h3>All patients after the update and delete</h3>";

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Department</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr><td>" . $row["id"] . "</td><td>"
        . htmlspecialchars($row["name"]) . "</td><td>"
        . $row["age"] . "</td><td>"
        . htmlspecialchars($row["department"]) . "</td></tr>";
}

echo "</table>";

mysqli_close($conn);




?>