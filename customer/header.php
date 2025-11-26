<!DOCTYPE html>
<html>
<head>
    <title>Water Delivery System - Customer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a'
                    }
                }
            }
        };
        function toggleSidebar() {
            var sidebar = document.getElementById('customer-sidebar');
            var backdrop = document.getElementById('customer-sidebar-backdrop');
            if (!sidebar) return;
            sidebar.classList.toggle('-translate-x-full');
            if (backdrop) {
                backdrop.classList.toggle('hidden');
            }
        }
    </script>
</head>
<body class="bg-slate-100 min-h-screen">
