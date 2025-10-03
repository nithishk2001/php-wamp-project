<?php
session_start();

// Generate a simple captcha
$captcha_code = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789"), 0, 6);
$_SESSION["captcha"] = $captcha_code;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tender Status</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/eprocurement/assets/css/tender_status.css">
    <style>
        .container { max-width: 900px; margin-top: 20px; }
        .captcha-img { font-size: 20px; font-weight: bold; letter-spacing: 3px; background: #f1f1f1; padding: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h4 class="mb-3">Tender Status</h4>
    
    <form action="search_tenders.php" method="POST">
        
        <!-- Search Criteria I -->
        <div class="border p-3 mb-3">
            <h5>Search Criteria I</h5>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Tender Status#</label>
                    <select class="form-select" name="tender_status" required>
                        <option value="">-Select-</option>
                        <option value="Open">Open</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keyword</label>
                    <input type="text" class="form-control" name="keyword">
                </div>
            </div>
            
            <div class="row mt-2">
                <div class="col-md-6">
                    <label class="form-label">From Date</label>
                    <input type="date" class="form-control" name="from_date">
                </div>
                <div class="col-md-6">
                    <label class="form-label">To Date</label>
                    <input type="date" class="form-control" name="to_date">
                </div>
            </div>
        </div>

        <!-- Search Criteria II -->
        <div class="border p-3 mb-3">
            <h5>Search Criteria II</h5>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Organisation#</label>
                    <select class="form-select" name="organisation">
                        <option value="">-Select-</option>
                        <option value="Govt">Government</option>
                        <option value="Private">Private</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tender Ref.No #</label>
                    <input type="text" class="form-control" name="tender_ref_no">
                </div>
            </div>
            
            <div class="row mt-2">
                <div class="col-md-6">
                    <label class="form-label">Department</label>
                    <select class="form-select" name="department">
                        <option value="">-Select-</option>
                        <option value="IT">IT</option>
                        <option value="Civil">Civil</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Published From</label>
                    <input type="date" class="form-control" name="published_from">
                </div>
            </div>
        </div>

        <!-- Search Criteria III -->
        <div class="border p-3 mb-3">
            <h5>Search Criteria III</h5>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Tender ID *</label>
                    <input type="text" class="form-control" name="tender_id">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Enter Captcha *</label>
                    <input type="text" class="form-control" name="captcha" required>
                    <div class="captcha-img mt-2"><?php echo $_SESSION["captcha"]; ?></div>
                    <a href="tender_status.php" class="btn btn-link">Refresh</a>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Search</button>
        <button type="reset" class="btn btn-secondary">Clear</button>
    </form>
</div>

</body>
</html>
