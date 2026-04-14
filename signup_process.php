<?php
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['fullname'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];

    $sql = "INSERT INTO students (full_name, email, password, phone_number) 
            VALUES ('$name', '$email', '$pass', '$phone')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('تم إنشاء حساب الطالب بنجاح!');
                window.location.href='login.html';
              </script>";
    } else {
        echo 'خطأ في التسجيل: ' . mysqli_error($conn);
    }
}
?>