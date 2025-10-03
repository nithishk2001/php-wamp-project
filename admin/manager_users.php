<?php
session_start();
include '../includes/db_connect.php';
include '../includes/auth_check.php';

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

// Fetch all users
$result = $conn->query("SELECT id, namess, email, role FROM users");

?>
<h2>Manage Users</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>
    <?php while ($user = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['namess']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo $user['role']; ?></td>
            <td>
                <a href="edit_user.php?user_id=<?php echo $user['id']; ?>">Edit</a> | 
                <a href="delete_user.php?user_id=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>
