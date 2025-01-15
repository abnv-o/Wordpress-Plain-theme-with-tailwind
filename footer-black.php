<?php

/**
 * Footer template
 */
?>

<!-- Footer -->
<div class="bg-#[121216] w-full m-0 flex flex-col items-center relative">
    <!-- stamp pics -->
    <div class="absolute -top-24 z-30">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/stamppics.png" alt="Travel Animator stamps pics" class=" object-contain">
    </div>
    <div class="w-full h-full flex flex-col items-center mt-24 relative">


        
        <!-- curverd text pic -->
        <div class="mt-24  justify-center items-center ">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/footer-black.png" alt="Travel Animator curved text" class="  object-contain ">
        </div>

        <!-- boat pic -->
        <div class="z-10">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/boat.png" alt="Travel Animator boat picture" class=" object-fill">
        </div>

        <!-- globe -->

        <div class="w-full flex justify-center z-10">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/globe.png" alt="Travel Animator earth picture" class=" object-contain">
        </div>

        <div class="h-[35vh] w-[125vh] rounded-full absolute blur-3xl opacity-35 -bottom-0 -z-10 bg-[#4384D8]">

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