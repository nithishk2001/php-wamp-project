<?php
session_start();
include '../includes/db_connect.php';
include '../includes/functions.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch user details
$stmt = $conn->prepare("SELECT email, twofa_secret, backup_codes FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// ✅ Decode backup codes from JSON
$backup_codes = json_decode($user['backup_codes'], true) ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>User Profile</h2>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

    <?php if ($user['twofa_secret']) { ?>
        <h4>Backup Codes</h4>
        <ul>
            <?php foreach ($backup_codes as $code) { ?>
                <li><?php echo htmlspecialchars($code); ?></li>
            <?php } ?>
        </ul>
    <?php } else { ?>
        <p><strong>2FA is not enabled.</strong> <a href="../auth/setup_2fa.php">Enable 2FA</a></p>
    <?php } ?>

    <a href="../auth/disable_2fa.php" class="btn btn-danger">Disable 2FA</a>
</body>
</html>
