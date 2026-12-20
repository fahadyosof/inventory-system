
<aside class="w-full lg:w-64 lg:min-h-screen shrink-0 bg-gray-900 text-white p-4 lg:p-5 flex flex-col">

    <!-- Logo -->
    <div class="flex items-center gap-3 mb-8">
        <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center text-2xl">
            📦
        </div>

        <h2 class="text-xl font-bold leading-tight">
            Inventory
            <span class="block text-blue-400">System</span>
        </h2>
    </div>

    <!-- Navigation -->
    <nav class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-1 gap-2">

        <a href="/inventory-system/dashboard/index.php"
           class="flex items-center gap-3 p-3 rounded-xl bg-blue-600 text-white font-medium">
            <span>🏠</span> Dashboard
        </a>

        <a href="/inventory-system/products/index.php"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-800 transition">
            <span>📦</span> Products
        </a>

        <a href="/inventory-system/categories/index.php"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-800 transition">
            <span>🗂️</span> Categories
        </a>

        <a href="/inventory-system/suppliers/index.php"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-800 transition">
            <span>🚚</span> Suppliers
        </a>

        <a href="/inventory-system/purchases/index.php"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-800 transition">
            <span>🛒</span> Purchases
        </a>

        <a href="/inventory-system/sales/index.php"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-800 transition">
            <span>💰</span> Sales
        </a>

        <a href="/inventory-system/customers/index.php"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-800 transition">
            <span>👥</span> Customers
        </a>

        <a href="/inventory-system/reports/index.php"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-800 transition">
            <span>📊</span> Reports
        </a>

    </nav>

    <!-- Logout -->
    <div class="mt-6 lg:mt-2 lg:pt-2">
        <a href="/inventory-system/auth/logout.php"
           class="flex items-center gap-3 p-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">
            <span>↪</span> Logout
        </a>
    </div>

</aside>
