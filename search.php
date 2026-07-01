<?php

header("Content-Type: application/json; charset=UTF-8");

include("db.php");

$response = [];

if (!isset($_POST['mobile'])) {
    echo json_encode($response);
    exit;
}

$mobile = trim($_POST['mobile']);

if ($mobile == "") {
    echo json_encode($response);
    exit;
}

/*
Exact Search
*/

$sql = "SELECT * FROM users WHERE mobile = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s",$mobile);

$stmt->execute();

$result = $stmt->get_result();

while($row = $result->fetch_assoc()){

    $response[] = [

        "name"=>$row["name"],

        "mobile"=>$row["mobile"],

        "address"=>$row["address"],

        "pincode"=>$row["pincode"],

        "city"=>$row["city"]

    ];

}

echo json_encode($response,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);

$conn->close();

?>