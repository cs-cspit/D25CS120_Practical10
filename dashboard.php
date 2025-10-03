<?php
session_start();

$valid_username = "admin";
$valid_password = "12345";

$timeout = 10;

if (isset($_GET['action']) && $_GET['action'] === "logout") {
    session_unset();
    session_destroy();
    header("Location: dashboard.php?msg=You have logged out successfully.");
    exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time();
        header("Location: dashboard.php");
        exit;
    } else {
        $message = " Invalid username or password!";
    }
}

$logged_in = isset($_SESSION['username']);
$remaining = $timeout;

if ($logged_in) {
    $elapsed = time() - $_SESSION['last_activity'];
    if ($elapsed >= $timeout) {
        session_unset();
        session_destroy();
        $logged_in = false;
        $message = " Session expired. Please login again.";
    } else {
        $remaining = $timeout - $elapsed;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portal Login</title>
    <style>
        * { 
            font-family: "Segoe UI", Arial, sans-serif; 
            box-sizing: border-box;
        }
        body {
            margin: 0;
            background: linear-gradient(135deg, #1E3A8A, #2563EB, #1E40AF); /* professional blue shades */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .box {
            background: #ffffff;
            padding: 35px 30px;
            border-radius: 12px;
            width: 380px;
            text-align: center;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.8s ease;
        }
        h2 {
            margin-bottom: 20px;
            color: #1E3A8A; /* dark navy */
            font-size: 24px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border: 1.8px solid #2563EB;
            border-radius: 6px;
            outline: none;
            font-size: 15px;
            transition: 0.3s;
        }
        input:focus {
            border-color: #1E40AF;
            box-shadow: 0px 0px 6px rgba(37, 99, 235, 0.5);
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            background: linear-gradient(135deg, #2563EB, #1E3A8A);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            color: white;
            font-size: 16px;
            transition: transform 0.2s, background 0.3s;
        }
        button:hover {
            background: linear-gradient(135deg, #1E3A8A, #2563EB);
            transform: translateY(-2px);
        }
        a {
            display: inline-block;
            margin-top: 18px;
            padding: 10px 16px;
            background: #1E40AF;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }
        a:hover {
            background: #2563EB;
        }
        .msg {
            margin-top: 18px;
            background: #EFF6FF; /* light blue background */
            color: #1E3A8A;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
        }
        #countdown {
            margin-top: 14px;
            color: #1E3A8A;
            font-weight: bold;
            font-size: 14px;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="box">
        <?php if ($logged_in): ?>
        <h2> Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>This is your protected student dashboard.</p>
        <p id="countdown"> Session will expire in <?php echo $remaining; ?> seconds</p>
        <a href="dashboard.php?action=logout"> Logout</a>
        <script>
            let timeLeft = <?php echo $remaining; ?>;
            const countdownEl = document.getElementById('countdown');

            const timer = setInterval(() => {
                timeLeft--;
                countdownEl.innerHTML = " Session will expire in " + timeLeft + " seconds";
                if(timeLeft <= 0){
                    clearInterval(timer);
                    window.location.href = "dashboard.php?msg=Session expired. Please login again.";
                }
            }, 1000);
        </script>

        <?php else: ?>
        <h2> Student Login</h2>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Enter Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Login</button>
        </form>
        <?php
            if (!empty($message)) echo "<p class='msg'>$message</p>";
            if (isset($_GET['msg'])) echo "<p class='msg'>" . htmlspecialchars($_GET['msg']) . "</p>";
        ?>
        <?php endif; ?>
    </div>
</body>
</html>
