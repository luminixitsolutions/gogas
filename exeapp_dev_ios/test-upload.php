<!DOCTYPE html>
<html>
<head>
    <title>File Upload Form</title>
</head>
<body>

<h2>Upload Files</h2>

<form action="upload_process.php" method="POST" enctype="multipart/form-data">

    <!-- Single Image -->
    <label>Upload Single Image:</label><br>
    <input type="file" name="single_image" accept="image/*" required><br><br>

    <!-- Multiple Images -->
    <label>Upload Multiple Images:</label><br>
    <input type="file" name="multiple_images[]" accept="image/*" multiple required><br><br>

    <!-- PDF Upload -->
    <label>Upload PDF File:</label><br>
    <input type="file" name="pdf_file" accept="application/pdf" required><br><br>

    <button type="submit" name="submit">Upload</button>

</form>

</body>
</html>