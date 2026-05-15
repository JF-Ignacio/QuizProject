<?php

$connDB= mysqli_connect("localhost", "root", "", "periodicDB");

if(!$connDB) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>