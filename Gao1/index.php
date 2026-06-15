<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Gao</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <nav class="nav">
        <a href="index.php" class="logo">ApartFind <span>Gao</span></a>
    </nav>

    <div class="b">
        <div class="a">
            <h1 class="title">Welcome back</h1>
            <p class="sign-in">Sign in to your account</p>

            <form action="functions/login.php" method="POST">
                <div class="formg">
                    <label for="">Email address</label>
                    <input type="text" name="email" placeholder="Brentgao@gmail.com" required>
                </div>
                <div class="formg">
                    <label for="">Password</label>
                    <input type="password" name="password" placeholder="........." required>
                </div>
                <button type="submit" name="login" class="button">Sign In</button>
            </form>

            <div class="footer">
                Don't have an account? <a href="registration.php">Register here</a>
            </div>
        </div>
    </div>

</body>

</html>