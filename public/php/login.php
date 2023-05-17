<?php 
// la valeur 'nom' a traver la methode post
$Email=$_POST['Email'];
$password=$_POST['password'];
//connection
// Database connection
$conn = new mysqli('localhost','root','','application');
if($conn->connect_error){
    echo "$conn->connect_error";
    die("Connection Failed : ". $conn->connect_error);
} else {
// ordre sql to db
 $sql="INSERT INTO users(Email,password) VALUES ('$Email','$password')";
// effectue une requête sur une base de données MySQL.return  result of the request $sql SQL query string and MySQL connection to use $con ::SELECT, SHOW, DESCRIBE, or EXPLAIN
$EXquery=mysqli_query($conn,$sql);
if (isset($EXquery)) {

	header("location:layouts.home");
}else{
	echo "<h1>you are not connected </h1>";
	
}
}
 ?>