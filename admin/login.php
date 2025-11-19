<?php
session_start();
require_once "database.php"; // Make sure this connects to $conn (MySQL)

// ✅ Initialize Redis safely (no fatal error if not installed)
$redis = null;
$redisAvailable = false;

if (class_exists('Redis')) {
    try {
        $tmp = new Redis();
        if (@$tmp->connect('127.0.0.1', 6379, 1)) { // 1-second timeout
            $redis = $tmp;
            $redisAvailable = true;
        }
    } catch (Throwable $e) {
        $redis = null;
        $redisAvailable = false;
    }
}

// ✅ Already logged in
if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {
        $user = null;

        // ✅ Try cache first
        if ($redisAvailable) {
            try {
                $cachedUser = $redis->get("user:$email");
                if ($cachedUser) {
                    $user = json_decode($cachedUser, true);
                }
            } catch (Throwable $e) {
                // Redis not working → ignore
            }
        }

        // ✅ If not found in cache, get from DB
        if (!$user) {
            $stmt = $conn->prepare("SELECT * FROM login WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            // ✅ Cache user data for 5 mins if Redis available
            if ($user && $redisAvailable) {
                try {
                    $redis->setex("user:$email", 300, json_encode($user));
                } catch (Throwable $e) { /* ignore */ }
            }
        }

        // ✅ Verify credentials
        if ($user) {
            if (password_verify($password, $user["password"])) {
                $_SESSION["user"] = [
                    "id" => $user["id"],
                    "name" => $user["name"],
                    "email" => $user["email"]
                ];

                // Store session in Redis (optional)
                if ($redisAvailable) {
                    try {
                        $redis->setex("session:" . session_id(), 1800, json_encode($_SESSION["user"]));
                    } catch (Throwable $e) { /* ignore */ }
                }

                header("Location: index.php");
                exit();
            } else {
                $error = "Password does not match.";
            }
        } else {
            $error = "Email does not match.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form (Redis)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
    <style>
        body, html {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f7f7f7;
        }
        .login-box {
            background: #fff;
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 500px;
        }
        .btn-primary {
            width: 100%;
            padding: 12px;
            font-size: 18px;
        }
    </style>
</head>
<body>
<div class="login-box">
    <h3 class="text-center mb-4">Login</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
        </div>
        <div class="form-btn">
            <input type="submit" name="login" value="Login" class="btn btn-primary">
        </div>
    </form>

    <div class="text-center mt-3">
        Don’t have an account? <a href="register.php">Register</a>
    </div>

    <div class="mt-3 text-muted small text-center">
        <?php echo $redisAvailable ? "✅ Redis caching enabled" : "⚠️ Redis not connected (using DB only)"; ?>
    </div>
</div>
</body>
</html>
