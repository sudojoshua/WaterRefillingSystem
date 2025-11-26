<?php
// Beginner-friendly landing page for Water Delivery System
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Water Delivery System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 text-slate-900">

<!-- Wrapper -->
<div class="min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                    H2O
                </div>
                <div>
                    <p class="font-semibold text-base">Water Delivery System</p>
                    <p class="text-xs text-slate-500">Easy tracking & scheduling</p>
                </div>
            </div>

            <a href="public/login.php"
               class="hidden sm:inline-block text-sm font-medium text-blue-600 hover:underline">
                Login
            </a>
        </div>
    </header>


    <!-- Main Content -->
    <main class="flex-1">
        <div class="max-w-4xl mx-auto px-4 py-10">

            <!-- Hero Section -->
            <section class="text-center md:text-left grid md:grid-cols-2 gap-8 items-center">
                <div class="space-y-4">
                    <h1 class="text-3xl font-bold text-blue-700">
                        Simple water delivery tracking for your shop.
                    </h1>

                    <p class="text-sm text-slate-700 leading-relaxed">
                        This system helps you manage customer orders, schedule deliveries,
                        and easily track which deliveries are done or still on the way.
                        Designed for beginners—no technical skills needed!
                    </p>

                    <ul class="text-sm text-slate-700 list-disc list-inside space-y-1">
                        <li>Record customer orders</li>
                        <li>Check today's delivery schedule</li>
                        <li>Update delivery status (on the way / delivered)</li>
                    </ul>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <a href="public/login.php"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold text-center">
                            Go to Login
                        </a>

                        <a href="#choose-role"
                           class="border border-slate-300 bg-white hover:bg-slate-100 px-5 py-2.5 rounded-lg text-sm font-semibold text-center">
                            Learn how it works
                        </a>
                    </div>
                </div>

                <!-- Dashboard Summary Card -->
                <div class="bg-white border border-slate-200 shadow-sm rounded-xl p-5">
                    <h2 class="font-semibold text-base text-slate-800">Today's Summary</h2>

                    <div class="grid grid-cols-3 gap-3 mt-4 text-center">
                        <div class="border rounded-lg p-3 bg-slate-50">
                            <p class="text-xs text-slate-500">Scheduled</p>
                            <p class="text-xl font-bold text-blue-600">--</p>
                        </div>

                        <div class="border rounded-lg p-3 bg-slate-50">
                            <p class="text-xs text-slate-500">Delivered</p>
                            <p class="text-xl font-bold text-green-600">--</p>
                        </div>

                        <div class="border rounded-lg p-3 bg-slate-50">
                            <p class="text-xs text-slate-500">Cancelled</p>
                            <p class="text-xl font-bold text-red-500">--</p>
                        </div>
                    </div>

                    <p class="text-xs text-slate-500 mt-2">
                        Log in to see real numbers connected to your database.
                    </p>
                </div>
            </section>


            <!-- Choose Role Section -->
            <section id="choose-role" class="mt-12">
                <h2 class="text-xl font-semibold text-slate-800">Choose your role</h2>
                <p class="text-sm text-slate-600 mt-1">
                    After logging in, select where you want to go.
                </p>

                <div class="grid md:grid-cols-3 gap-4 mt-5">
                    <a href="admin/index.php"
                       class="block bg-white border border-slate-200 rounded-lg p-4 hover:border-blue-600 hover:bg-blue-50 transition">
                        <p class="text-xs uppercase text-slate-500">Admin</p>
                        <p class="font-semibold text-slate-900 mt-1">Admin Dashboard</p>
                        <p class="text-xs text-slate-600 mt-1">
                            Manage orders, customers, and delivery schedules.
                        </p>
                    </a>

                    <a href="staff/index.php"
                       class="block bg-white border border-slate-200 rounded-lg p-4 hover:border-blue-600 hover:bg-blue-50 transition">
                        <p class="text-xs uppercase text-slate-500">Staff</p>
                        <p class="font-semibold text-slate-900 mt-1">Staff Dashboard</p>
                        <p class="text-xs text-slate-600 mt-1">
                            View assigned deliveries & update progress.
                        </p>
                    </a>

                    <a href="customer/index.php"
                       class="block bg-white border border-slate-200 rounded-lg p-4 hover:border-blue-600 hover:bg-blue-50 transition">
                        <p class="text-xs uppercase text-slate-500">Customer</p>
                        <p class="font-semibold text-slate-900 mt-1">Customer Portal</p>
                        <p class="text-xs text-slate-600 mt-1">
                            Track your orders anytime.
                        </p>
                    </a>
                </div>
            </section>


            <!-- Steps Section -->
            <section class="mt-12">
                <h2 class="text-lg font-semibold text-slate-800">How to use this system</h2>

                <ol class="list-decimal list-inside text-sm text-slate-700 space-y-1 mt-2">
                    <li>Click <strong>Go to Login</strong> and sign in.</li>
                    <li>Choose your dashboard (Admin, Staff, or Customer).</li>
                    <li>Use the menu inside to manage orders and deliveries.</li>
                </ol>
            </section>

        </div>
    </main>


    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-8">
        <div class="max-w-4xl mx-auto px-4 py-3 text-center text-xs text-slate-500">
            Water Delivery Tracking & Scheduling System
        </div>
    </footer>

</div>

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

</body>
</html>
