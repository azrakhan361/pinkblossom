<?php
session_start();
include "config.php";

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'register') {
    $username = $_POST["fullname"];
    $useremail = $_POST["useremail"];
    $userpassword = $_POST["userpassword"];
    $usercpass = $_POST["confirmuserpassword"];

    if ($userpassword != $usercpass) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
        exit;
    }

    $emailcheckQuery = mysqli_query($connection, "SELECT * FROM users WHERE user_email='$useremail'");
    if (mysqli_num_rows($emailcheckQuery) > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit;
    }

    $encryptedpass = password_hash($userpassword, PASSWORD_DEFAULT);
    $userQuery = "INSERT INTO users (user_name, user_email, user_pass) VALUES ('$username', '$useremail', '$encryptedpass')";

    if (mysqli_query($connection, $userQuery)) {
        $user_id = mysqli_insert_id($connection);
        // Also insert into login table strictly to match legacy logic, though redundant
        $loginQuery = "INSERT INTO login (user_id, user_email, user_password) VALUES ('$user_id', '$useremail', '$encryptedpass')";
        mysqli_query($connection, $loginQuery);

        // Auto login after register
        $_SESSION["username"] = $username;
        $_SESSION["useremail"] = $useremail;

        echo json_encode(['success' => true, 'message' => 'Account created successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($connection)]);
    }

} elseif ($action === 'login') {
    $loginemail = $_POST["email"];
    $loginpass  = $_POST["password"];

    $query = "SELECT * FROM `users` WHERE `user_email`='$loginemail'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($loginpass, $user["user_pass"])) {
            $_SESSION["username"] = $user["user_name"];
            $_SESSION["useremail"] = $user["user_email"];
            echo json_encode(['success' => true, 'message' => 'Login successful!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Incorrect password']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No user found with this email']);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

mysqli_close($connection);
?>
