<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('public/customer/img/favicon.ico')); ?>"/>

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo e(asset('public/customer/img/favicon.ico')); ?>" type="image/x-icon" />
    <link rel="apple-touch-icon" href="<?php echo e(asset('public/customer/img/apple-touch-icon.png')); ?>">

    <!-- CSRF Token -->
    <title><?php echo $__env->yieldContent('title', config('app.name', 'Kellbell')); ?></title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- jQuery - Load early to prevent undefined errors -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- PNotify for notifications -->
    <link rel="stylesheet" href="<?php echo e(asset('public/admin/vendor/pnotify/pnotify.custom.css')); ?>">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('public/customer/css/custom.css')); ?>">

    <!-- Page specific CSS -->
    <?php echo $__env->yieldContent('page_css'); ?>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        /* Loading Screen Styles */
        #loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0D7AC6 0%, #0088C4 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease-out;
        }
        
        #loading-screen.fade-out {
            opacity: 0;
            pointer-events: none;
        }
        
        .loader-content {
            text-align: center;
            color: white;
        }
        
        .loader-svg {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .loader-svg svg {
            width: 100%;
            height: 100%;
        }
        
        .loader-text {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }
        
        .loader-subtext {
            font-size: 14px;
            opacity: 0.8;
            font-weight: 300;
        }
    </style>
</head>
<body data-spy="scroll" data-target=".header-nav-main nav" data-offset="200">
    <!-- Loading Screen -->
    <div id="loading-screen">
        <div class="loader-content">
            <div class="loader-svg" style="margin-left:60px;">
                <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'>
                    <circle fill='#FFFFFF' stroke='#FFFFFF' stroke-width='15' r='15' cx='35' cy='100'>
                        <animate attributeName='cx' calcMode='spline' dur='2' values='35;165;165;35;35' keySplines='0 .1 .5 1;0 .1 .5 1;0 .1 .5 1;0 .1 .5 1' repeatCount='indefinite' begin='0'></animate>
                    </circle>
                    <circle fill='#FFFFFF' stroke='#FFFFFF' stroke-width='15' opacity='.8' r='15' cx='35' cy='100'>
                        <animate attributeName='cx' calcMode='spline' dur='2' values='35;165;165;35;35' keySplines='0 .1 .5 1;0 .1 .5 1;0 .1 .5 1;0 .1 .5 1' repeatCount='indefinite' begin='0.05'></animate>
                    </circle>
                    <circle fill='#FFFFFF' stroke='#FFFFFF' stroke-width='15' opacity='.6' r='15' cx='35' cy='100'>
                        <animate attributeName='cx' calcMode='spline' dur='2' values='35;165;165;35;35' keySplines='0 .1 .5 1;0 .1 .5 1;0 .1 .5 1;0 .1 .5 1' repeatCount='indefinite' begin='.1'></animate>
                    </circle>
                    <circle fill='#FFFFFF' stroke='#FFFFFF' stroke-width='15' opacity='.4' r='15' cx='35' cy='100'>
                        <animate attributeName='cx' calcMode='spline' dur='2' values='35;165;165;35;35' keySplines='0 .1 .5 1;0 .1 .5 1;0 .1 .5 1;0 .1 .5 1' repeatCount='indefinite' begin='.15'></animate>
                    </circle>
                    <circle fill='#FFFFFF' stroke='#FFFFFF' stroke-width='15' opacity='.2' r='15' cx='35' cy='100'>
                        <animate attributeName='cx' calcMode='spline' dur='2' values='35;165;165;35;35' keySplines='0 .1 .5 1;0 .1 .5 1;0 .1 .5 1;0 .1 .5 1' repeatCount='indefinite' begin='.2'></animate>
                    </circle>
                </svg>
            </div>
            <div class="loader-text">KELLBELL</div>
            <div class="loader-subtext">Loading your cleaning experience...</div>
        </div>
    </div>

    <?php echo $__env->make('customer.layouts.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make('customer.layouts.footer', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
    <script src="<?php echo e(asset('public/admin/vendor/pnotify/pnotify.custom.js')); ?>"></script>

    <!-- Custom JS -->
    <?php echo $__env->yieldContent('page_js'); ?>

    <!-- Mobile menu toggle script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>

    <!-- Loading Screen Script -->
    <script>
        $(document).ready(function() {
            // Hide loading screen when page is fully loaded
            $(window).on('load', function() {
                setTimeout(function() {
                    $('#loading-screen').addClass('fade-out');
                    setTimeout(function() {
                        $('#loading-screen').remove();
                    }, 500);
                }, 800); // Show loader for at least 800ms for better UX
            });
            
            // Fallback: Hide loading screen after 5 seconds if something goes wrong
            setTimeout(function() {
                if ($('#loading-screen').length) {
                    $('#loading-screen').addClass('fade-out');
                    setTimeout(function() {
                        $('#loading-screen').remove();
                    }, 500);
                }
            }, 5000);
        });
    </script>
</body>
</html>

