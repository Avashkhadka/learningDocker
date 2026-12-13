<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST["name"];


    $conn = mysqli_connect("localhost", "root", "", "college");
    if (!$conn) {
        die("failed." . mysqli_connect_error());
    }
    $sql = "SELECT * FROM student where name = '$name'";
    $res = mysqli_query($conn, $sql);
    if ($res) {

        if (mysqli_num_rows($res) > 0) {
            http_response_code(409);
            echo json_encode(["Message" => "name exists"]);
        } else {
            http_response_code(200);
            echo json_encode(["Message"=>"name is available"]);
        }
    }
}




?>