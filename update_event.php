<?php
// update_event.php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle update
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $date = $_POST['date'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($id > 0 && $name !== '' && $date !== '' && $venue !== '') {
        $stmt = $conn->prepare("UPDATE events SET name = ?, date = ?, venue = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $date, $venue, $description, $id);
        $stmt->execute();
        $stmt->close();
    }
    $conn->close();
    header("Location: index.php");
    exit;
}

// Show existing event for editing
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, name, date, venue, description FROM events WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header("Location: index.php");
    exit;
}
$row = $res->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Event</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container small">
    <h1>Edit Event</h1>
    <form method="POST" class="form">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">

      <label>Event Name</label>
      <input type="text" name="name" required maxlength="150" value="<?= htmlspecialchars($row['name']) ?>">

      <label>Date</label>
      <input type="date" name="date" required value="<?= htmlspecialchars($row['date']) ?>">

      <label>Venue</label>
      <input type="text" name="venue" required maxlength="200" value="<?= htmlspecialchars($row['venue']) ?>">

      <label>Description</label>
      <textarea name="description" rows="4"><?= htmlspecialchars($row['description']) ?></textarea>

      <button type="submit">Update Event</button>
      <a class="cancel" href="index.php">Cancel</a>
    </form>
  </div>
</body>
</html>

<?php $conn->close(); ?>
