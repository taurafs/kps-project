@extends('layouts.app')


@section('content')
<div class="min-h-screen flex bg-gray-50">

<!-- Sidebar -->
    <aside class="w-64 bg-white border-r h-screen flex flex-col justify-between">
        <div>
            <div class="flex items-center h-16 px-4 border-b">
                <span class="font-bold text-lg">Cooperative</span>
            </div>
            <nav class="mt-4">
                <ul>
                    <li>
                        <a href="{{ url('/account-code-recommender') }}" class="flex items-center px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-100">
                            Account Code Recommender
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/ledger') }}" class="flex items-center px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-100">
                            Account Ledger
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-6 py-3 text-sm font-medium text-blue-600 bg-blue-50 border-l-4 border-blue-600">
                            Posting
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/trial-balance') }}" class="flex items-center px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-100">
                            Trial Balance
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/finance-report') }}" class="flex items-center px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-100">
                            Finance Report
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="p-4 border-t">
            <a href="" class="flex items-center text-gray-600 hover:text-red-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5m0 14a9 9 0 100-18 9 9 0 000 18z"/>
                </svg>
                Logout
            </a>
        </div>
    </aside>

        {{-- Main Content --}}
    <main class="flex-1 flex flex-col">
        {{-- Header --}}
        <header class="flex justify-between items-center px-8 py-4 border-b bg-white">
            <h1 class="text-xl font-semibold">Account Ledger</h1>
            <div class="flex items-center space-x-3">
                <span class="text-gray-700">Jane Doe</span>
                <img src="https://via.placeholder.com/40" class="w-10 h-10 rounded-full" alt="User Avatar">
            </div>
        </header>

        {{-- Content --}}
        <section class="p-8">
            {{-- Filter Row --}}
            <div class="flex items-center space-x-4 mb-6">
                <select class="border rounded-lg px-3 py-2 text-gray-600">
                    <option>All Categories</option>
                </select>
                <button class="border px-4 py-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    Filter by
                </button>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 ml-auto">
                    Export to CSV
                </button>
            </div>

        <!-- Tabel Posting -->
        <div class="bg-white p-4 rounded-lg shadow">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">Date</th>
                        <th class="px-4 py-2 border">Description</th>
                        <th class="px-4 py-2 border">Debit</th>
                        <th class="px-4 py-2 border">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4 py-2 border">2025-10-01</td>
                        <td class="px-4 py-2 border">Cash Payment</td>
                        <td class="px-4 py-2 border">1,000,000</td>
                        <td class="px-4 py-2 border">-</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border">2025-10-02</td>
                        <td class="px-4 py-2 border">Sales Revenue</td>
                        <td class="px-4 py-2 border">-</td>
                        <td class="px-4 py-2 border">500,000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
