<?php

/**
 * Footer template
 */
?>

<!-- Footer -->
<div class="bg-gray-100  w-full m-0 flex flex-col items-center relative">
    <!-- stamp pics -->
    <div class="absolute -top-20 lg:-top-36 ">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/stamppics.png" alt="Travel Animator stamps pics" class=" object-cover z-20">
    </div>
    <div class="w-full h-full flex flex-col items-center mt-4 relative">


        <div class="w-8/12 lg:w-6/12 relative ">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/curvedtext2.png" alt="Travel Animator curved text" class=" object-contain h-32 absolute top-14 left-4  ">
        </div>

        <!-- curverd text pic -->
        <div class="mt-24 ">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/curvedtext.png" alt="Travel Animator curved text" class="  object-contain h-40">
        </div>

        <!-- boat pic -->
        <div class="">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/boat.png" alt="Travel Animator boat picture" class=" object-contain">
        </div>

        <!-- globe -->

        <div class="w-full flex justify-center">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/globe.png" alt="Travel Animator earth picture" class=" object-contain">
        </div>

        <!-- buttons for pages -->

        <div class="w- flex flex-col lg:flex-row items-center justify-center absolute bottom-1 gap-6 lg:gap-6 ">
            <div class="lg:flex gap-6">
            <button class="bg-white text-white bg-opacity-35 text-xl rounded-full px-6 py-4 lg:text-lg lg:px-2 lg:py-2">Privacy Policy</button>
            <button class="bg-white text-white bg-opacity-35 text-xl rounded-full px-6 py-4 lg:text-lg lg:px-2 lg:py-2">Terms Of Service</button>
            <button class="bg-white text-white bg-opacity-35 text-xl rounded-full px-6 py-4 lg:text-lg lg:px-2 lg:py-2">Cookie Policy</button>
            </div>

            <div class="lg:flex gap-6">
            <button class="bg-white text-white bg-opacity-35 text-xl rounded-full px-6 py-4 lg:text-lg lg:px-2 lg:py-2">About Us</button>
            <button class="bg-white text-white bg-opacity-35 text-xl rounded-full px-6 py-4 lg:text-lg lg:px-2 lg:py-2">Contact Us</button>
            </div>
           
        </div>

    </div>



</div>