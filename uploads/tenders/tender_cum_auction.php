<!-- File: admin/tender_cum_auction.php -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tender Cum Auction</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 80%;
      margin: 30px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #8B0000;
      border-bottom: 2px solid #ccc;
      padding-bottom: 10px;
    }

    h3 {
      color: #333;
    }

    ol {
      margin-left: 20px;
      margin-top: 15px;
    }

    li {
      margin-bottom: 10px;
      line-height: 1.6;
    }

    .info {
      margin-top: 30px;
    }

    .info p {
      margin-bottom: 10px;
    }

    .info span {
      font-weight: bold;
    }

    .note {
      margin-top: 20px;
      color: red;
      font-size: 14px;
      text-align: center;
    }

    .back-button {
      display: inline-block;
      margin-bottom: 20px;
      padding: 5px 20px;
      background: linear-gradient(to bottom, #ffe7d3, #fbb87b);
      border-radius: 10px;
      font-weight: bold;
      text-decoration: none;
      color: black;
    }
  </style>
</head>
<body>

  <div class="container">
  <a class="back-button" href="../../admin/dashboard.php">Back</a>
    <h2>Tender Cum Auction</h2>

    <h3>Steps to be followed to enable Tender Cum Auction</h3>

    <ol>
      <li>The Tender Cum Auction can be enabled by department users having the roles: <strong>Nodal Officer</strong> and <strong>Procurement Officer Admin (Tender Creator)</strong>.</li>
      <li>After successful DSC Login, click the <strong>Org Hierarchy Master menu</strong> under Master Management.</li>
      <li>In the Organisation Details, click the <strong>Edit</strong> icon against the Organisation Chain.</li>
      <li>Under Organisation Creation Process List, click <strong>Action</strong> in the <strong>Auction properties</strong>.</li>
      <li>After entering required details, click <strong>Save</strong> to apply changes in auction properties.</li>
    </ol>

    <div class="info">
      <p><span>Auction Elapse time in minutes:</span> Time (in minutes) before auction ends that triggers auto extension.</p>
      <p><span>Auction Bid Auto Extensions in minutes:</span> Minutes the auction extends automatically.</p>
      <p><span>Auto Extension Restriction Required:</span> Yes/No if restriction is required.</p>
      <p><span>Number of Extension to Required:</span> Desired value.</p>
      <p><span>Max Seal Percentage:</span> Bid price change from current price (0% to 100%).</p>
      <p><span>Bidders Elimination Process Required:</span> Yes/No.</p>
      <p><span>Allow Preferential Bidder Elimination:</span> Yes/No.</p>
      <p><span>Minimum Bidder for Elimination:</span> Minimum bids received to start elimination (e.g., 4).</p>
      <p><span>Number of Bidders to Eliminate:</span> How many to eliminate.</p>
      <p><span>Is Specification Document To Be Uploaded:</span> Select <strong>No</strong>.</p>
      <p><span>Show Specification Document To Bidders:</span> Select <strong>No</strong>.</p>
      <p><span>Minimum Required Bids to start Live Auction:</span> 2</p>
    </div>

    <p class="note">For any doubts/clarifications, contact helpdesk using the details given in contact us page</p>
  </div>

</body>
</html>
