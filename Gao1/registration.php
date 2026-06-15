<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – Gao</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="nav">
    <a href="index.php" class="logo">ApartFind <span>Gao</span></a>
    <div class="links">
        <a href="index.php" class="link">Back to Login</a>
    </div>
</nav>

<div class="b">
    <div class="a">
        <h1 class="title">Create account</h1>
        <p class="sub">Join as a tenant or landlord</p>

        <form action="functions/register.php" method="POST">
            <div class="formg">
                <label for="">Full Name</label>
                <input  type="text" name="fullname" placeholder="Maria Santos" required>
            </div>
            <div class="formg">
                <label for="">Email address</label>
                <input  type="email" name="email" placeholder="you@email.com" required>
            </div>
            <div class="formg">
                <label for="">Password</label>
                <input  type="password" name="password" placeholder="Choose a strong password" required>
            </div>
            <div class="formg">
                <label for="">I am a</label>
                <select  name="role">
                    
                    <option value="tenant">Tenant</option>
                    <option value="landlord">Landlord</option>
                </select>
            </div>
            <button type="submit" name="register" class="button">Create Account</button>
        </form>

        <div class="footer">
            Already have an account? <a href="index.php">Sign in</a>
        </div>
    </div>
</div>

</body>
</html>
