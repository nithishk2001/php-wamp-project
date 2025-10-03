<!DOCTYPE html>
<html>
<head>
    <title>Debarment List</title>
    <link rel="stylesheet" href="/ETender/assets/css/debarment_list.css"> <!-- Custom CSS -->
</head>
<body>
    <h2 class="title">Debarment List</h2>
    
    <div class="search-box">
        <label for="search_by"><strong>Search By</strong></label>
        <select id="search_by" name="search_by">
            <option value="login_id">Login ID</option>
            <option value="pan_number">PAN Number</option>
        </select>
    </div>

    <div class="tabs">
        <button>Product Category</button>
        <button>Tender Category</button>
        <button>Organisation</button>
        <button>Against Portal</button>
        <button>Search</button>
    </div>

    <table class="debarment-table">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Bidder Name</th>
                <th>Login ID</th>
                <th>Product Category</th>
                <th>Start Date</th>
                <th>End Date</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6" class="no-records">No Records found.</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
