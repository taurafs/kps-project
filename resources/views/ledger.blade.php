@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-50">
    {{-- Sidebar --}}
    <aside class="w-64 bg-white border-r relative">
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
                    <a href="{{ url('/ledger') }}" class="flex items-center px-6 py-3 text-sm font-medium text-blue-600 bg-blue-50 border-l-4 border-blue-600">
                        Account Ledger
                    </a>
                </li>
                <li>
                    <a href="{{ url('/ledger') }}" class="flex items-center px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-100">
                        Posting
                    </a>
                </li>
                <li>
                    <a href="{{ url('/ledger') }}" class="flex items-center px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-100">
                        Trial Balance
                    </a>
                </li>
                <li>
                    <a href="{{ url('/ledger') }}" class="flex items-center px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-100">
                        Finance Report
                    </a>
                </li>
            </ul>
        </nav>
        <div class="absolute bottom-0 w-64 p-4">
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

            {{-- Table --}}
            <div class="overflow-x-auto bg-white shadow rounded-lg">
                <table class="min-w-full text-sm text-left text-gray-700">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 font-medium">Account Code</th>
                            <th class="px-6 py-3 font-medium">Description</th>
                            <th class="px-6 py-3 font-medium">Date</th>
                            <th class="px-6 py-3 font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b">
                            <td class="px-6 py-4">511</td>
                            <td class="px-6 py-4">The purchase transaction was made on March 23, 2020 with a total of Rp. 530,000</td>
                            <td class="px-6 py-4">23-Mar-2020</td>
                            <td class="px-6 py-4">530,000</td>
                        </tr>
                        <tr class="border-b">
                            <td class="px-6 py-4">411</td>
                            <td class="px-6 py-4">A loan disbursement transaction was made on March 25, 2020 with a total of Rp. 2,000,000</td>
                            <td class="px-6 py-4">25-Mar-2020</td>
                            <td class="px-6 py-4">2,000,000</td>
                        </tr>
                        <tr class="border-b">
                            <td class="px-6 py-4">412</td>
                            <td class="px-6 py-4">A loan repayment transaction was made on April 5, 2020 with a total of Rp. 1,200,000</td>
                            <td class="px-6 py-4">05-Apr-2020</td>
                            <td class="px-6 py-4">1,200,000</td>
                        </tr>
                        <tr class="border-b">
                            <td class="px-6 py-4">311</td>
                            <td class="px-6 py-4">A savings deposit transaction was made on April 10, 2020 with a total of Rp. 750,000</td>
                            <td class="px-6 py-4">10-Apr-2020</td>
                            <td class="px-6 py-4">750,000</td>
                        </tr>
                        {{-- Tambahkan data lain sesuai kebutuhan --}}
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="flex justify-between items-center mt-4 text-gray-600 text-sm">
                <div>
                    <select class="border rounded px-2 py-1">
                        <option>1</option>
                        <option>2</option>
                    </select>
                </div>
                <p>Showing 1 to 10 of 97</p>
            </div>
        </section>
    </main>
</div>
@endsection
