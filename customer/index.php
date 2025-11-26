<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != "customer") {
    header("Location: ../public/login.php");
    exit;
}
include "header.php";
?>
<div class="flex min-h-screen bg-slate-100">
    <!-- Mobile backdrop -->
    <div id="customer-sidebar-backdrop" class="fixed inset-0 bg-black/40 z-20 hidden md:hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="customer-sidebar" class="fixed md:static z-30 inset-y-0 left-0 w-64 transform -translate-x-full md:translate-x-0 md:flex md:flex-col bg-slate-900 text-slate-100 shadow-lg transition-transform duration-200">
        <div class="px-5 py-4 border-b border-slate-800">
            <div class="text-xs uppercase tracking-wide text-slate-400">Customer Portal</div>
            <div class="text-sm font-semibold text-white">
                <?php echo htmlspecialchars($_SESSION['user']['fullname']); ?>
            </div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            <a href="index.php" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-800 text-slate-50 font-medium">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-slate-700 text-[10px]">DB</span>
                <span>Dashboard</span>
            </a>
            <a href="my_orders.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-white">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-slate-800 text-[10px]">MO</span>
                <span>My Orders</span>
            </a>
            <a href="track_order.php" class="flex items-center gap-2 px-3 py-2 rounded-lg text-slate-200 hover:bg-slate-800 hover:text-white">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-slate-800 text-[10px]">TR</span>
                <span>Track Order</span>
            </a>
        </nav>
        <div class="px-3 py-3 border-t border-slate-800">
            <a href="../public/logout.php"
               class="block w-full text-left text-sm px-3 py-2 rounded-lg text-red-300 hover:bg-red-500/10">
                Logout
            </a>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col">
        <header class="bg-white shadow-sm md:shadow-none">
            <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" class="md:hidden inline-flex items-center justify-center h-9 w-9 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-100" onclick="toggleSidebar()">
                        <span class="sr-only">Open sidebar</span>
                        <span class="block w-4 h-0.5 bg-slate-700 mb-1"></span>
                        <span class="block w-4 h-0.5 bg-slate-700 mb-1"></span>
                        <span class="block w-4 h-0.5 bg-slate-700"></span>
                    </button>
                    <div>
                        <h1 class="text-lg font-semibold text-gray-800">Customer Dashboard</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">
                            See a quick overview of your water orders.
                        </p>
                    </div>
                </div>
                <a href="../index.php" class="text-xs text-blue-600 hover:underline">
                    Back to landing page
                </a>
            </div>
        </header>

        <main class="flex-1">
            <div class="max-w-6xl mx-auto px-4 py-6 space-y-6">
                <div class="bg-blue-50 border border-blue-100 rounded-lg px-4 py-3 text-sm text-blue-900">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']['fullname']); ?></strong>.
                    Use the buttons below to see your orders or track a delivery.
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="my_orders.php"
                       class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm hover:shadow-md transition">
                        <p class="text-xs text-gray-500">My Orders</p>
                        <p class="mt-1 text-base font-semibold text-gray-800">View all my orders</p>
                        <p class="mt-1 text-xs text-gray-600">
                            Check previous and current water delivery requests.
                        </p>
                    </a>
                    <a href="track_order.php"
                       class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm hover:shadow-md transition">
                        <p class="text-xs text-gray-500">Track order</p>
                        <p class="mt-1 text-base font-semibold text-gray-800">Track a delivery</p>
                        <p class="mt-1 text-xs text-gray-600">
                            See if your order is scheduled, on the way, or delivered.
                        </p>
                    </a>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-4 text-sm text-gray-700">
                    <h2 class="text-sm font-semibold mb-2">How to use this page</h2>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Go to <strong>My Orders</strong> to review your recent requests.</li>
                        <li>Use <strong>Track Order</strong> when you are waiting for a delivery.</li>
                        <li>Contact the shop if something looks wrong with your schedule.</li>
                    </ul>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include "footer.php"; ?>
