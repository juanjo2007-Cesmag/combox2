<?php
    session_start();
    require('config/database.php');

    $email  = $_POST['email'] ?? '';
    $passwd = $_POST['psw'] ?? $_POST['passwd'] ?? '';
    $pass_enc = md5($passwd);

    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$pass_enc'";
    $res = pg_query($supa_conn, $sql);

    if($res && pg_num_rows($res) > 0){
        $user = pg_fetch_assoc($res);

        // Guardamos ID, nombres y foto en la sesión
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['firstname'];
        $_SESSION['user_lname'] = $user['lastname'];
        $_SESSION['user_photo'] = $user['photo_url'] ?? '';

        header('Location: index.php');
        exit;
    }else{
        echo "<script>alert('Invalid email or password :::'); window.location.href='login.html';</script>";
        exit;
    }
?>