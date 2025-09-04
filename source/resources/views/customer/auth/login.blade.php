@extends('customer.layouts.app')
@section('title', 'Sign In')

@section('content')
<script>
 /*  window.fbAsyncInit = function() {
    FB.init({
      appId      : '536616050284493',
      cookie     : true,
      xfbml      : true,
      version    : 'v5.0'
    });
      
    FB.AppEvents.logPageView();   
      
  };

  (function(d, s, id){
     var js, fjs = d.getElementsByTagName(s)[0];
     if (d.getElementById(id)) {return;}
     js = d.createElement(s); js.id = id;
     js.src = "https://connect.facebook.net/en_US/sdk.js";
     fjs.parentNode.insertBefore(js, fjs);
   }(document, 'script', 'facebook-jssdk'));
   
   FB.getLoginStatus(function(response) {
    statusChangeCallback(response);
	
	function checkLoginState() {
  FB.getLoginStatus(function(response) {
    statusChangeCallback(response);
  });
}
}); */
</script>	

    <!-- Hero Banner -->
    <section class="relative w-full max-w-full h-96 overflow-hidden pt-16">
        <img alt="Sign in hero image" class="w-full h-full object-cover object-left md:object-bottom" src="{{ asset('public/assets/signup/signup_img_01.jpg') }}"/>
        <div class="absolute inset-0 flex flex-col justify-center items-center" style="background-color: rgba(255, 255, 255, 0);">
            <h1 class="mt-6 md:mt-0 text-[#0D7AC6] font-black text-3xl md:text-4xl lg:text-5xl">
                Sign In
            </h1>
            <p class="text-sm text-black/80 mt-2 select-none">
                <a href="{{ url('/') }}" class="hover:underline">Home</a> » Sign In
            </p>
            </div>
        </section>

    <!-- Login Form -->
    <section class="max-w-5xl mx-auto px-4 py-8 mb-16">
        <div class="max-w-4xl w-full bg-[#fcfcfc] mx-auto rounded-lg shadow-sm">
            <section class="bg-[#f2f2f2] text-gray-500 font-semibold text-sm px-6 md:px-16 py-4 rounded-t-lg">
                SIGN INTO YOUR ACCOUNT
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
            
            <form action="{{ url('/login') }}" method="post" class="px-4 md:px-16 py-8 space-y-6">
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
                
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                    <div class="flex items-center">
                        <input type="checkbox" id="rememberme" name="rememberme" class="h-4 w-4 text-[#0D7AC6] focus:ring-[#0D7AC6] border-gray-300 rounded">
                        <label for="rememberme" class="ml-2 text-sm text-gray-600">Remember Me</label>
                    </div>
                    <a href="{{ url('password/forgot') }}" class="text-sm text-[#0D7AC6] hover:underline">Forgot Password?</a>
                </div>
                
                <div class="flex justify-center pt-4">
                    <button
                        type="submit"
                        class="bg-[#0D7AC6] text-white text-sm font-medium rounded-md px-8 py-3 w-full sm:w-auto min-w-[160px] hover:bg-[#0b6bb0] focus:outline-none focus:ring-2 focus:ring-[#0D7AC6] transition duration-200"
                    >
                        Sign In
                    </button>
                </div>
                
                <!-- Facebook Login -->
                <div class="flex justify-center pt-2">
                    <a href="{{ url('auth/facebook') }}" class="w-full sm:w-auto min-w-[280px] bg-[#4267B2] text-white text-sm font-medium rounded-md px-6 py-3 hover:bg-[#365899] focus:outline-none focus:ring-2 focus:ring-[#4267B2] transition duration-200 text-center">
                        <i class="fab fa-facebook-f mr-2"></i>Continue with Facebook
                    </a>
                </div>
                
                <div class="border-t border-gray-200 pt-6">
                    <p class="text-center text-gray-500 text-sm">
                        Don't have an account yet?
                        <a href="{{ url('/register') }}" class="text-[#0D7AC6] hover:underline font-medium">Sign Up</a>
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