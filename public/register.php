<?php
session_start();
require_once __DIR__ . '/../conn.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'customer';

    if ($fullname === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['admin', 'staff', 'customer'], true)) {
        $error = 'Invalid role selected.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error = 'Email is already registered.';
            }
            mysqli_stmt_close($stmt);
        }

        if ($error === '') {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssss', $fullname, $email, $hashed, $role);
                if (mysqli_stmt_execute($stmt)) {
                    $success = 'Account created successfully. You can now log in.';
                } else {
                    $error = 'Could not create account. Please try again.';
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = 'Registration error. Please try again.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Water Delivery System</title>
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
                <h1 class="text-2xl font-bold">Create an account</h1>
                <p class="text-sm text-slate-600">Register to start using the water delivery system.</p>
            </div>

            <?php if ($error): ?>
                <div class="text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php elseif ($success): ?>
                <div class="text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="post" class="space-y-4">
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Full name</label>
                    <input
                        type="text"
                        name="fullname"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/70"
                        placeholder="Juan Dela Cruz"
                        required
                        value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>"
                    >
                </div>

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
                        placeholder="Create a password"
                        required
                    >
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Confirm password</label>
                    <input
                        type="password"
                        name="confirm_password"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/70"
                        placeholder="Repeat your password"
                        required
                    >
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Role</label>
                    <select
                        name="role"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/70"
                    >
                        <option value="customer" <?php echo (($_POST['role'] ?? '') === 'customer') ? 'selected' : ''; ?>>
                            Customer
                        </option>
                        <option value="staff" <?php echo (($_POST['role'] ?? '') === 'staff') ? 'selected' : ''; ?>>
                            Staff
                        </option>
                        <option value="admin" <?php echo (($_POST['role'] ?? '') === 'admin') ? 'selected' : ''; ?>>
                            Admin
                        </option>
                    </select>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-600"
                >
                    Register
                </button>
            </form>

            <p class="text-xs text-slate-600 text-center">
                Already have an account?
                <a href="login.php" class="text-primary font-medium hover:underline">Login here</a>
            </p>
            <p class="text-xs text-slate-500 text-center">
                <a href="../index.php" class="hover:underline">← Back to landing page</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>

