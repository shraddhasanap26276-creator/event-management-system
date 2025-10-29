<?php
// add_event.php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $date = $_POST['date'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Basic validation
    if ($name === '' || $date === '' || $venue === '') {
        // missing required fields
        header("Location: index.php");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO events (name, date, venue, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $date, $venue, $description);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: index.php");
exit;
?>
