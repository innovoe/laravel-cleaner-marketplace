@extends('customer.layouts.app')
@section('title', 'Staff Reinit')

@php ( $setting = $datas['setting'] )
@php ( $upcoming = $datas['upcoming'] )
@php ( $previous = $datas['previous'] )
@php ( $bookings = $datas['bookings'])
@php ( $years = $datas['years'])
@php ( $payslips = $datas['payslips'])
@php ( $details = $datas['details'])
@php ( $messages = $datas['messages'])
@php ( $cleaner  = $datas['cleaner'])
@php ( $bookings_of_the_cleaner  = $datas['bookings_of_the_cleaner'])

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0D7AC6] to-blue-600"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-full text-white">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Staff Reinit</h1>
            <p class="text-sm opacity-90">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Staff Reinit
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-8 px-4">
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md" role="alert">
                <strong>{{ session('success') }}!</strong>
            </div>
                                                            @endif

        @if(session('failed'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md" role="alert">
                <strong>{{ session('failed') }}!</strong>
                                        </div>
                                    @endif

        @if ($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                            </ul>
            </div>
                                @endif

        <!-- Content Card -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-2xl font-semibold text-gray-800">Reinit Settings</h3>
            </div>

            <div class="p-6">
                <div class="text-center">
                    <div class="mb-8">
                        <i class="fas fa-sync-alt text-6xl text-[#0D7AC6] mb-4"></i>
                        <h4 class="text-xl font-semibold text-gray-800 mb-2">System Reinitialization</h4>
                        <p class="text-gray-600">Use this feature to reset and reinitialize system settings.</p>
                    </div>

                    <div class="max-w-md mx-auto space-y-4">
                        <button type="button" 
                                class="w-full bg-[#0D7AC6] hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-md transition-colors" 
                                onclick="initializeReinit()">
                            <i class="fas fa-sync-alt mr-2"></i>
                            Initialize Reinit
                        </button>

                        <div class="text-sm text-gray-500">
                            <p>This action will reset certain system configurations.</p>
                            <p class="mt-1">Please ensure you have backed up important data before proceeding.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page_css')
<style>
    /* Custom focus styles */
    button:focus {
        box-shadow: 0 0 0 3px rgba(13, 122, 198, 0.1);
    }
    
    /* Loading animation */
    .loading {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endsection

@section('page_js')
<script>
    function initializeReinit() {
        if (confirm('Are you sure you want to reinitialize the system? This action cannot be undone.')) {
            // Add loading state
            const button = event.target;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner loading mr-2"></i>Initializing...';
            button.disabled = true;
            
            // Simulate initialization process
            setTimeout(() => {
                alert('System reinitialization completed successfully!');
                button.innerHTML = originalText;
                button.disabled = false;
            }, 3000);
        }
    }
</script>
@endsection

