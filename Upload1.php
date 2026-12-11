<?php
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["myfile"]) && $_FILES["myfile"]["error"] === UPLOAD_ERR_OK) {
        $dir = "uploads/";
        if (!is_dir($dir)) { mkdir($dir); }
        $target = $dir . basename($_FILES["myfile"]["name"]);
        if (move_uploaded_file($_FILES["myfile"]["tmp_name"], $target)) {
            $message = "File uploaded successfully!";
        } else {
            $message = "Sorry, there was an error saving the file.";
        }
    } else {
        $message = "No file uploaded or an error occurred.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Upload File</title></head>
<body>
    <h2>Upload a File</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="myfile">
        <input type="submit" value="Upload">
    </form>
    <p><?php echo $message; ?></p>
</body>
</html>
