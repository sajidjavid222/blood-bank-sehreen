<!DOCTYPE html>
<html>
<head>
    <title>Blood Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 w-50">
        <h2>Request Blood</h2>
        <!-- form create kiya hai blood request lene ke liye -->
        <form action="save_request.php" method="POST">
            <div class="mb-3">
                <label>Patient Name</label>
                <input type="text" name="patient_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Blood Group Needed</label>
                <select name="blood_group" class="form-control" required>
                    <option value="A+">A+</option>
                    <option value="B+">B+</option>
                    <option value="O+">O+</option>
                    <option value="AB+">AB+</option>
                    <option value="A-">A-</option>
                    <option value="B-">B-</option>
                    <option value="O-">O-</option>
                    <option value="AB-">AB-</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Hospital Name</label>
                <input type="text" name="hospital_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Contact Number</label>
                <input type="text" name="contact" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn btn-danger">Submit Request</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>