<?php
function sendEmail($bidder_email, $tender_title, $bid_amount) {
    $subject = "Bid Approved for $tender_title";
    $message = "Congratulations! Your bid of ₹$bid_amount has been approved for the tender '$tender_title'.";
    $headers = "From: admin@tendersite.com";

    mail($bidder_email, $subject, $message, $headers);
}
?>
