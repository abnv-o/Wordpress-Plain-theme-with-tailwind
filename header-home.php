<?php
/**
 * Header file
 */
?>

<!-- Navbar -->
<div id="header" class=" bg-transparent lg:h-[772px] flex flex-col  lg:bg-gradient-to-b from-[#0F4A99] to-[#197CFF] text-white mt-4 mx-4  rounded-[2rem] relative overflow-hidden">
  <div class="w-full flex justify-between items-center px-6 py-4 z-10 overflow-hidden">
    <!-- Left Section -->
    <a href="<?php echo home_url(); ?>" class="w-1/2 flex items-center gap-4 lg:gap-2 ">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="Travel Animator Logo" class="h-20 w-20 lg:h-12 lg:w-12 object-contain">
    <h1 class="text-4xl lg:text-2xl font-bold tracking-widest">Travel Animator</h1>
</a>


    <!-- Right Section for Large Screens -->
    <div class="hidden lg:flex w-1/2 justify-end gap-8  items-center">
      <a href="http://support.travelanimator.com/">Forum</a>
      <a href="mailto:connect@lascade.com">Be Our Partner</a>

      <a href="https://airtable.com/appbc8jMEFA2bbnzx/pagwP6ZWi67qw4j3b/form">Be An Influencer</a>
      <button class="getAppButton bg-[#6D93C657] bg-opacity-35 shadow-md rounded-3xl px-2.5 py-1.5 text-center">
Get the app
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
  class="fixed top-0 right-0 h-full w-full bg-[#182328] text-black transform translate-x-full transition-transform duration-500 ease-in-out z-50 lg:hidden flex flex-col items-center p-4"
>
  <!-- Close Button -->
  <button id="close-menu" class="text-white absolute top-4 right-4">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-20 h-20">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
    </svg>
  </button>

  <!-- Links -->
  <div class="p-4 flex flex-col gap-6 items-center w-full mt-[250px] ">
    <a href="http://support.travelanimator.com/"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 border-b border-gray-200 w-full text-white "
    >
      Forum
    </a>
    <a href="mailto:connect@lascade.com"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 border-b border-gray-300 w-full text-white "
    >
      Be Our Partner
    </a>
    <a href="https://airtable.com/appbc8jMEFA2bbnzx/pagwP6ZWi67qw4j3b/form"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 border-b border-gray-300 w-full text-white "
    >
      Be An Influencer
    </a>
    <a href="#"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 w-full border-b border-gray-300 text-white "
    >
      Get The App
    </a>
  </div>
</div>

  <!-- Bg image-->
  <div class="hidden lg:flex w-full h-[772] flex-col items-center justify-center absolute bottom-0 rounded-[2rem] overflow-hidden z-0 ">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/heroelement.svg" alt="hero image" class="w-full h-full object-cover object-center">
  </div>

  <div class="w-full  flex flex-col items-center z-20 text-8xl font-bold absolute top-32">
    <h1>Travel</h1>
    <h1 class=" " style="  color: transparent; -webkit-text-stroke: 1px white; text-stroke: 1px white; ">Animate</h1>
    <h1>Inspire!</h1>

  </div>

  <div class="hidden  lg:flex  absolute bottom-56 w-full justify-center items-center"> 
    <button class="py-5 px-16 bg-white shadow-lg rounded-full flex getAppButton text-[#197BFF] text-xl  font-bold      text-center ">
    
      Create video now 
    
    </div>
    
  </div>

  <div class="hidden lg:flex absolute -bottom-28 left-6 ">
    <button class="getAppButton bg-[#6D93C657] bg-opacity-35 px-4 py-2  text-[#197BFF] rounded-l-3xl">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/apple.png" alt="hub banner" class="w-full h-full object-cover object-center">
    </button>

    <button class="getAppButton bg-[#6D93C657] bg-opacity-35 px-4 py-2  text-[#197BFF] rounded-r-3xl">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/android.png" alt="hub banner" class="w-full h-full object-cover object-center">
    </button>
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


  document.querySelectorAll(".getAppButton").forEach(button => {
    button.addEventListener("click", function () {
      const userAgent = navigator.userAgent || navigator.vendor || window.opera;

      if (/android/i.test(userAgent)) {
        // Redirect to Google Play Store
        window.location.href = "https://play.google.com/store/apps/details?id=com.travelanimator.routemap&hl=en_IN&pli=1";
      } else if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
        // Redirect to Apple App Store
        window.location.href = "https://apps.apple.com/in/app/travelanimator-journey-route/id6462844561";
      }
    });
  });
</script>
