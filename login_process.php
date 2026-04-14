<?php
include 'db_config.php';
session_start(); // عشان يبلش الجلسة للمستخدم

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // البحث في جدول الطلاب عن طريق الايميل بس
    $sql = "SELECT * FROM students WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // مقارنة كلمة المرور بشكل صحيح لأنها مشفرة بـ password_hash
        if (password_verify($pass, $user['password'])) {
            // إذا البيانات صحيحة بخزنها في الجلسة
            $_SESSION['student_id']   = $user['student_id'];
            $_SESSION['student_name'] = $user['full_name'];

            // توجيه لصفحة الـ Dashboard
            header("Location: student-dashboard.html");
        } else {
            // كلمة المرور غلط
            echo "<script>
                    alert('البريد الإلكتروني أو كلمة المرور غير صحيحة');
                    window.location.href='login.html';
                  </script>";
        }
    } else {
        // الايميل مش موجود
        echo "<script>
                alert('البريد الإلكتروني أو كلمة المرور غير صحيحة');
                window.location.href='login.html';
              </script>";
    }
}
?>