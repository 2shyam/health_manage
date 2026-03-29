<?php
$conn = new mysqli('localhost','root','','healthdb');
if(!$conn){
    echo "Error!: {$conn->connect_error}";
}
?>