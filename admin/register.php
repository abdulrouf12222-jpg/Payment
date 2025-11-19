<?php
session_start();
if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

require_once "database.php"; // Make sure this provides $conn (mysqli)

// -------- Initialize Redis safely (no fatal if extension missing) ----------
$redis = null;
$redisAvailable = false;
if (class_exists('Redis')) {
    try {
        $tmp = new Redis();
        // try to connect, but don't let exceptions kill the script
        $connected = @$tmp->connect('127.0.0.1', 6379, 1); // short timeout
        if ($connected) {
            $redis = $tmp;
            $redisAvailable = true;
        }
    } catch (Throwable $e) {
        // silently ignore Redis errors and continue without caching
        $redis = null;
        $redisAvailable = false;
    }
}

// ----------------- Handle registration -----------------
if (isset($_POST["register"])) {
    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm_password = $_POST["confirm_password"] ?? '';

    // Basic validation
    if ($name === '' || $email === '' || $password === '' || $confirm_password === '') {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // First, check cache (if Redis available)
        $emailKey = 'user:' . $email;
        $existsInCache = false;
        if ($redisAvailable) {
            try {
                $cached = $redis->get($emailKey);
                if ($cached !== false && $cached !== null) {
                    // cached value found → treat as existing
                    $existsInCache = true;
                }
            } catch (Throwable $e) {
                // if any redis error occurs, ignore and proceed to DB
                $existsInCache = false;
            }
        }

        if ($existsInCache) {
            $error = "Email already registered (cached).";
        } else {
            // check DB (prepared statement)
            $stmt = $conn->prepare("SELECT id FROM login WHERE email = ?");
            if ($stmt === false) {
                $error = "Database error (prepare failed).";
            } else {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows > 0) {
                    $error = "Email already registered.";
                    // optionally cache the existence to reduce future DB hits
                    if ($redisAvailable) {
                        try {
                            $redis->setex($emailKey, 300, json_encode(['exists' => true]));
                        } catch (Throwable $e) { /* ignore */ }
                    }
                } else {
                    // Insert new user
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $insert = $conn->prepare("INSERT INTO login (name, email, password) VALUES (?, ?, ?)");
                    if ($insert === false) {
                        $error = "Database error (prepare insert failed).";
                    } else {
                        $insert->bind_param("sss", $name, $email, $hashed_password);
                        if ($insert->execute()) {
                            // Save minimal user data in Redis for faster future logins (optional)
                            if ($redisAvailable) {
                                try {
                                    $userData = [
                                        'id' => $conn->insert_id,
                                        'name' => $name,
                                        'email' => $email,
                                        // Do NOT store plain password — store the hash if needed
                                        'password' => $hashed_password
                                    ];
                                    $redis->setex($emailKey, 3600, json_encode($userData)); // 1 hour
                                } catch (Throwable $e) { /* ignore caching errors */ }
                            }

                            header("Location: login.php?success=1");
                            exit();
                        } else {
                            $error = "Registration failed. Please try again.";
                        }
                        $insert->close();
                    }
                }
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register (with optional Redis)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html { height:100%; background:#f5f6fa; }
        .card { max-width:640px; margin:6vh auto; padding:24px; border-radius:12px; }
    </style>
</head>
<body>
<div class="card shadow-sm">
    <h3 class="mb-3">Register</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
        <div class="mb-3">
            <input required name="name" class="form-control" placeholder="Full name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <input required name="email" type="email" class="form-control" placeholder="Email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <input required name="password" type="password" class="form-control" placeholder="Password">
        </div>
        <div class="mb-3">
            <input required name="confirm_password" type="password" class="form-control" placeholder="Confirm password">
        </div>
        <button name="register" class="btn btn-primary w-100">Register</button>
    </form>

    <div class="mt-3 small text-muted">
        <?php if ($redisAvailable): ?>
            Redis is enabled and will be used for caching.
        <?php else: ?>
            Redis not available — registration will work without caching. (To enable Redis: install server & enable php_redis extension, then restart Apache.)
        <?php endif; ?>
    </div>
</div>
</body>
</html>
