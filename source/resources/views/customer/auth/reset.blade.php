@extends('customer.layouts.app')
@section('title', 'Reset Password')

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden">
        <img alt="Reset password hero image" class="w-full h-full object-cover object-left md:object-bottom" src="{{ asset('public/assets/signup/signup_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0);">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-extrabold text-3xl md:text-5xl">
                Reset Password
            </h1>
            <p class="text-sm sm:text-base text-black/80 mt-2 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Reset Password
            </p>
        </div>
    </section>

    <!-- Reset Password Form -->
    <section class="max-w-5xl m-6 mb-16 mx-auto">
        <div class="max-w-4xl w-full bg-[#fcfcfc] mx-auto">
            <section class="bg-[#f2f2f2] text-gray-500 font-semibold text-xs font-sans px-8 md:px-16 py-4">
                CREATE NEW PASSWORD
            </section>
            
            <!-- Error Messages -->
            @if (count($errors) > 0)
                <div class="mx-8 md:mx-16 mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <strong>Whoops!</strong> There were some problems with your input:
                    <ul class="mt-2 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ url('/password/reset') }}" method="post" class="max-w-2xl md:pl-24 px-2 py-8 font-semibold space-y-6">
                {{ csrf_field() }}
                <input type="hidden" name="token" value="{{ $token }}">
                
                <div class="flex items-center space-x-4">
                    <label for="email" class="w-28 text-xs text-end text-gray-500 font-sans">Email Address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ $email or old('email') }}"
                        class="flex-1 border border-gray-300 rounded-md text-xs px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]"
                        required
                    />
                </div>
                
                <div class="flex items-center space-x-4 relative">
                    <label for="password" class="w-28 text-xs text-end text-gray-500 font-sans">New Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="flex-1 border border-gray-300 rounded-md text-xs px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]"
                        required
                    />
                    <i class="fas fa-eye absolute right-3 text-gray-300 cursor-pointer" onclick="togglePassword('password')"></i>
                </div>
                
                <div class="flex items-center space-x-4 relative">
                    <label for="password_confirmation" class="w-28 text-xs text-end text-gray-500 font-sans">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="flex-1 border border-gray-300 rounded-md text-xs px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] focus:border-[#0D7AC6]"
                        required
                    />
                    <i class="fas fa-eye absolute right-3 text-gray-300 cursor-pointer" onclick="togglePassword('password_confirmation')"></i>
                </div>
                
                <div class="flex justify-center">
                    <button
                        type="submit"
                        class="bg-[#0D7AC6] text-white text-xs font-sans rounded px-6 py-2 w-52 hover:bg-[#0b6bb0] focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] transition"
                    >
                        Reset Password
                    </button>
                </div>
                
                <p class="text-center text-gray-400 text-xs font-sans">
                    Remember your password?
                    <a href="{{ url('/login') }}" class="text-[#0D7AC6] hover:underline">Back to Login</a>
                </p>
            </form>
        </div>
    </section>
@endsection

@section('page_js')
<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.nextElementSibling;
        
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