<?php

include "config.php";

function clean($data){
    global $conn;
    return mysqli_real_escape_string($conn,trim($data));
}

?>