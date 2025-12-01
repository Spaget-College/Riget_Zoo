<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "riget_zoo";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'] ?? '';
    $last_name  = $_POST['last_name'] ?? '';
    $email      = $_POST['email'] ?? '';
    $date_visit = $_POST['date_visit'] ?? '';
    $ticket_type= $_POST['ticket_type'] ?? '';

    $name = $first_name . " " . $last_name;
    $today = date('Y-m-d');

    if ($date_visit < $today ) {
        header("Location: ../booking.php?success=0");
    } else {
    $date_visit = DateTime::createFromFormat('d/m/y', $date_visit)->format('Y-m-d');

    $sql = "INSERT INTO booking (Name, Email, Date_Visit, Ticket_Type) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $date_visit, $ticket_type);

    if ($stmt->execute()) {
        header("Location: ../booking.php?success=1");
        exit(); 
    } else {
        header("Location: ../booking.php?success=0");
        exit();
    }
    }



    $stmt->close();
}
$conn->close();
?>
