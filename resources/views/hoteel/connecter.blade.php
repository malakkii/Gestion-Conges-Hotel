<?php
$Name=$_GET['Name'];
$Email=$_GET['Email'];
$Phone=$_GET['Phone'];
$Message=$_GET['Message'];
//connection
// Database connection
$conn = new mysqli('localhost','root','','application');
if($conn->connect_error){
    echo "$conn->connect_error";
    die("Connection Failed : ". $conn->connect_error);
} else {
    $stmt = $conn->prepare("insert into contact(Name,Email, Phone,Message) values(?, ?, ?, ?)");
    $stmt->bind_param("ssss", $Name,$Email,$Phone,$Message);
    $execval = $stmt->execute();
    echo $execval;
    echo "sent successfully";
    $stmt->close();
    $conn->close();
}