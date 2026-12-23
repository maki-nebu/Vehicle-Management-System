<?php
// Simple upload test script
echo "<h2>PHP Upload Configuration Test</h2>";

echo "<h3>PHP Settings:</h3>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "<br>";
echo "file_uploads: " . (ini_get('file_uploads') ? 'Enabled' : 'Disabled') . "<br>";
echo "memory_limit: " . ini_get('memory_limit') . "<br>";

echo "<h3>Directory Permissions:</h3>";
$uploadDir = __DIR__ . '/public/uploads/Setting';
echo "Upload directory: $uploadDir<br>";
echo "Exists: " . (file_exists($uploadDir) ? 'YES' : 'NO') . "<br>";
echo "Writable: " . (is_writable($uploadDir) ? 'YES' : 'NO') . "<br>";

if (isset($_FILES['test_file'])) {
    echo "<h3>Upload Attempt:</h3>";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    
    if ($_FILES['test_file']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['test_file']['tmp_name'];
        $name = time() . '-' . $_FILES['test_file']['name'];
        $destination = $uploadDir . '/' . $name;
        
        if (move_uploaded_file($tmpName, $destination)) {
            echo "<p style='color: green;'>✅ SUCCESS! File uploaded to: $destination</p>";
        } else {
            echo "<p style='color: red;'>❌ FAILED to move file!</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Upload error code: " . $_FILES['test_file']['error'] . "</p>";
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE in form',
            UPLOAD_ERR_PARTIAL => 'File only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write to disk',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension',
        ];
        echo "<p>" . ($errors[$_FILES['test_file']['error']] ?? 'Unknown error') . "</p>";
    }
}
?>

<h3>Test Upload:</h3>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="test_file" accept="image/*">
    <button type="submit">Upload Test</button>
</form>

<p><a href="javascript:history.back()">← Go Back</a></p>
