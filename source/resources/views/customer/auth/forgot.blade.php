@extends('customer.layouts.app')
@section('title', 'Forgot Password')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <img alt="Forgot password hero image" class="w-full h-full object-cover object-left md:object-bottom" src="{{ asset('public/assets/signup/signup_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0);">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-black text-3xl md:text-4xl lg:text-5xl">
                Forgot Password
            </h1>
            <p class="text-sm text-black/80 mt-2 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Forgot Password
            </p>
        </div>
    </section>

    <!-- Forgot Password Form -->
    <section class="max-w-5xl mx-auto px-4 py-8 mb-16">
        <div class="max-w-4xl w-full bg-[#fcfcfc] mx-auto rounded-lg shadow-sm">
            <section class="bg-[#f2f2f2] text-gray-500 font-semibold text-sm px-6 md:px-16 py-4 rounded-t-lg">
                RESET YOUR PASSWORD
            </section>
            
            <!-- Success Message -->
            @if (session('status'))
                <div class="mx-4 md:mx-16 mt-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif
            
            <!-- Error Messages -->
            @if (count($errors) > 0)
                <div class="mx-4 md:mx-16 mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <strong>Whoops!</strong> There were some problems with your input:
                    <ul class="mt-2 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="px-4 md:px-16 py-8">
                <div class="mb-8 text-center">
                    <p class="text-gray-600 text-base mb-2">Reset Your Password</p>
                    <p class="text-gray-500 text-sm">
                        Enter your email address below and we'll send you a link to reset your password.
                    </p>
                </div>
                
                <form action="{{ url('/password/email') }}" method="post" class="max-w-lg mx-auto space-y-6">
                    {{ csrf_field() }}
                    
                    <div class="flex flex-col md:flex-row md:items-center space-y-2 md:space-y-0 md:space-x-4">
                        <label for="email" class="text-sm text-gray-600 font-medium md:w-32 md:text-end">Email Address</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            class="flex-1 border border-gray-300 rounded-md text-sm px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]"
                            placeholder="Enter your email address"
                            required
                        />
                    </div>
                    
                    <div class="flex justify-center pt-4">
                        <button
                            type="submit"
                            class="bg-[#0D7AC6] text-white text-sm font-medium rounded-md px-8 py-3 w-full sm:w-auto min-w-[200px] hover:bg-[#0b6bb0] focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] transition duration-200"
                        >
                            Send Reset Link
                        </button>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-6">
                        <p class="text-center text-gray-500 text-sm">
                            Remember your password?
                            <a href="{{ url('/login') }}" class="text-[#0D7AC6] hover:underline font-medium">Back to Sign In</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

<!-- Custom CSS -->
@section('page_css')

@endsection

<!-- Custom JS -->
@section('page_js')

@endsection