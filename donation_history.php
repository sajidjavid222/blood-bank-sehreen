<!DOCTYPE html>
<html>
<head>
    <title>Add Donation History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 w-50">
        <h2>Add Donation Record</h2>
        <form action="save_history.php" method="POST">
            <div class="mb-3">
                <label>Donor Name</label>
                <input type="text" name="donor_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Donation Date</label>
                <!-- type date rakha hai taaki calendar aa jaye -->
                <input type="date" name="donation_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Units Donated</label>
                <input type="number" name="units" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn btn-info text-white">Save Record</button>
            <a href="history_list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>