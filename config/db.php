<?php
/*
Author: Md. Masud Ali Reza
*/
// $conn = mysqli_connect("localhost","tgn24_tucyl","{a7Sx.#Mr2%*","tgn24_tucyl");
// $con = mysqli_connect("localhost","tgn24_tucyl","{a7Sx.#Mr2%*","tgn24_tucyl");
// // Check connection
// if (mysqli_connect_errno())
//   {
//   echo "Failed to connect to MySQL: " . mysqli_connect_error();
//   }

$host = "localhost"; 
$user = "root"; 
$password = ""; 
$dbname = "tgn24_tucyl"; 

$conn = mysqli_connect($host, $user, $password,$dbname);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

?>