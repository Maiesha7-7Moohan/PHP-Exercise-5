<?php
// ============================================================
// Task 3: Database connection & table creation
// ============================================================
$host = 'localhost';
$user = 'root';          // change if needed
$pass = '';              // change if needed
$dbname = 'exercise5';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT
)");

// ============================================================
// Task 4 & 5: CRUD operations (Insert, Update, Delete)
// ============================================================

// Insert (from form submission)
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];
    $stmt = $conn->prepare("INSERT INTO users (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $msg);
    $stmt->execute();
    $stmt->close();
    // Display submitted data as required (Task 1)
    echo "<p style='color:green;'>Added: Name: $name, Email: $email, Message: $msg</p>";
}

// Update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];
    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, message=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $msg, $id);
    $stmt->execute();
    $stmt->close();
    echo "<p style='color:green;'>Record updated.</p>";
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    echo "<p style='color:green;'>Record deleted.</p>";
}

// ============================================================
// Task 2: Server details via $_SERVER
// ============================================================
echo "<h3>Server Details</h3>";
echo "Host: " . $_SERVER['SERVER_NAME'] . "<br>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br><hr>";

// ============================================================
// Task 5: Display all records with Edit/Delete links
// ============================================================
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!-- Add form (Task 1 & 5) -->
<h3>Add New User</h3>
<form method="post">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Message: <textarea name="message"></textarea><br>
    <input type="submit" name="add" value="Add User">
</form>

<hr>

<!-- Edit form (appears when ?edit=id is in URL) -->
<?php if (isset($_GET['edit'])):
    $id = (int)$_GET['edit'];
    $row = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
    if ($row):
?>
    <h3>Edit User</h3>
    <form method="post">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        Name: <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required><br>
        Email: <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required><br>
        Message: <textarea name="message"><?= htmlspecialchars($row['message']) ?></textarea><br>
        <input type="submit" name="update" value="Update User">
    </form>
    <a href="?">Cancel</a>
    <hr>
<?php endif; endif; ?>

<!-- Table of all users -->
<h3>User List</h3>
<table border="1" cellpadding="5">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Actions</th></tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['message']) ?></td>
        <td>
            <a href="?edit=<?= $row['id'] ?>">Edit</a>
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php
$conn->close();

?>