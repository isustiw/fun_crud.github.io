<?php
    require_once("customer_function.php");
    session_start();

    $isEdit = false;
    if(isset($_GET['action']) and $_GET['action'] == "edit")
    {
        $isEdit = true;
        $id = $_GET['id'];
        $customer = getCustomerById($id);
        // print_r($customer);
        if(count($customer) > 0)
        {
            $name    = $customer[0]['name'];
            $surname = $customer[0]['surname'];
            $phone   = $customer[0]['phone'];
            $email   = $customer[0]['email'];
    
            // setcookie("name", $name, time() + 300, "/");
            // setcookie("surname", $surname, time() + 300, "/");
            // setcookie("phone", $phone, time() + 300, "/");
            // setcookie("email", $email, time() + 300, "/");

            $_SESSION["name"] = $name;
            $_SESSION["surname"] = $surname;
            $_SESSION["phone"] = $phone;
            $_SESSION["email"] = $email;


        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MM's Bag</title>
</head>
<body>
    <?php
        if(isset($_GET['return']) and $_GET['return'] == 1)
        {
            echo "<p style='color: red;'>กรุณากรอกชื่อด้วยค่ะ</p>";
            // if(isset($_COOKIE['name']) and $_COOKIE['name'] != "")
        }
        else if(isset($_GET['return']) and $_GET['return'] == 2)
        {
            echo "<p style='color: red;'>กรุณากรอกนามสกุลด้วยค่ะ</p>";
        }
        else if(isset($_GET['return']) and $_GET['return'] == 3)
        {
            echo "<p style='color: red;'>กรุณากรอกเบอโทรศัพท์ด้วยค่ะ</p>";
        }
        else if(isset($_GET['return']) and $_GET['return'] == 4)
        {
            echo "<p style='color: red;'>กรุณากรอกอีเมลด้วยค่ะ</p>";
        }
        else if(isset($_GET['return']) and $_GET['return'] == 5)
        {
            echo "<p style='color: red;'>email ไม่ถูก format นะคะนะคะ</p>";
        }
        
    ?>

    <?php
    if($isEdit)
    {
        echo "<h1>Update Customer</h1>";
    }
    else
    {
        echo "<h1>insert new Customer</h1>";
    }
    ?>
    

    <?php
    if($isEdit)
    {
        echo "<form action='update_action.php' method='post'>";
    }
    else
    {        
        echo "<form action='insert_action.php' method='post'>";
    }
    ?>
        <ul>
            <?php
                if($isEdit)
                {
                    echo "<input type='hidden' name='id' id='' value='$id';>";
                }
            ?>
            <li>name <input type="text" name="name" id="" value="<?php echo       $_SESSION['name'] ?? '' ?>"></li>
            <li>surname <input type="text" name="surname" id="" value="<?php echo $_SESSION['surname'] ?? '' ?>"></li>
            <li>phone <input type="text" name="phone" id="" value="<?php echo     $_SESSION['phone'] ?? '' ?>"></li>
            <li>email <input type="text" name="email" id="" value="<?php echo     $_SESSION['email'] ?? '' ?>"></li>
            <li><input type="submit" value="SAVE" name="submit"></li>
        </ul>
    </form>

    <?php
    // ลบ cookie หลังใช้แล้ว (เพราะข้อมูลถูกแสดงไปแล้ว)
    // setcookie("name", "", time() - 3600, "/");
    // setcookie("surname", "", time() - 3600, "/");
    // setcookie("phone", "", time() - 3600, "/");
    // setcookie("email", "", time() - 3600, "/");
    
    $_SESSION["name"] = "";
    $_SESSION["surname"] = "";
    $_SESSION["phone"] = "";
    $_SESSION["email"] = "";
    ?>

    
</body>
</html>