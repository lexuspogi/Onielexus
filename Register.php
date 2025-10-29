<?php
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $password = trim($_POST['password']);

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $errors[] = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM login1 WHERE Email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'This email is already registered.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO login1 (email, First_Name, Last_Name, Password) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$email, $first_name, $last_name, $hash])) {
            header("Location: Login.php?registered=1");
            exit;
        } else {
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class='min-h-screen flex items-center justify-center bg-gray-50' style="background: url('https://cdn.wallpapersafari.com/47/38/Tslirv.jpg'); background-size: cover; background-position: center;">

    <div class="w-1/2 flex items-center justify-center">
        
        <div class="w-full max-w-md bg-white bg-opacity-90 border border-gray-300 rounded-xl shadow-lg p-8 backdrop-blur-sm">
            <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Registration</h2>

            <?php if (!empty($errors)): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4">
                <div>
                    <input type="email" name="email" class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Email">
                </div>

                <div>
                    <input type="text" name="first_name" class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="First Name">
                </div>

                <div>
                    <input type="text" name="last_name" class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Last Name">
                </div>

                <div>
                    <input type="password" name="password" class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Password">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">
                    Register
                </button>
            </form>

            <p class='text-sm mt-3 text-center'>
                Already have an account? 
                <a href="Login.php" class='text-blue-600'>Login</a>
            </p>
        </div>
    </div>

</body>
</html>
