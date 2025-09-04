<!-- footer -->
<footer class="bg-[#3e3e40] mx-auto text-center md:text-start py-10 text-gray-300">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex flex-col md:flex-row md:justify-between md:items-start space-y-8 md:space-y-0">
      <div class="flex flex-col space-y-1 text-xs font-semibold">
        <span class="text-white pb-1">
          Get in Touch
        </span>
        <a class="text-gray-400 hover:text-white pb-1" href="<?php echo e(url('/contact_us/')); ?>">
          CONTACT US
        </a>
        <a class="text-gray-400 hover:text-white pb-1" href="<?php echo e(url('/about')); ?>">
          ABOUT US
        </a>
        <a class="text-gray-400 hover:text-white pb-1" href="<?php echo e(url('/become_cleaner')); ?>">
          BECOME A CLEANER
        </a>
        <a class="text-gray-400 hover:text-white pb-1" href="#formModal" data-toggle="modal">
          REDEEM VOUCHER
        </a>
        <a class="text-gray-400 hover:text-white pb-1" href="<?php echo e(route('customer.faq.index')); ?>">
          FAQS
        </a>
      </div>
      <div class="flex flex-col mt-4 space-y-1 text-xs text-gray-400">
        <a class="text-gray-400 hover:text-white pb-1" href="<?php echo e(route('customer.help.index')); ?>">
          HELP
        </a>
        <a class="text-gray-400 hover:text-white pb-1" href="<?php echo e(url('/policy')); ?>">
          PRIVACY POLICY
        </a>
        <a class="text-gray-400 hover:text-white pb-1" href="<?php echo e(url('/terms')); ?>">
          TERMS & CONDITIONS
        </a>
      </div>
      <div class="flex flex-col space-y-3 text-xs font-semibold">
        <span class="text-lg">
          Follow Us
        </span>
        <div class="flex space-x-3 mx-auto md:mx-0 text-gray-300">
          <a aria-label="Facebook" class="hover:text-white" href="http://www.facebook.com/" target="_blank">
            <div class="h-8 w-8 rounded-full bg-white flex items-center justify-center">
              <i class="fab fa-facebook-f text-[#3e3e40] text-sm"></i>
            </div>
          </a>
          <a aria-label="Twitter" class="hover:text-white" href="http://www.twitter.com/" target="_blank">
            <div class="h-8 w-8 rounded-full bg-white flex items-center justify-center">
              <i class="fab fa-twitter text-[#3e3e40] text-sm"></i>
            </div>
          </a>
          <a aria-label="LinkedIn" class="hover:text-white" href="http://www.linkedin.com/" target="_blank">
            <div class="h-8 w-8 rounded-full bg-white flex items-center justify-center">
              <i class="fab fa-linkedin-in text-[#3e3e40] text-sm"></i>
            </div>
          </a>
        </div>
        <form id="signup" class="hidden md:block flex mx-6 md:mx-0 space-x-28 md:space-x-2 bg-white rounded-md py-2 md:py-1 divide-x divide-gray-400" action="<?php echo e(url('contact_us/newsletterSubscribe')); ?>" method="post">
				  <?php echo e(csrf_field()); ?>

          <input class="text-xs px-2 text-gray-900 flex-1" name="email" id="email" placeholder="Your email address" required type="email"/>
          <button class="text-[#3e3e40] text-xs px-3 hover:bg-gray-600" type="submit">
            Go
          </button>
                </form>
				<div id="response"></div>
        <div class="flex space-x-2 mx-auto md:mx-0">
          <img alt="App Store badge with black background and white text" class="h-7" height="30" src="<?php echo e(asset('public/assets/home/apple.svg')); ?>" width="90"/>
          <img alt="Google Play badge with black background and white text" class="h-7" height="30" src="<?php echo e(asset('public/assets/home/play.svg')); ?>" width="90"/>
        </div>
      </div>
    </div>
  </div>
</footer>
<div class="bg-white max-w-7xl mx-auto">
  <p class="text-gray-400 text-center py-2" style="font-size: 10px;">© Copyright 2024. All Rights Reserved.</p>
</div>

<!-- modal for redeem voucher -->
<div id="formModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
  <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
    <div class="mt-3">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-medium text-gray-900">Redeem Voucher</h3>
        <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal()">
          <span class="sr-only">Close</span>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <div class="mb-4">
        <form id="demo-form" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Voucher Code</label>
            <input type="text" name="voucher_code" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter Here..." required/>
          </div>
        </form>
      </div>
      <div class="flex justify-end space-x-3">
        <button type="button" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition" onclick="closeModal()">Close</button>
        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Redeem</button>
        </div>
    </div>
  </div>
</div>


<script type="text/javascript">
  // Modal functions
  function openModal() {
    document.getElementById('formModal').classList.remove('hidden');
  }
  
  function closeModal() {
    document.getElementById('formModal').classList.add('hidden');
  }
  
  // Close modal when clicking outside
  document.getElementById('formModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeModal();
    }
  });

  $(document).ready(function() {
    // Update the redeem voucher link to use the new modal
    $('a[href="#formModal"]').on('click', function(e) {
      e.preventDefault();
      openModal();
    });

		$("#signup").submit(function(e) {
			e.preventDefault();
			// jQuery Validation
			$("#signup").validate({
				// if valid, post data via AJAX
				submitHandler: function(form) {
          $.post("<?php echo e(url('contact_us/newsletterSubscribe')); ?>", {  
            email: $("#email").val(), 
            _token: '<?php echo e(csrf_token()); ?>' 
          }, function(data) {
						$('#response').html(data);
					});
				},
				// all fields are required
				rules: {
					email: {
						required: true,
						email: true
					}
				}
      });
			});
		});
	</script>  