@extends('layouts.app')


@section('content')
<div class="min-h-screen flex bg-gray-50">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r relative">
        <div class="flex items-center h-16 px-4 border-b">
            <span class="font-bold text-lg">Cooperative</span>
        </div>
        <nav class="mt-4">
            <ul>
                <li>
                    <a href="#" class="flex items-center px-6 py-3 text-sm font-medium text-blue-600 bg-blue-50 border-l-4 border-blue-600">
                        Account Code Recommender
                    </a>
                </li>
                <li>
                    <a href="{{ url('/ledger') }}" class="flex items-center px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-100">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5m0 14a9 9 0 100-18 9 9 0 000 18z"/>
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1">
        <!-- Header -->
        <div class="flex items-center justify-between h-16 px-6 border-b bg-white">
            <h1 class="text-lg font-semibold">Account Code Recommender</h1>
            <div class="flex items-center">
                <span class="text-sm text-gray-600 mr-3">Jane Doe</span>
                <div class="w-9 h-9 rounded-full bg-gray-300 overflow-hidden">
                    <img src="https://via.placeholder.com/150" alt="Profile">
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center w-full px-8 py-4 border-b">
    <!-- Step 1 -->
    <div class="flex flex-col items-center">
        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center">1</div>
        <p class="text-sm mt-2">Upload Your File</p>
    </div>

    <!-- Step 2 -->
    <div class="flex flex-col items-center">
        <div class="w-8 h-8 rounded-full bg-gray-300 text-gray-700 flex items-center justify-center">2</div>
        <p class="text-sm mt-2">Processing File</p>
    </div>

    <!-- Step 3 -->
    <div class="flex flex-col items-center">
        <div class="w-8 h-8 rounded-full bg-gray-300 text-gray-700 flex items-center justify-center">3</div>
        <p class="text-sm mt-2">Recommendation Result</p>
    </div>
</div>




        <!-- Step Content -->
        <div class="px-8">
            @if($step == 1)
                <div class="bg-white rounded-lg p-8">
        <!-- Dropzone -->
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-10 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0l-4 4m4-4l4 4M17 8v12m0 0l-4-4m4 4l4-4"/>
            </svg>
            <p class="mt-3 text-gray-600">Drop your document here, or</p>
            <a href="#" class="block mt-1 text-blue-600 hover:underline">click to browse</a>
        </div>

        <!-- Info bawah kotak -->
        <div class="flex justify-between text-sm text-gray-400 mt-2">
            <span>Support file formats: .jpg, .png</span>
            <span>Max size: 10 MB</span>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end mt-6 space-x-3">
            <button class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">Cancel</button>
            <button class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Upload</button>
        </div>
    </div>

            @elseif($step == 2)
                <!-- Processing Step -->
                <div class="bg-white p-10 rounded-lg text-center">
                    <div class="w-full bg-gray-200 rounded-full h-4 mb-4">
                        <div class="bg-green-500 h-4 rounded-full w-2/3"></div>
                    </div>
                    <p class="text-gray-600">Extracting in Progress...</p>
                </div>

            @elseif($step == 3)
                <!-- Result Step -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Source -->
                    <div class="bg-white p-6 rounded-lg">
                        <h2 class="font-semibold mb-4">Source</h2>
                        <img src="https://via.placeholder.com/300x400" alt="Uploaded file" class="border rounded-lg">
                    </div>

                    <!-- Recommendation -->
                    <div class="bg-white p-6 rounded-lg">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="font-semibold">Budi Jaya's Receipt.jpg</h2>
                            <div class="space-x-2">
                                <button class="px-3 py-1 bg-blue-600 text-white rounded text-sm">Result</button>
                                <button class="px-3 py-1 border rounded text-sm">View Table</button>
                            </div>
                        </div>

                        <p class="text-sm text-gray-600 mb-4">
                            The purchase transaction was made on March 23, 2020 with a total of Rp. 530,000
                        </p>

                        <h3 class="font-medium mb-2">Recommendation</h3>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-3 p-2 border rounded-lg cursor-pointer">
                                <input type="radio" name="recommendation" checked class="text-blue-600">
                                <span>511 - Building Material</span>
                            </label>
                            <label class="flex items-center space-x-3 p-2 border rounded-lg cursor-pointer">
                                <input type="radio" name="recommendation" class="text-blue-600">
                                <span>512 - Operational Costs</span>
                            </label>
                            <label class="flex items-center space-x-3 p-2 border rounded-lg cursor-pointer">
                                <input type="radio" name="recommendation" class="text-blue-600">
                                <span>113 - Inventory Supplies</span>
                            </label>
                        </div>

                        <div class="flex justify-end mt-6 space-x-3">
                            <button class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">Cancel</button>
                            <button class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save</button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>
</div>
@endsection
