<!DOCTYPE html>
<html>
<head>
    <title>Add Hospital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 w-50">
        <h2>Add New Hospital</h2>
        <!-- form data save_hospital.php pe jayega -->
        <form action="save_hospital.php" method="POST">
            <div class="mb-3">
                <label>Hospital Name</label>
                <!-- required lagaya hai taaki field khali na chhoote -->
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>City</label>
                <input type="text" name="city" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Contact Number</label>
                <input type="text" name="contact_number" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn btn-success">Save Hospital</button>
            <a href="hospital_list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>