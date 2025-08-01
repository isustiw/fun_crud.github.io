<?php
require_once("customer_function.php");
$customers = getAllCustomer();
// print_r($customers);
if(count($customers) > 0)
{
    echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr>";
        $keys = array_keys($customers[0]);
        // print_r($keys);
        for($i = 0; $i < count($keys); $i++)
        {
            $key = $keys[$i];
            echo "<th>$key</th>";        
        }
        echo "<th>"."แก้ไข"."</th>";
        echo "<th>"."ลบ"."</th>";
        echo "</tr>";

        for($i = 0; $i < count($customers); $i++)
        {
            if($i % 2 == 0)
            {   
                echo "<tr style='background-color:#cccccc;'>";
            }
            else
            {
                echo "<tr>";
            }

            for($j = 0; $j < count($keys); $j++)
            {
                $key = $keys[$j];
                echo "<td>".$customers[$i][$key]."</td>";
            }
            $id = $customers[$i]['id'];
            echo "<td><a href='insert_form.php?action=edit&id=$id'>แก้ไข</a></td>";
            echo "<td><button onclick='confirmDelete($id)'>ลบ</button></td>";
            
            echo "</tr>";
        }
    echo "</table>";
}
?>