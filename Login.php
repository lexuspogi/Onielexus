<?php
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT email, Password FROM login1 WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['Password'])) {
        session_regenerate_id(true);
        $_SESSION['email'] = $user['Email'];
        header("Location: Products.php");
        exit;
    } else {
        $errors[] = 'Password and email do not match!';
    }
}
$showSuccess = false;
if (isset($_SESSION['just_registered'])) {
    $showSuccess = true;
    unset($_SESSION['just_registered']);  
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class='min-h-screen flex items-center justify-center bg-gray-50' style="background: url('https://cdn.wallpapersafari.com/47/38/Tslirv.jpg'); background-size: cover; background-position: center;">

    <div class="w-full max-w-md bg-white bg-opacity-90 border border-gray-300 rounded-xl shadow-lg p-8 backdrop-blur-sm">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Login</h2>

        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($showSuccess): ?>
            <div class="text-green-600 text-sm mb-2">Successfully registered your student account. You may now log in.</div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <input type="email" name="email" class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Email">
            </div>

            <div>
                <input type="password" name="password" class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Password">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">
                Log in
            </button>
        </form>

        <p class='text-sm mt-3 text-center'>
            Don't have an account? 
            <a href="Register.php" class='text-blue-600'>Register</a>
        </p>
    </div>

</body>
</html>
