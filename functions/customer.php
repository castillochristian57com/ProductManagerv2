<?php

include 'connectdb.php';

function getAllCustomer(){
    $conn = Connect();

    $query = 'SELECT * FROM customer';
    $result = $conn->query($query); 
    $data=[]; //data set
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

function findCustomer($find){
    $conn = Connect();

    $query = "SELECT * FROM customer WHERE cus_lname LIKE '%$find%'";
    $result = $conn->query($query); 
    $data=[]; //data set
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

function deleteCustomer($ccode){
    $conn = Connect();

    $query = "DELETE FROM customer WHERE cus_code='$ccode'";
    $result = $conn->query($query); 
    $conn->close();
    if($result) return true; 
    
    return false;
}
function addCustomer($ccode, $lname, $fname, $initial, $areacode, $phone, $balance){
    $conn = Connect();

    $query = "INSERT INTO customer
                (cus_code, cus_lname, cus_fname, cus_initial, cus_areacode, cus_phone, cus_balance)
                VALUES
                ('$ccode','$lname','$fname','$initial','$areacode','$phone','$balance')";
    $result = $conn->query($query); 
    $conn->close();
    if($result) return true; 
    
    return false;
}
