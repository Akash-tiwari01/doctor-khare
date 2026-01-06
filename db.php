<?php 

    // $password = "ramesh@1234";
    // $user = "hrntechs_ramesh";
    // $host = "localhost";
    // $database = "hrntechs_khare";

    $password="";
    $user="root";
    $host="localhost";
    $database="drshivam";

    $conn = new mySqli($host, $user, $password, $database);

    if($conn->connect_error)
    {
        die("connection Failed ". $conn->connect_error );
    }


    return ($conn);

?>