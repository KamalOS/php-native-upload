<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP File Uploads</h1>
    <form method="POST" enctype="multipart/form-data" action="process-form.php">

        <!-- value in bytes -->
        <!-- <input type="hidden" name="MAX_FILE_SIZE" value="1048576"> -->

        <label for="image">Image file</label><br>
        <input type="file" id="image" name="image">

        <br><br>

        <label for="file2">Another file</label><br>
        <input type="file" id="file2" name="file2">

        <br><br>
        <button>Upload</button>
    </form>
</body>

</html>