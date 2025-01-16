<?php
/**
 * Header file
 */
?>

<!-- Navbar -->
<div id="header" class=" bg-transparent lg:h-[95vh] flex flex-col lg:bg-gradient-to-b from-[#0F4A99] to-[#197CFF] text-white mt-0 mx-4  rounded-[2rem] relative">
  <div class="w-full flex justify-between items-center px-6 py-4 z-10">
    <!-- Left Section -->
    <a href="<?php echo home_url(); ?>" class="w-1/2 flex items-center gap-4 ">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="Travel Animator Logo" class="h-20 w-20 lg:h-12 lg:w-12 object-contain">
    <h1 class="text-4xl lg:text-2xl font-bold tracking-widest">Travel Animator</h1>
</a>


    <!-- Right Section for Large Screens -->
    <div class="hidden lg:flex w-1/2 justify-end gap-8 items-center">
      <p>Forum</p>
      <p>Be Our Partner</p>
      <p>Be An Influencer</p>
      <button class="bg-[#6D93C657] bg-opacity-35 shadow-md rounded-3xl px-2.5 py-1.5 text-center">
Get the button
      </button>
    </div>

    <!-- Hamburger Menu Button for Small and Medium Screens -->
    <button id="hamburger-btn" class="text-white lg:hidden">
      <!-- Hamburger Icon (SVG) -->
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-20 h-20">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>
  </div>

  <!-- Mobile Menu (Dropdown for Small and Medium Screens) -->
  <div
    id="mobile-menu"
    class="fixed top-0 right-0 h-full w-1/2 bg-[#182328] text-white  transform translate-x-full transition-transform duration-500 ease-in-out z-50 lg:hidden"
  >
    <div class="p-4 flex flex-col gap-4">
      <button id="close-menu" class="text-black self-end">
        <!-- Close Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      <p class="py-2 text-center border-b border-gray-300 hover:text-blue-600">Forum</p>
      <p class="py-2 text-center border-b border-gray-300 hover:text-blue-600">Be Our Partner</p>
      <p class="py-2 text-center border-b border-gray-300 hover:text-blue-600">Be An Influencer</p>
      <button class=" bg-[#197BFF] text-white shadow-md rounded-3xl px-4 py-2 text-center w-full mt-4">
        Get The App
      </button>
    </div>
  </div>

  <!-- Bg image-->
  <div class="hidden lg:flex w-full h-[772] flex-col items-center justify-center absolute bottom-0 rounded-[2rem] overflow-hidden z-0 ">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/hub2.png" alt="hub banner" class="w-full h-full object-cover object-center">
  </div>

  <div class="hidden lg:flex  absolute bottom-56 w-full justify-center items-center"> 
    <div class="py-5 px-16 bg-white shadow-lg rounded-full flex">
    <a
      href="<?php echo site_url('/'); ?>"
      class=" text-[#197BFF] text-xl  font-bold       text-center"
    >
      Create video now 
    </a>
    </div>
    
  </div>

  <div class="hidden lg:flex absolute bottom-4 left-4 ">
    <button class="bg-[#6D93C657] bg-opacity-35 px-4 py-2  text-[#197BFF] rounded-l-3xl">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/apple.png" alt="hub banner" class="w-full h-full object-cover object-center">
    </button>

    <button class="bg-[#6D93C657] bg-opacity-35 px-4 py-2  text-[#197BFF] rounded-r-3xl">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/android.png" alt="hub banner" class="w-full h-full object-cover object-center">
    </button>
  </div>

  
  <!-- QR Code and Text -->
   <div class="hidden">

   
  <div class=" flex flex-col justify-center items-center bg-white rounded-3xl bg-opacity-5 gap-4 absolute ">
        <!-- QR Code -->
        <div class=" lg:flex w-1/2  items-center justify-center ">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/qrcode.png" alt="Travel Animator QR Code" class="object-contain">
        </div>

        <!-- Text -->
        <div class="flex justify-start items-center text-lg font-normal  opacity-50">
          <p>
            Download <br> the app now
          </p>
        </div>
      </div>
      </div>

  
</div>

<!-- JavaScript to Toggle the Mobile Menu -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const hamburgerBtn = document.getElementById("hamburger-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    const closeMenu = document.getElementById("close-menu");

    // Open Menu
    hamburgerBtn.addEventListener("click", function () {
      mobileMenu.classList.remove("translate-x-full");
      mobileMenu.classList.add("translate-x-0");
    });

    // Close Menu
    closeMenu.addEventListener("click", function () {
      mobileMenu.classList.remove("translate-x-0");
      mobileMenu.classList.add("translate-x-full");
    });
  });
</script>
