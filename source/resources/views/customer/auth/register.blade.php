@extends('customer.layouts.app')
@section('title', 'Sign Up')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <img alt="Sign up hero image" class="w-full h-full object-cover object-left md:object-bottom" src="{{ asset('public/assets/signup/signup_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0);">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-black text-3xl md:text-4xl lg:text-5xl">
                Sign Up
            </h1>
            <p class="text-sm text-black/80 mt-2 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Sign Up
            </p>
        </div>
    </section>

    <!-- Registration Form -->
    <section class="max-w-5xl mx-auto px-4 py-8 mb-16">
        <div class="max-w-4xl w-full bg-[#fcfcfc] mx-auto rounded-lg shadow-sm">
            <section class="bg-[#f2f2f2] text-gray-500 font-semibold text-sm px-6 md:px-16 py-4 rounded-t-lg">
                REGISTER AN ACCOUNT
            </section>
            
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
            
            <form action="{{ url('/register') }}" method="post" class="px-4 md:px-16 py-8 space-y-6">
                {{ csrf_field() }}
                
                <div class="flex flex-col md:flex-row md:items-center space-y-2 md:space-y-0 md:space-x-4">
                    <label for="email" class="text-sm text-gray-600 font-medium md:w-32 md:text-end">E-mail Address</label>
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
                
                <div class="flex flex-col md:flex-row md:items-center space-y-2 md:space-y-0 md:space-x-4 relative">
                    <label for="password" class="text-sm text-gray-600 font-medium md:w-32 md:text-end">Password</label>
                    <div class="flex-1 relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="w-full border border-gray-300 rounded-md text-sm px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]"
                            placeholder="Enter your password"
                            required
                        />
                        <i class="fas fa-eye absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 cursor-pointer hover:text-gray-600" onclick="togglePassword('password')"></i>
                    </div>
                </div>
                
                <div class="flex flex-col md:flex-row md:items-center space-y-2 md:space-y-0 md:space-x-4 relative">
                    <label for="password_confirmation" class="text-sm text-gray-600 font-medium md:w-32 md:text-end">Confirm Password</label>
                    <div class="flex-1 relative">
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            class="w-full border border-gray-300 rounded-md text-sm px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]"
                            placeholder="Re-enter your password"
                            required
                        />
                        <i class="fas fa-eye absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 cursor-pointer hover:text-gray-600" onclick="togglePassword('password_confirmation')"></i>
                    </div>
                </div>
                
                <div class="flex justify-center pt-4">
                    <button
                        type="submit"
                        class="bg-[#0D7AC6] text-white text-sm font-medium rounded-md px-8 py-3 w-full sm:w-auto min-w-[180px] hover:bg-[#0b6bb0] focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] transition duration-200"
                    >
                        Create Account
                    </button>
                </div>
                
                <div class="border-t border-gray-200 pt-6">
                    <p class="text-center text-gray-500 text-sm">
                        Already have an account?
                        <a href="{{ url('/login') }}" class="text-[#0D7AC6] hover:underline font-medium">Sign In</a>
                    </p>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('page_js')
<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.parentElement.querySelector('.fa-eye, .fa-eye-slash');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection