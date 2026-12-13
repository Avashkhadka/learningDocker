<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_FILES["myfile"]['name'];
    $tmp_name = $_FILES["myfile"]['tmp_name'];
    $size = $_FILES["myfile"]['size'];
    $type = $_FILES["myfile"]['type'];
    $uploadDir = "uploads/" . $name;
    $err = 0;
    $message = "";
    if (!is_dir("uploads")) {
        mkdir("uploads");
    }
    $accpetArray = ["image/jpg", "image/jpeg","image/png"];

    if (in_array($type, $accpetArray)) {
        if ($size < 500 * 1024) {
            if (!move_uploaded_file($tmp_name, $uploadDir)) {
                $message = "somthing went wrong";
                $err = 1;

            }
        } else {
            $message = "size large";
            $err = 1;

        }
    } else {
        $message = "not availabel";
        $err = 1;
    }



}

if (!$err) {

    $conn = mysqli_connect("localhost", "root", "", "college");
    if (!$conn) {
        die("failed." . mysqli_connect_error());
    }
    $sql = "UPDATE student set address='$uploadDir' where id = 1";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        $message = "success uploaded";
    }
}




?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST" enctype="multipart/form-data">
        <input type="file" name="myfile" id="">
        <button type="submit">submit</button>

        <?php
        if (isset($message)) {
            echo $message,$type,$size;
        }
        ?>
    </form>

</body>

</html>