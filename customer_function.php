<?php
function CreateMysql()
{
    $host     = "localhost";
    $db       = "text_x";
    $user     = "root";
    $pass     = "";
    $charset  = "utf8mb4";
    
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    
    try {
        $pdo = new PDO($dsn, $user, $pass);
        // ตั้งค่าการ throw exception ถ้า error
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
        // echo "เชื่อมต่อฐานข้อมูลสำเร็จ
        return $pdo;
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}

function insertNewCustomer($name, $surname, $phone, $email)
{

    $pdo = CreateMysql();
    
    $sql = "INSERT INTO customers (name, surname, phone, email)
            VALUES (:name, :surname, :phone, :email)";

    $stmt = $pdo->prepare($sql);
    if(!$stmt)
        {
            die("Prepare failed: ". implode(" ", $pdo->errorInfo()));
        }

    $success = $stmt->execute([
        ':name' => $name,
        ':surname' => $surname,
        ':phone' => $phone,
        ':email' => $email,
    ]);

    if(!$success)
    {
        die("Execute failed: ". implode(" ", $stmt->errorInfo()));
    }
    
    
    $pdo = null;
    
    return $success;
}


function getAllCustomer()
{
    $pdo = CreateMysql();

    $sql = "SELECT * FROM customers ORDER BY id";
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute();

    $customers = array();
    if($stmt->rowCount() > 0)
    {
        while($row = $stmt->fetch(PDO::FETCH_ASSOC))
        {
            $customers[] = $row;
        }
    }

    $pdo = null;

    return $customers;
}

function updateCustomer($id, $name, $surname, $phone, $email)
{

    $pdo = CreateMysql();
    
    $sql = "UPDATE customers SET name=:name,
                                 surname=:surname,
                                 phone=:phone,
                                 email=:email WHERE id=:id";

    // prepared statement ส่งคำสั่งในตัว SQL คุ้นเคยก่อน (นำ SQL ไป complie ก่อน)
    $stmt = $pdo->prepare($sql); 
    if(!$stmt)
    {
        die("Prepare failed: ". implode(" ", $pdo->errorInfo()));
    }


    // ผูกค่ากับ parameter
    $success = $stmt->execute([
        ':id'      => $id,
        ':name'    => $name,
        ':surname' => $surname,
        ':phone'   => $phone,
        ':email'   => $email,
    ]);

    if(!$success)
    {
        die("Execute failed: ". implode(" ", $stmt->errorInfo()));
    }
    
    
    $pdo = null;
    
    return $success;
}

function getCustomerById($id)
{
    try {
        $pdo = CreateMysql();

        $sql = "SELECT * FROM customers WHERE id = :id";
    
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $customers = array();
        while($row = $stmt->fetch(PDO::FETCH_ASSOC))
        {
            $customers[] = $row;
        }
    } catch (PDOException $e) {
        echo "getCustomerById function is faild:" . $e->getMessage();
    }
    

    $pdo = null;

    return $customers;
}

function deleteCustomer($id)
{
    $pdo = CreateMysql();

    $sql = "DELETE FROM customers WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $pdo = null;
}
function searchCustomerByName($name_search)
{
    // % AND '1' = '1' UNION SELECT * , 1, 1, 1 FROM `users` WHERE '1' = '1'
    try {
        $pdo = CreateMysql();

        $sql = "SELECT * FROM customers WHERE `name` LIKE :name_search"; // เขียนแบบนี้ไม่ดีแน่ injection
    
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':name_search' => "%$name_search%"]);

        $customers = array();
        if($stmt->rowCount() > 0)
        {
            while($row = $stmt->fetch(PDO::FETCH_ASSOC))
            {
                $customers[] = $row;
            }
        }
    } catch (PDOException $e) {
        echo "getCustomerById function is faild:" . $e->getMessage();
    }
    

    $pdo = null;

    return $customers;
}
?>