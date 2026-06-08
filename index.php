<?php
$conn = new mysqli("localhost", "root", "", "your_database_name");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM projects";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Projects</title>
</head>
<body>
    <h1>Projects</h1>

    <?php
    while($row = $result->fetch_assoc()) {
        echo "<p>" . $row['project_name'] . "</p>";
    }
    ?>

</body>
</html>