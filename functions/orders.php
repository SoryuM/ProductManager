<?php

    include 'connectdb.php';

    function getAllOrders() {
        $conn = Connect();
        $query = 'SELECT * FROM  invoice INNER JOIN customer on invoice.cus_code=customer.cus_code ';
        $result = $conn->query($query);

        $data = [];
        
        while ($row = $result->fetch_assoc()){
            $data[] = $row;
        }

        return $data;
    }
?>