<?php
$servername = "127.0.0.1";
$username = "root";
$password = "12345678";
$dbname = "informatika";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
INSERT INTO myguests (firstname, lastname, email)
VALUES ('John', 'Doe', 'john@example.com');
INSERT INTO myguests (firstname, lastname, email)
VALUES ('Mary', 'Moe', 'mary@example.com');
INSERT INTO myguests (firstname, lastname, email)
VALUES ('Julie', 'Dooley', 'julie@example.com');
";

if ($conn->multi_query($sql) === TRUE) {
    echo "New records created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
