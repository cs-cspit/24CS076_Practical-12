<?php
include "db.php";

// Add Event
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO events (title, description, date, status) 
            VALUES ('$title', '$description', '$date', '$status')";
    $msg = $conn->query($sql) ? "✅ Event added successfully!" : "❌ Error: " . $conn->error;
}

// Delete Event
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM events WHERE id=$id");
    header("Location: index.php");
    exit();
}

// Update Event
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    $sql = "UPDATE events SET title='$title', description='$description', date='$date', status='$status' WHERE id=$id";
    $msg = $conn->query($sql) ? "✅ Event updated successfully!" : "❌ Error: " . $conn->error;
}

// Fetch Events
$result = $conn->query("SELECT * FROM events ORDER BY date ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Event Management (CRUD)</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f6f9fc; margin: 0; padding: 0; }
        .container { width: 90%; margin: auto; padding: 20px; }
        h2 { text-align: center; margin-bottom: 20px; }
        .form-box {
            background: #fff; padding: 15px; border-radius: 10px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1); margin-bottom: 20px;
        }
        input, textarea, select {
            padding: 10px; margin: 8px; border: 1px solid #ccc; border-radius: 6px; width: 250px;
        }
        button {
            padding: 10px 15px; border: none; background: #4facfe; color: white;
            border-radius: 6px; cursor: pointer; font-weight: bold;
        }
        button:hover { background: #3182ce; }
        table {
            width: 100%; border-collapse: collapse; background: white;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden;
        }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid #eee; }
        th { background: #4facfe; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        a { text-decoration: none; padding: 6px 10px; border-radius: 5px; }
        .delete { background: #e53e3e; color: white; }
        .delete:hover { background: #c53030; }
        .edit { background: #3182ce; color: white; }
        .edit:hover { background: #2563eb; }
        .msg { text-align: center; color: green; font-weight: bold; margin: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>📅 Event Management System (CRUD)</h2>
    <?php if (isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

    <!-- Add Event Form -->
    <div class="form-box">
        <form method="post">
            <input type="text" name="title" placeholder="Event Title" required>
            <textarea name="description" placeholder="Event Description" required></textarea>
            <input type="date" name="date" required>
            <select name="status">
                <option value="open">Open</option>
                <option value="closed">Closed</option>
            </select>
            <button type="submit" name="add">➕ Add Event</button>
        </form>
    </div>

    <!-- Events Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['description'] ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= ucfirst($row['status']) ?></td>
            <td>
                <!-- Edit Form -->
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="text" name="title" value="<?= $row['title'] ?>" required>
                    <input type="text" name="description" value="<?= $row['description'] ?>" required>
                    <input type="date" name="date" value="<?= $row['date'] ?>" required>
                    <select name="status">
                        <option value="open" <?= ($row['status']=="open")?"selected":"" ?>>Open</option>
                        <option value="closed" <?= ($row['status']=="closed")?"selected":"" ?>>Closed</option>
                    </select>
                    <button type="submit" name="update" class="edit">✏️ Update</button>
                </form>
                <a class="delete" href="index.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this event?')">🗑️ Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
