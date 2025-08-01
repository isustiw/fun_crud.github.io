<?php
require_once("customer_function.php");
session_start();

// กัน HACK
if(!isset($_POST['submit'])) 
{
    header("location:insert_form.php");
}
    
$id      = trim($_POST['id']) ?? '';
$name    = trim($_POST['name']) ?? '';
$surname = trim($_POST['surname']) ?? '';
$phone   = trim($_POST['phone']) ?? '';
$email   = trim($_POST['email']) ?? '';

// setcookie("name", $name, time() + (60 * 5), "/");
// setcookie("surname", $surname, time() + (60 * 5), "/");
// setcookie("phone", $phone, time() + (60 * 5), "/");
// setcookie("email", $email, time() + (60 * 5), "/");

$_SESSION["id"] = $id;
$_SESSION["name"] = $name;
$_SESSION["surname"] = $surname;
$_SESSION["phone"] = $phone;
$_SESSION["email"] = $email;

if($name == "")
{
    header("location:insert_form.php?return=1");
    exit;
}

if($surname == "")
{
    header("location:insert_form.php?return=2");
    exit;
}

if($phone == "")
{
    header("location:insert_form.php?return=3");
    exit;
}

if($email == "")
{
    header("location:insert_form.php?return=4");
    exit;
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
    header("location:insert_form.php?return=5");
    exit;
}

$isSuccess = updateCustomer($id, $name, $surname, $phone, $email);

// remove all session variables
session_unset();

// destroy the session
session_destroy();
?>

<h1><?php echo $isSuccess ? "Update สำเร็จ" : "ล้มเหลว"?></h1>
<a href="index.php">กลับหน้าหลัก</a>
<a href="insert_form.php">กลับหน้า insert new customer</a>