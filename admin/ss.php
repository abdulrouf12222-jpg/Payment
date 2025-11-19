<?php

// Check if fields are empty
function signupFieldEmpty($username, $password) { 
    if (empty($username) || empty($password)) { 
        return true; 
    } else { 
        return false; 
    }
}

// Check if passwords match (optional if needed)
function passwordMismatch($password, $password_confirm) { 
    if ($password !== $password_confirm) { 
        return true; 
    } else { 
        return false; 
    }
}

// Check if the username (email) already exists in the database
function usernameExists($conn, $username) {
    $sql = "SELECT * FROM signin WHERE username = ?;";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("Location: index.php?err=stmtfailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    $result = mysqli_stmt_num_rows($stmt) > 0;

    mysqli_stmt_close($stmt);

    return $result;
}

// Create a new account
function createAccount($conn, $username, $password) {
    $sql = "INSERT INTO signin (username, password) VALUES (?, ?);";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("Location: index.php?err=stmtfailed");
        exit();
    }

    // Hash the password
    $passwordHashed = password_hash($password, PASSWORD_DEFAULT);

    mysqli_stmt_bind_param($stmt, 'ss', $username, $passwordHashed);
    mysqli_stmt_execute($stmt);

    // Start session for the user
    session_start();
    $_SESSION['username'] = $username;

    mysqli_stmt_close($stmt);
}
?>

// Example usage (in case the form is submitted and processed)
// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $username = $_POST['username'];
//     $password = $_POST['password'];
//     $password_confirm = $_POST['password_confirm'];

//     if (signupFieldEmpty($username, $password)) {
//         header("Location: ../newAccount.php?err=emptyfields");
//         exit();
//     }

//     if (passwordMismatch($password, $password_confirm)) {
//         header("Location: ../newAccount.php?err=passwordmismatch");
//         exit();
//     }

//     if (usernameExists($conn, $username)) {
//         header("Location: ../newAccount.php?err=usernametaken");
//         exit();
//     }

//     createAccount($conn, $username, $password);
// }

