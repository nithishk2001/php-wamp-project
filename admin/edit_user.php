<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

// Fetch user details
$user_id = $_GET['user_id'];
$stmt = $conn->prepare("SELECT namess, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Update user
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET namess = ?, email = ?, role = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $email, $role, $user_id);
    if ($stmt->execute()) {
        echo "✅ User updated successfully!";
    } else {
        echo "❌ Error updating user.";
    }
}
?>
<h2>Edit User</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?php echo $user['namess']; ?>" required><br>
    Email: <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br>
    Role: 
    <select name="role">
        <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
        <option value="bidder" <?php echo ($user['role'] == 'bidder') ? 'selected' : ''; ?>>Bidder</option>
        <option value="official" <?php echo ($user['role'] == 'official') ? 'selected' : ''; ?>>Official</option>
    </select><br>
    <input type="submit" value="Update User">
</form>
