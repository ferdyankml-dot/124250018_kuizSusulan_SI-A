<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "pesan";

$konek = mysqli_connect("localhost","root","","pesan");

if(!$konek){
    die("konek eror".mysqli_connect_error());
}
