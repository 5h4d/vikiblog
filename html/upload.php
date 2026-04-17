<?php
    require 'secret.php';
    require 'vendor/autoload.php';
    use Intervention\Image\ImageManager as Image;
    if (!isset($_COOKIE["admin"]) || $_COOKIE["admin"] !== $hash) {
        die('no asi ne ne');
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fileType = strtolower(pathinfo($_FILES["uploadFile"]["name"], PATHINFO_EXTENSION));
        $targetDir = ((in_array($fileType, ["html", "php"])) ? "blog/" : "gallery/");
        $final = $targetDir . (($targetDir === "blog/") ? date('Y-m-d-') : "") . basename($_FILES["uploadFile"]["name"]);
        move_uploaded_file($_FILES["uploadFile"]["tmp_name"], $final);
        if ($targetDir !== "blog/") {
            if (!empty($_POST["desc"])) file_put_contents($final . ".txt", $_POST["desc"]);
            $maxDim = 960;
            $img = Image::imagick()->read($final);
            $img->scaleDown($maxDim, $maxDim);
            $img->save($final);
        }
    }
?>

<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>daj subori</title>
    </head>
    <body>
        <button onclick='location.href="index.php"' style="position: fixed; top: 5; right: 5; font-size: 20px">⌂</button>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="uploadFile" id="uploadFile">
            <input type="text" name="desc" id="desc">
            <input type="submit" value="go" name="submit">
        </form>
    </body>
</html>
