<?php
require '../includes/config.php';
$stmt = $pdo->query("SELECT tenders.*, organizations.name as org_name FROM tenders JOIN organizations ON tenders.organization_id = organizations.id WHERE tenders.status = 'Open' ORDER BY closing_date ASC");
$tenders = $stmt->fetchAll();
?>
<h2>Available Tenders</h2>
<table border="1">
    <tr>
        <th>Title</th>
        <th>Organization</th>
        <th>Category</th>
        <th>Closing Date</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($tenders as $tender) { ?>
        <tr>
            <td><?= $tender['title'] ?></td>
            <td><?= $tender['org_name'] ?></td>
            <td><?= $tender['category'] ?></td>
            <td><?= $tender['closing_date'] ?></td>
            <td><a href="tender_view.php?id=<?= $tender['id'] ?>">View</a></td>
        </tr>
    <?php } ?>
</table>
