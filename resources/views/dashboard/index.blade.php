@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')


<div class="space-y-6">
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <p class="mt-1 text-gray-500">Welcome back 👋 Here's your financial overview.</p>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Balance --}}
        <div class="p-6 bg-white rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Balance</p>
            <h2 class="mt-2 text-2xl font-bold"> ৳85,500</h2>
            <p class="mt-2 text-sm">+12.5% this month</p>
        </div>

        {{-- Income --}}
        <div class="p-6 bg-white rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Income</p>
            <h2 class="mt-2 text-2xl font-bold">৳45,000</h2>
            <p class="mt-2 text-sm">+8.2% this month</p>
        </div>

        {{-- Expense --}}
        <div class="p-6 bg-white rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Expense</p>
            <h2 class="mt-2 text-2xl font-bold">৳28,000</h2>
            <p class="mt-2 text-sm">-4.5% this month</p>
        </div>

        {{-- Savings --}}
        <div class="p-6 bg-white rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Savings</p>
            <h2 class="mt-2 text-2xl font-bold">৳17,000</h2>
            <p class="mt-2 text-sm">+15.3% this month</p>
        </div>
    </div>

    {{-- Charts Placeholder --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="p-6 bg-white rounded-xl shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-semibold">Income VS Expense</h2>
                <select name="" id="" class="px-3 py-2 text-sm border rounded-lg">
                    <option value="">August 2026</option>
                    <option value="">July 2026</option>
                    <option value="">June 2026</option>
                </select>
            </div>

            <div class="flex items-center justify-center h-64 text-gray-400">Chart Will be added later</div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow-sm">
            <h2 class="mb-6 font-semibold">Expense by Category</h2>

            <div class="flex items-center justify-center h-64 text-gray-400">Chart will be added later</div>
        </div>
    </div>

    {{-- Recent Transaction --}}
    <div class="overflow-hidden bg-white rounded-xl shadow-sm">

        <div class="flex items-center justify-between p-6">
            <h2 class="font-semibold">Recent Transactions</h2>

            <a href="{{ route('transactions') }}"
            text-sm.font-medium >View All → </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-t border-b bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">Description</th>
                        <th class="px-6 py-4 text-left font-medium">Category</th>
                        <th class="px-6 py-4 text-left font-medium">Date</th>
                        <th class="px-6 py-4 text-left font-medium">Amount</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    <tr>
                        <td class="px-6 py-4">Salary</td>
                        <td class="px-6 py-4">Income</td>
                        <td class="px-6 py-4">Aug 13, 2026</td>
                        <td class="px-6 py-4 text-right font-medium">+৳45,000</td>
                    </tr>
                    
                    <tr>
                     <td class="px-6 py-4">Grocery</td>
                    <td class="px-6 py-4">Food</td>
                    <td class="px-6 py-4">Aug 12, 2026</td>
                    <td class="px-6 py-4 text-right font-medium">-৳1,200</td>
                    </tr>

                    <tr>
                        <td class="px-6 py-4">Uber</td>
                        <td class="px-6 py-4">Transport</td>
                        <td class="px-6 py-4">Aug 11, 2026</td>
                        <td class="px-6 py-4 text-right font-medium">-৳350</td>
                    </tr>

                    <tr>
                        <td class="px-6 py-4">Internet Bill</td>
                        <td class="px-6 py-4">Bills</td>
                        <td class="px-6 py-4">Aug 10, 2026</td>
                        <td class="px-6 py-4 text-right font-medium">-৳1,000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection