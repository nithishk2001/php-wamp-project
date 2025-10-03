<?php
include '../includes/db_connect.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="bids_report.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Tender Title', 'Bidder Name', 'Bid Amount', 'Status']);

$sql = "SELECT t.title, u.namess, b.bid_amount, b.bid_status 
        FROM bids b 
        JOIN tenders t ON b.tender_id = t.id 
        JOIN users u ON b.bidder_id = u.id";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
?>
