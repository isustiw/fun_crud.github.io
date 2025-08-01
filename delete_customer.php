<?php
require_once("customer_function.php");
$id = $_GET['id'] ?? null;
if($id !== null)
{
    // echo "<h1>This is id: ".$id."</h1>";
    deleteCustomer($id);
}
else
{
    echo "<h1>ไม่พบ ID ที่ต้องการลบ</h1>";
}

?>

ลบข้อมูลเรียบร้อยแล้ว

<a href="show_all.php">กลับ</a>