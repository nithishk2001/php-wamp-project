<?php 
session_start();
require_once '../includes/db_connect.php';

// Fetch tender statistics
$tender_count = $conn->query("SELECT COUNT(*) FROM tenders")->fetch_row()[0];
$active_bids = $conn->query("SELECT COUNT(*) FROM bids WHERE approved_by_admin = 1")->fetch_row()[0];
$pending_bids = $conn->query("SELECT COUNT(*) FROM bids WHERE approved_by_admin = 0")->fetch_row()[0];
$rejected_bids = $conn->query("SELECT COUNT(*) FROM bids WHERE approved_by_admin = -1")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>eTender Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/ETender/assets/css/dashboard.css">

  <style>
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
    }

    .wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    main {
        flex: 1;
    }

    .site-footer {
        background-color: #2d2f33;
        color: white;
        padding: 20px 10px;
        font-size: 13px;
    }

    .sidebar {
        background: #f8f9fa;
        padding: 15px;
        border-right: 2px solid #ddd;
        height: 100vh;
    }

    .sidebar h5 {
        font-size: 18px;
        font-weight: bold;
        padding-bottom: 10px;
        border-bottom: 2px solid #007bff;
    }

    .list-group {
        padding: 0;
        margin-top: 10px;
    }

    .list-group-item {
        background: #ffffff;
        border: 1px solid #ddd;
        padding: 12px 15px;
        font-size: 16px;
        font-weight: 500;
        color: #333;
        display: flex;
        align-items: center;
        transition: background 0.3s, transform 0.2s;
    }

    .list-group-item:hover {
        background: #007bff;
        color: #fff;
        transform: translateX(5px);
    }

    .list-group-item a {
        text-decoration: none;
        color: inherit;
        width: 100%;
        display: flex;
        align-items: center;
    }

    .list-group-item a:hover {
        color: #fff;
    }

    .list-group-item::before {
        content: '📌';
        margin-right: 10px;
    }

    .list-group-item:nth-child(2)::before { content: '📝'; }
    .list-group-item:nth-child(3)::before { content: '📊'; }
    .list-group-item:nth-child(4)::before { content: '🌍'; }
    .list-group-item:nth-child(5)::before { content: '🏢'; }
    .list-group-item:nth-child(6)::before { content: '📂'; }
    .list-group-item:nth-child(7)::before { content: '📜'; }
    .list-group-item:nth-child(8)::before { content: '🔄'; }
    .list-group-item:nth-child(9)::before { content: '⬇️'; }
    .list-group-item:nth-child(10)::before { content: '🚫'; }
    .list-group-item:nth-child(11)::before { content: '📢'; }
    .list-group-item:nth-child(12)::before { content: '🏆'; }
    .list-group-item:nth-child(14)::before { content: '⚖️'; }
    .list-group-item:nth-child(15)::before { content: '👤'; }
    .list-group-item:nth-child(16)::before { content: '🔑'; }
    .list-group-item:nth-child(17)::before { content: '🕵️'; }
    .list-group-item:nth-child(18)::before { content: '🔍'; }
    .list-group-item:nth-child(19)::before { content: '👷'; }

    .list-group-item.active {
        background: #007bff;
        color: #fff;
        font-weight: bold;
        transform: translateX(5px);
    }

    .list-group-item.active::before {
        content: '✔️';
    }

    .header {
        background-color: #007bff;
        color: white;
        padding: 15px 0;
    }

  </style>
</head>
<body>
<div class="wrapper">
<header class="header shadow-sm border-bottom" style="background: #004b8d;">
  <div class="container">
    <div class="row align-items-center py-3">
      <div class="col-md-8 d-flex align-items-center">
        <img src="/ETender/assets/images/tn-gov-logo.png" alt="TN Logo" style="height: 50px; margin-right: 15px;">
        <div>
          <h4 class="mb-0 text-white fw-bold">Government of Tamil Nadu</h4>
          <h6 class="text-white-50 mb-0">eProcurement System - Tender Management Portal</h6>
        </div>
      </div>
      <div class="col-md-4 text-end">
        <nav class="d-inline-block me-3">
          <a href="#" class="text-white text-decoration-none me-3 fw-semibold">Home</a>
          <a href="#" class="text-white text-decoration-none me-3 fw-semibold">Contact Us</a>
          <a href="#" class="text-white text-decoration-none fw-semibold">Sitemap</a>
        </nav>
        <button class="btn btn-warning btn-sm fw-bold">Logout</button>
      </div>
    </div>
  </div>
</header>



  <div class="container-fluid mt-4">
    <div class="row">
      <!-- Sidebar -->
      <aside class="col-md-3 sidebar">
        <h5>Menu</h5>
        <ul class="list-group">
          <li class="list-group-item"><a href="#">Publish Tenders</a></li>
          <li class="list-group-item"><a href="../officials/mis_reports.php">MIS Reports</a></li>
          <li class="list-group-item"><a href="../uploads/tenders/tender_location.php">Tenders by Location</a></li>
          <li class="list-group-item"><a href="../uploads/tenders/tender_organisation.php">Tenders by Organisation</a></li>
          <li class="list-group-item"><a href="../tenders/classification.php">Tenders by Category</a></li>
          <li class="list-group-item"><a href="../uploads/tenders/tenders_archive.php">Archived Tenders</a></li>
          <li class="list-group-item"><a href="../uploads/tenders/tender_status.php">Tender Status</a></li>
          
          <li class="list-group-item"><a href="#">Downloads</a></li>
          <li class="list-group-item"><a href="../uploads/tenders/debarment_list.php">Blacklisted Bidders</a></li>
          <li class="list-group-item"><a href="#">Latest Announcements</a></li>
          <li class="list-group-item"><a href="#">Awards & Recognitions</a></li>
          <li class="list-group-item"><a href="../uploads/tenders/tender_cum_auction.php">Tender & Auction Details</a></li>
          <li class="list-group-item"><a href="../users/bidder_enrollment.php">Bidder Registration</a></li>
          <li class="list-group-item"><a href="#">Generate / Forgot Password?</a></li>
          <li class="list-group-item"><a href="#">Find My Nodal Officer</a></li>
          <li class="list-group-item"><a href="#">Advanced Search</a></li>
          <li class="list-group-item"><a href="#">Help For Contractors</a></li>
        </ul>
      </aside>

      <!-- Main Content -->
      <main class="col-md-9">
        <h3>Welcome to E-Tender System</h3>
        <p>The E-Tender System of Tamil Nadu enables the Tenderers to download the Tender Schedule free of cost and then submit the bids online through this portal.</p>

        <div class="card mt-4">
          <div class="card-header bg-dark text-white">Latest Tenders</div>
          <div class="card-body">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Reference No</th>
                  <th>Closing Date</th>
                  <th>Bid Opening Date</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  $tenders = $conn->query("SELECT title, reference_no, closing_date, bid_opening_date FROM tenders ORDER BY closing_date DESC LIMIT 10");
                  while ($row = $tenders->fetch_assoc()) {
                      echo "<tr>
                              <td>{$row['title']}</td>
                              <td>{$row['reference_no']}</td>
                              <td>{$row['closing_date']}</td>
                              <td>{$row['bid_opening_date']}</td>
                            </tr>";
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card mt-4">
          <div class="card-header bg-danger text-white">Latest Corrigendums</div>
          <div class="card-body">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Reference No</th>
                  <th>Closing Date</th>
                  <th>Bid Opening Date</th>
                </tr>
              </thead>
              <tbody>
                <tr><td colspan="4" class="text-center">No Corrigendums Found.</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <footer class="site-footer text-center">
    <p>Visitor No: 6644721</p>
    <p>Contents owned and maintained by concerned Departments in coordination with Finance Department and Information Technology Department, Government of Tamil Nadu</p>
    <p>Designed, Developed and Hosted by National Informatics Centre</p>
    <p>&copy; 2025 Tenders NIC, All rights reserved.</p>
  </footer>
</div>
</body>
</html>
