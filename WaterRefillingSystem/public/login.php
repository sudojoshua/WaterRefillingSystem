<?php
session_start();
require_once __DIR__ . '/../conn.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $query = "SELECT id, fullname, email, password, role FROM users WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $query);

        if (!$stmt) {
            $error = 'Database error: ' . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) === 1) {
                mysqli_stmt_bind_result($stmt, $id, $fullname, $dbEmail, $dbPassword, $role);
                mysqli_stmt_fetch($stmt);

                if (password_verify($password, $dbPassword)) {
                    $normalizedRole = strtolower(trim($role));

                    $_SESSION['user'] = [
                        'id'       => $id,
                        'fullname' => $fullname,
                        'email'    => $dbEmail,
                        'role'     => $normalizedRole,
                    ];

                    header('Location: ../' . $normalizedRole . '/index.php');
                    exit;
                } else {
                    $error = 'Invalid email or password.';
                }
            } else {
                $error = 'Invalid email or password.';
            }

            mysqli_stmt_close($stmt);
        }
    }
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Water Delivery System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0284c7',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 text-slate-900">
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="bg-white shadow-md rounded-xl border border-slate-200 p-6 space-y-4">
            <div class="text-center space-y-1">
                <h1 class="text-2xl font-bold">Welcome back</h1>
                <p class="text-sm text-slate-600">Log in to manage your water deliveries.</p>
            </div>

            <?php if ($error): ?>
                <div class="text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="post" class="space-y-4">
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/70"
                        placeholder="you@example.com"
                        required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    >
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/70"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-600"
                >
                    Login
                </button>
            </form>

            <p class="text-xs text-slate-600 text-center">
                Don't have an account?
                <a href="register.php" class="text-primary font-medium hover:underline">Register here</a>
            </p>
            <p class="text-xs text-slate-500 text-center">
                <a href="../index.php" class="hover:underline">Back to landing page</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
