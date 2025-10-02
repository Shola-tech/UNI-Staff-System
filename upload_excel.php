<!DOCTYPE html>
<html>
<head>
    <title>Upload Staff Excel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Upload Nominal Roll Excel Sheet</h3>
    <form action="upload_action.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="excelFile" class="form-label">Select Excel File (.xlsx)</label>
            <input class="form-control" type="file" name="excelFile" accept=".xlsx" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload and Import</button>
    </form>
</body>
</html>
