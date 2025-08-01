<?php
function CreateMysql()
{
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "text_x";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error)
    {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->query('SET NAMES UTF8');
    return $conn;
}

function insertNewCustomer($name, $surname, $phone, $email)
{

    $conn = CreateMysql();
    
    $sql = "INSERT INTO customers (id, name, surname, phone, email)
            VALUES (0, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if(!$stmt)
        {
            die("Prepare failed: ". implode(" ", $conn->errorInfo()));
        }
    $stmt->bind_param("ssss", $name, $surname, $surname, $phone, $email);

    $isSuccess = false;
    if($stmt->execute() === true)
    {
        $isSuccess = true;
    }
    else
    {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
    
    return $isSuccess;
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

    $conn = CreateMysql();
    
    $sql = "UPDATE customers SET name=?,
                                 surname=?,
                                 phone=?,
                                 email=? WHERE id=?";

    // prepared statement ส่งคำสั่งในตัว SQL คุ้นเคยก่อน (นำ SQL ไป complie ก่อน)
    $stmt = $conn->prepare($sql); 
    if(!$stmt)
    {
        die("Prepare failed: ". implode(" ", $conn->errorInfo()));
    }
    $stmt->bind_param("ssssi", $name, $surname, $phone, $email, $id);

    $isSuccess = false;
    if($stmt->execute() === true)
    {
        $isSuccess = true;    
    }
    
    
    $conn->close();
    
    return $isSuccess;
}
function getCustomerById($id)
{
    try {
        $conn = CreateMysql();

        $sql = "SELECT * FROM customers WHERE id = ?"; // เขียนแบบนี้ไม่ดีแน่ injection
    
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("id", $id);
        $stmt->execute();

        $stmt->bind_result($id, $name,$surname, $phone, $email, $insert_time);
        
        $customers = array();
        while($stmt->fetch())
        {
            $customers_row = array("id"=>$id, "name"=>$name,"phone"=>$phone, "email"=>$email,"insert_time"=>$insert_time);
            array_push($customers, $customers_row);
        }
        
    } catch (PDOException $e) {
        echo "getCustomerById function is faild:" . $e->getMessage();
    }
    

    $conn->close();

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