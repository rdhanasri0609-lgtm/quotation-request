<?php

include("config.php");

echo "<pre>";
print_r($_POST);
print_r($_FILES);
echo "</pre>";
exit;


// Generate Reference ID
$reference_id = "RR-" . date("Y") . "-" . rand(1000,9999);

// Receive Form Data
$full_name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$company = $_POST['company'];
$requirement_type = $_POST['requirement_type'];
$product_name = $_POST['product_name'];
$quantity = $_POST['quantity'];
$delivery_date = $_POST['delivery_date'];
$description = $_POST['description'];

$file_name = "";

// Upload File
if(isset($_FILES['drawing_file']) && $_FILES['drawing_file']['error']==0){

    $targetFolder="../uploads/";

    $file_name=time()."_".basename($_FILES["drawing_file"]["name"]);

    move_uploaded_file(
        $_FILES["drawing_file"]["tmp_name"],
        $targetFolder.$file_name
    );

}

// Default Status
$status="Pending";

// Insert Data
$sql="INSERT INTO quotation_requests
(reference_id,full_name,email,phone,company,requirement_type,
product_name,quantity,delivery_date,description,file_name,status)

VALUES

(?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt=$conn->prepare($sql);

$stmt->bind_param(
"sssssssissss",
$reference_id,
$full_name,
$email,
$phone,
$company,
$requirement_type,
$product_name,
$quantity,
$delivery_date,
$description,
$file_name,
$status
);

if($stmt->execute()){

    echo "SUCCESS";
    echo "<br>";
    echo "Reference ID : ".$reference_id;

}
else{

    die("SQL Error : ".$stmt->error);

}

$stmt->close();
$conn->close();

?>