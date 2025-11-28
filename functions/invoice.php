<?php

include 'connectdb.php';

function getAllInvoices(){
    $conn = Connect();

    $query = "SELECT 
    v.inv_number, CONCAT(customer.cus_fname, ' ', customer.cus_lname) AS fullname,
    v.inv_date,
    FORMAT (v.inv_subtotal, 2) AS inv_subtotal,
    FORMAT (v.inv_tax, 2) AS inv_tax, 
    FORMAT (v.inv_total, 2) AS inv_total
FROM invoice AS v
INNER JOIN customer 
    ON v.cus_code = customer.cus_code;";
    $result = $conn->query($query); 
    $data=[]; //data set
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}
