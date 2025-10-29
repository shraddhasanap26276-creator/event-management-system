<?php
// index.php
require_once 'db.php';

// Handle search parameter safely
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Build query with prepared statement
if ($search !== '') {
    $like = "%$search%";
    $stmt = $conn->prepare("SELECT id, name, date, venue, description FROM events WHERE name LIKE ? OR venue LIKE ? ORDER BY date ASC");
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT id, name, date, venue, description FROM events ORDER BY date ASC");
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Event Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Event Management System</h1>

    <div class="left">
      <h2>Add New Event</h2>
      <form action="add_event.php" method="POST" class="form">
        <label>Event Name</label>
        <input type="text" name="name" required maxlength="150">

        <label>Date</label>
        <input type="date" name="date" required>

        <label>Venue</label>
        <input type="text" name="venue" required maxlength="200">

        <label>Description</label>
        <textarea name="description" rows="4" maxlength="1000"></textarea>

        <button type="submit">Add Event</button>
      </form>
    </div>

    <div class="right">
      <h2>Search Events</h2>
      <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search by name or venue" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
        <a class="clear" href="index.php">Clear</a>
      </form>

      <h2>All Events</h2>
      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Date</th><th>Venue</th><th>Description</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows === 0): ?>
          <tr><td colspan="6" style="text-align:center;">No events found.</td></tr>
        <?php else: ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['date']) ?></td>
              <td><?= htmlspecialchars($row['venue']) ?></td>
              <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
              <td>
                <a href="update_event.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete_event.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="footer">
      <p>Built with ❤️ by Shraddha</p>
    </div>
  </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>


