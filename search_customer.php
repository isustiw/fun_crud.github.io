<?php 
    require_once("customer_function.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MM's Bag</title>
</head>
<body>
    <h1>Customers ของเราทั้งหมด</h1>
    <form action="search_customer.php" method="post">
        search: <input type="text" name="text_to_search" id="" value="%">
        <input type="submit" value="SEARCH" name="btn">
    </form>
    <br>
    <br>
    <?php
    if(isset($_POST['btn']))
    {
        $name = trim($_POST['text_to_search']);
        $customers = searchCustomerByName($name);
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
    }
    else
    {
        echo "กรุณากดปลุ่ม Search ค่ะ";
    }
        

?>
        <a href='index.php'>กลับ</a>


<script>
    function confirmDelete(id)
    {
        let r = confirm("คุณจะลบ id: " + id + " จริงๆเหรอ");
        if (r == true)
        {
            window.open(`delete_customer.php?id=${id}`,"_self");
            
        } 
        else
        {
            
        }
    }
</script>
</body>
</html>