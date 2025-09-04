@extends('customer.layouts.app')
@section('title', 'System Test Page')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <img alt="Test page hero image" class="w-full h-full object-cover object-center" src="{{ asset('public/assets/home/home_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(0, 0, 0, 0.5);">
            <h1 class="mt-6 md:mt-0 text-white font-black text-3xl md:text-4xl lg:text-5xl">
                System Test Page
            </h1>
            <p class="text-sm text-white/80 mt-2 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Test All
            </p>
        </div>
    </section>

    <!-- Test Results -->
    <section class="max-w-7xl mx-auto px-4 py-8 mb-16">
        
        <!-- Database Connection Test -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">Database Connection</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                @if($testResults['database']['status'] === 'success')
                    <div class="flex items-center mb-4">
                        <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-green-600 font-semibold">{{ $testResults['database']['message'] }}</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div><strong>Connection:</strong> {{ $testResults['database']['connection'] }}</div>
                        <div><strong>Database:</strong> {{ $testResults['database']['database'] }}</div>
                    </div>
                @else
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                        <span class="text-red-600 font-semibold">{{ $testResults['database']['message'] }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Environment Information -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">Environment Configuration</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                    @foreach($testResults['environment'] as $key => $value)
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
                            <span class="text-gray-600 ml-2">{{ $value ?: 'N/A' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Database Tables -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">Database Tables</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                @if($testResults['tables']['status'] === 'success')
                    <div class="mb-4">
                        <span class="text-green-600 font-semibold">Found {{ $testResults['tables']['total_tables'] }} tables</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto">
                        @foreach($testResults['tables']['tables'] as $table)
                            <div class="border rounded p-3 hover:bg-gray-50">
                                <div class="font-semibold text-gray-700">{{ $table['name'] }}</div>
                                <div class="text-sm text-gray-500">
                                    @if(is_numeric($table['count']))
                                        {{ number_format($table['count']) }} records
                                    @else
                                        {{ $table['count'] }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                        <span class="text-red-600 font-semibold">{{ $testResults['tables']['message'] }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- PHP Information -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">PHP Information</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                    @foreach($testResults['php_info'] as $key => $value)
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
                            <span class="text-gray-600 ml-2">{{ $value ?: 'N/A' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Laravel Configuration -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">Laravel Configuration</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                    @foreach($testResults['laravel_info'] as $key => $value)
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
                            <span class="text-gray-600 ml-2">{{ $value ?: 'N/A' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Password Hashing Information -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">Password Hashing</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                @if($testResults['password_hashing']['status'] === 'success')
                    <div class="flex items-center mb-4">
                        <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-green-600 font-semibold">Password hashing is working correctly</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">Hash Algorithm:</strong>
                            <span class="text-gray-600 ml-2">{{ $testResults['password_hashing']['hash_algorithm'] }}</span>
                        </div>
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">Hash Driver:</strong>
                            <span class="text-gray-600 ml-2">{{ $testResults['password_hashing']['hash_driver'] }}</span>
                        </div>
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">Bcrypt Cost:</strong>
                            <span class="text-gray-600 ml-2">{{ $testResults['password_hashing']['bcrypt_cost'] }}</span>
                        </div>
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">Laravel Hash Check:</strong>
                            <span class="text-gray-600 ml-2">{{ $testResults['password_hashing']['laravel_hash_check'] }}</span>
                        </div>
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">PHP Default Algo:</strong>
                            <span class="text-gray-600 ml-2">{{ $testResults['password_hashing']['php_default_algo'] }}</span>
                        </div>
                        <div class="border-b pb-2">
                            <strong class="text-gray-700">Sample Hash:</strong>
                            <span class="text-gray-600 ml-2 font-mono text-xs">{{ $testResults['password_hashing']['test_hash_sample'] }}</span>
                        </div>
                    </div>
                    @if(!empty($testResults['password_hashing']['available_algorithms']))
                        <div class="mt-4">
                            <strong class="text-gray-700">Available Algorithms:</strong>
                            <div class="flex flex-wrap gap-2 mt-2">
                                @foreach($testResults['password_hashing']['available_algorithms'] as $algo)
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $algo }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @else
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                        <span class="text-red-600 font-semibold">{{ $testResults['password_hashing']['message'] }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Database Schema Issues -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">Database Schema Issues</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                @if($testResults['schema_issues']['status'] === 'success')
                    <div class="flex items-center mb-4">
                        <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-green-600 font-semibold">{{ $testResults['schema_issues']['message'] }}</span>
                    </div>
                @elseif($testResults['schema_issues']['status'] === 'issues_found')
                    <div class="flex items-center mb-4">
                        <div class="w-4 h-4 bg-orange-500 rounded-full mr-3"></div>
                        <span class="text-orange-600 font-semibold">{{ $testResults['schema_issues']['message'] }} ({{ $testResults['schema_issues']['total_issues'] }} issues)</span>
                    </div>
                    
                    <!-- Issues List -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-700 mb-3">Detected Issues:</h3>
                        <div class="space-y-3">
                            @foreach($testResults['schema_issues']['issues'] as $issue)
                                <div class="border-l-4 border-orange-400 bg-orange-50 p-4 rounded">
                                    <div class="flex items-center mb-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $issue['severity'] === 'high' ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800' }}">
                                            {{ ucfirst($issue['severity']) }}
                                        </span>
                                        <span class="ml-2 font-semibold text-gray-700">{{ $issue['table'] }}.{{ $issue['column'] }}</span>
                                    </div>
                                    <p class="text-gray-600 text-sm">{{ $issue['description'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Fixes Section -->
                    @if(!empty($testResults['schema_issues']['fixes']))
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h3 class="text-lg font-semibold text-blue-800 mb-3">Recommended Fixes:</h3>
                            <div class="space-y-4">
                                @foreach($testResults['schema_issues']['fixes'] as $fix)
                                    <div>
                                        <h4 class="font-medium text-blue-700 mb-2">{{ $fix['description'] }}</h4>
                                        <div class="bg-gray-800 text-green-400 p-3 rounded font-mono text-sm overflow-x-auto">
                                            {{ $fix['sql'] }}
                                        </div>
                                        <p class="text-xs text-blue-600 mt-1">
                                            Copy and run this SQL command in your database to fix: {{ $fix['issue'] }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @else
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                        <span class="text-red-600 font-semibold">{{ $testResults['schema_issues']['message'] }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">Quick Actions</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ url('/cache') }}" 
                       class="bg-blue-500 text-white text-center py-3 px-4 rounded hover:bg-blue-600 transition duration-200">
                        Clear Cache
                    </a>
                    <a href="{{ url('/optimize') }}" 
                       class="bg-green-500 text-white text-center py-3 px-4 rounded hover:bg-green-600 transition duration-200">
                        Optimize Clear
                    </a>
                    <a href="{{ url('/test_env') }}" 
                       class="bg-purple-500 text-white text-center py-3 px-4 rounded hover:bg-purple-600 transition duration-200">
                        Test Environment
                    </a>
                    <a href="{{ url('/test_all') }}" 
                       class="bg-orange-500 text-white text-center py-3 px-4 rounded hover:bg-orange-600 transition duration-200">
                        Refresh Tests
                    </a>
                </div>
            </div>
        </div>

        <!-- System Status Summary -->
        <div class="mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-[#0D7AC6] mb-6">System Status Summary</h2>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        @if($testResults['database']['status'] === 'success')
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="text-green-600 font-semibold">Database OK</div>
                        @else
                            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-2">
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                            <div class="text-red-600 font-semibold">Database Error</div>
                        @endif
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="text-blue-600 font-semibold">Laravel {{ $testResults['php_info']['laravel_version'] }}</div>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="text-purple-600 font-semibold">PHP {{ $testResults['php_info']['php_version'] }}</div>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection

@section('page_css')
<style>
    .hover\:bg-gray-50:hover {
        background-color: #f9fafb;
    }
</style>
@endsection 