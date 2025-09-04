<!-- Responsive Navbar -->
<header>
  <nav class="bg-[#0a87c9] text-white w-full fixed z-50">
    <div class="mx-auto flex items-center justify-between max-w-7xl h-16 px-2">
      
      <!-- Logo -->
      <div class="font-semibold text-2xl sm:text-3xl select-none">
        <a href="<?php echo e(url('/')); ?>" class="text-white hover:text-white no-underline">
          KELLBELL
                        </a>
                    </div>

      <!-- Desktop Links -->
      <div class="hidden md:flex items-center space-x-6 text-sm font-medium ml-16">
        <a class="<?php echo e(Session::get('menu') == 'home' ? 'underline decoration-white decoration-2 underline-offset-4' : 'hover:underline'); ?>" href="<?php echo e(url('/')); ?>">Home</a>
        <a class="hover:underline" href="<?php echo e(url('/about')); ?>">About Us</a>
        <a class="hover:underline" href="<?php echo e(url('/contact_us/')); ?>">Contact Us</a>
        <?php if(Auth::check() && Auth::user()->staff_id == '-1'): ?>
          <a class="hover:underline" href="<?php echo e(url('/become_cleaner')); ?>">Become a Cleaner</a>
                                <?php endif; ?>
        <a class="hover:underline" href="<?php echo e(route('customer.faq.index')); ?>">FAQ's</a>
                    </div>

      <!-- Desktop Buttons -->
      <div class="hidden md:flex items-center space-x-3">
        <?php if(!Auth::check() || (Auth::check() && Auth::user()->staff_id == '-1')): ?>
          <a href="<?php echo e(route('customer.help.index')); ?>" style="color: #fff" class="bg-yellow-400 text-[#0D7AC6] text-xs font-semibold px-4 py-2 rounded-md hover:bg-yellow-300 transition">Help</a>
                                        <?php endif; ?>

                                        <?php if(Auth::check()): ?>
											<?php if(Auth::user()->staff_id != '-1'): ?>
            <a href="<?php echo e(url('/profile/calender')); ?>" class="bg-white text-[#0D7AC6] text-xs font-semibold px-4 py-2 rounded-md hover:bg-gray-100 transition">Calendar</a>
                                            <?php endif; ?>
          <a href="<?php echo e(url('/profile/1')); ?>" class="bg-white text-[#0D7AC6] text-xs font-semibold px-4 py-2 rounded-md hover:bg-gray-100 transition">
                                                    <i class="fa fa-user"></i> Account
          </a>
                                                                                <?php else: ?>
          <a href="<?php echo e(url('/login')); ?>" class="bg-white text-[#0D7AC6] text-xs font-semibold px-4 py-2 rounded-md hover:bg-gray-100 transition">
                                                    <i class="fa fa-user"></i> Sign In
                                                </a>
                                        <?php endif; ?>

        <?php if(!Auth::check() || (Auth::check() && Auth::user()->staff_id == '-1')): ?>
          <a href="<?php echo e(route('customer.booking.index')); ?>" class="bg-[#0D7AC6] border border-white text-white text-xs font-semibold px-4 py-2 rounded-md hover:bg-white hover:text-[#0D7AC6] transition">Book a Clean</a>
                                        <?php endif; ?>
                    </div>

      <!-- Mobile Menu Toggle -->
      <button id="menu-toggle" class="md:hidden flex items-center justify-center w-10 h-10 focus:outline-none">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </button>
                                </div>

    <!-- Mobile Menu (hidden by default) -->
    <div id="mobile-menu" class="md:hidden hidden px-4 pt-2 pb-4 space-y-2 bg-[#0D7AC6] text-sm font-medium">
      <a href="<?php echo e(url('/')); ?>" class="block py-2 border-b border-white/20 <?php echo e(Session::get('menu') == 'home' ? 'font-bold' : ''); ?>">Home</a>
      <a href="<?php echo e(url('/about')); ?>" class="block py-2 border-b border-white/20">About Us</a>
      <a href="<?php echo e(url('/contact_us/')); ?>" class="block py-2 border-b border-white/20">Contact Us</a>
      <?php if(Auth::check() && Auth::user()->staff_id == '-1'): ?>
        <a href="<?php echo e(url('/become_cleaner')); ?>" class="block py-2 border-b border-white/20">Become a Cleaner</a>
      <?php endif; ?>
      <a href="<?php echo e(route('customer.faq.index')); ?>" class="block py-2 border-b border-white/20">FAQ's</a>
      
      <?php if(!Auth::check() || (Auth::check() && Auth::user()->staff_id == '-1')): ?>
        <a href="<?php echo e(route('customer.help.index')); ?>" style="color: #fff" class="w-full bg-yellow-400 text-white font-semibold py-2 rounded-md hover:bg-yellow-300 transition block text-center mt-4">Help</a>
      <?php endif; ?>
      
      <?php if(Auth::check()): ?>
        <?php if(Auth::user()->staff_id != '-1'): ?>
          <a href="<?php echo e(url('/profile/calender')); ?>" class="w-full bg-white text-[#0D7AC6] font-semibold py-2 rounded-md hover:bg-gray-100 transition block text-center mt-2">Calendar</a>
        <?php endif; ?>
        <a href="<?php echo e(url('/profile/1')); ?>" class="w-full bg-white text-[#0D7AC6] font-semibold py-2 rounded-md hover:bg-gray-100 transition block text-center mt-2">
          <i class="fa fa-user"></i> Account
        </a>
      <?php else: ?>
        <a href="<?php echo e(url('/login')); ?>" class="w-full bg-white text-[#0D7AC6] font-semibold py-2 rounded-md hover:bg-gray-100 transition block text-center mt-2">
          <i class="fa fa-user"></i> Sign In
        </a>
                                    <?php endif; ?>

      <?php if(!Auth::check() || (Auth::check() && Auth::user()->staff_id == '-1')): ?>
        <a href="<?php echo e(route('customer.booking.index')); ?>" class="w-full border border-white text-white font-semibold py-2 rounded-md hover:bg-white hover:text-[#0D7AC6] transition block text-center mt-2">Book a Clean</a>
                    <?php endif; ?>
    </div>
  </nav>
</header>

<script type="text/javascript">
    function onChangeArrow(obj)
    {
        if($('.sub-summary').hasClass('in')){
            // open
            $('.btnSummaryMenu i').removeClass('fa-angle-up');
            $('.btnSummaryMenu i').addClass('fa-angle-down');
        }else {
            // close
            $('.btnSummaryMenu i').addClass('fa-angle-up');
            $('.btnSummaryMenu i').removeClass('fa-angle-down');
        }
    }
</script>


<style>
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Poppins', sans-serif !important;
        font-weight: 700 !important;
    }
</style>
