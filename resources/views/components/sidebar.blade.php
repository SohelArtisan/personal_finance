
<aside class = "fixed inset-y-0 left-0 z-0 hidden w-64 bg-white border-r lg:block">

    {{-- Logo --}}
    <div class = "flex items-center h-16 px-16 border-b">
        <h1 class="text-xl font-bold text-gray-900">Personal Finance</h1>
    </div>

    {{-- Navigation --}}
    <nav class="p-4 space-y-2">
        <a href="{{ route('dashboard') }}" 
        class="flex items-center gap-3 px-4 py-3 rounded-lg bg-gray-900 text-white">
            <span>🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('transactions') }}" 
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
            <span>💳</span>
            <span>Transactions</span>
        </a>

        <a href="{{ route('income') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
            <span>💰</span>
            <span>Income</span>
        </a>

        <a href="{{ route('expenses') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
            <span> 💸 </span>
            <span>Expenses</span>
        </a>

        <a href="{{ route('accounts') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
            <span>🏦</span>
            <span>Accounts</span>
        </a>

        <a href="{{ route('categories') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
            <span>🏷️</span>
            <span>Categories</span>
        </a>

        <a href="{{ route('budgets') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
        <span>🎯</span>
        <span>Budgets</span>
        </a>

        <a href="{{ route('reports') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
        <span>📊</span>
        <span>Reports</span>
        </a>

        <div class="p-4 mt-4 border-t">
            <a href="{{ route('settings') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100">
            <span>⚙️</span>
            <span>Settings</span>
            </a>
        </div>
    </nav>

</aside>
