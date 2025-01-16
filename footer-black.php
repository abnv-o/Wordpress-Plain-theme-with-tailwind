<?php

/**
 * Footer template
 */
?>

<!-- Footer -->
<div class="bg-[#121216] w-full m-0 flex flex-col items-center relative  ">
    <!-- stamp pics -->
    <div class="absolute -top-32 z-30">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/stamppics.png" alt="Travel Animator stamps pics" class=" object-contain">
    </div>
    <div class="w-full h-full flex flex-col items-center mt-24 relative overflow-hidden">


        
        <!-- curverd text pic -->
        <div class="mt-24  justify-center items-center  bottom-0 z-50 ">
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

        <div class="h-[35vh] w-full rounded-full absolute blur-3xl opacity-35 -bottom-[20rem] -z-10 bg-[#4384D8]">

        </div>

        <!-- buttons for pages -->

        <div class="w- flex flex-col lg:flex-row items-center justify-center absolute bottom-1 gap-6 lg:gap-6 z-30 ">
            <div class="lg:flex gap-6">
            <button class="bg-black text-white bg-opacity-35 text-xl rounded-full px-6 py-3 lg:text-sm lg:w-[141px] lg:h-[32px]  lg:p-0 ">Privacy Policy</button>
            <button class="bg-black text-white bg-opacity-35 text-xl rounded-full px-6 py-3 lg:text-sm lg:w-[141px] lg:h-[32px]  lg:p-0 ">Terms Of Service</button>
            <button class="bg-black text-white bg-opacity-35 text-xl rounded-full px-6 py-3 lg:text-sm lg:w-[141px] lg:h-[32px]  lg:p-0 ">Cookie Policy</button>
            </div>

            
           
        </div>

    </div>



</div>