<?php
/**
 * Header file
 */
?>

<!-- Navbar -->
<div id="header" class=" w-full bg-transparent lg:h-[735px] flex flex-col  lg:bg-gradient-to-b from-[#0F4A99] to-[#197CFF] text-white mt-4 mx-4  rounded-[2rem] relative overflow-hidden">
  <div class="w-full flex justify-between items-center px-6 py-4 z-10 overflow-hidden">
    <!-- Left Section -->
    <a href="<?php echo home_url(); ?>" class="w-1/2 flex items-center gap-0 lg:gap-1 ">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="Travel Animator Logo" class="h-20 w-20 lg:h-12 lg:w-12 object-contain">
    <h1 class="text-4xl lg:text-2xl font-bold tracking-widest">Travel Animator</h1>
</a>


    <!-- Right Section for Large Screens -->
    <div class="hidden lg:flex w-1/2 justify-end gap-8  items-center">
      <a href="http://support.travelanimator.com/" class="hover:text-gray-300">Forum</a>
      <a href="mailto:connect@lascade.com" class="hover:text-gray-300">Be Our Partner</a>

      <a href="https://airtable.com/appbc8jMEFA2bbnzx/pagwP6ZWi67qw4j3b/form" class="hover:text-gray-300">Be An Influencer</a>
      <a href="/hub" class="hover:text-gray-300">Blogs</a>
      <button class="getAppButton bg-[#6D93C657] bg-opacity-35 shadow-md rounded-3xl px-4 py-1.5 text-center">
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
    <a href="/hub"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 border-b border-gray-300 w-full text-white "
    >
      Blogs
    </a>
    <a href="#"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 w-full border-b border-gray-300 text-white "
    >
      Get The App
    </a>
  </div>
</div>

  <!-- Bg image-->
  <div class="hidden lg:flex w-full h-[735] flex-col items-center justify-center absolute bottom-0 rounded-[2rem] overflow-hidden z-0 ">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/heroelement.svg" alt="hero image" class="w-full h-full object-cover object-center">
  </div>

  <div class="w-full  flex flex-col items-center z-20 text-8xl font-bold absolute top-32">
    <h1>Travel</h1>
    <h1 class=" " style="  color: transparent; -webkit-text-stroke: 1px white; text-stroke: 1px white; ">Animate</h1>
    <h1>Inspire!</h1>

  </div>

  <div class="hidden  lg:flex  absolute bottom-56 w-full justify-center items-center"> 
    <button class="py-5 px-16 bg-white shadow-lg rounded-full flex getAppButton text-[#197BFF] text-xl  font-bold  gap-2  mt-8  text-center ">
    
      Get the app <img src="<?php echo get_template_directory_uri(); ?>/assets/downarrow.png" alt="Travel Animator " class="object-contain -rotate-90  w-8 h-8 rounded-[3rem] ">

    
    </div>

    <div class="hidden lg:flex absolute bottom-0 mb-2 left-6 z-20 ">
    <button class="getAppleButton bg-[#6D93C657] bg-opacity-35 px-4 py-2  text-[#197BFF] rounded-l-3xl">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/apple.png" alt="hub banner" class="w-8 h-8 object-cover object-center">
    </button>

    <button class="getplayButton bg-[#6D93C657] bg-opacity-35 px-4 py-2  text-[#197BFF] rounded-r-3xl">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/android.png" alt="hub banner" class="w-8 h-8 object-cover object-center">
    </button>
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


  document.querySelectorAll(".getAppButton").forEach(button => {
    button.addEventListener("click", function () {
        const userAgent = navigator.userAgent || navigator.vendor || window.opera;

        // Check for iOS devices (iPhone, iPad, iPod)
        if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
            // Redirect to Apple App Store
            window.location.href = "https://apps.apple.com/in/app/travelanimator-journey-route/id6462844561";
        }
        // Check for Mac devices
        else if (/Macintosh|MacIntel|MacPPC|Mac68K/.test(userAgent)) {
            // Redirect to Apple App Store
            window.location.href = "https://apps.apple.com/in/app/travelanimator-journey-route/id6462844561";
        }
        // Check for Android devices
        else if (/android/i.test(userAgent)) {
            // Redirect to Google Play Store
            window.location.href = "https://play.google.com/store/apps/details?id=com.travelanimator.routemap&hl=en_IN&pli=1";
        }
        // Check for Windows and Linux users
        else if (/Win32|Win64|Windows|Linux/.test(userAgent)) {
            // Redirect to Google Play Store
            window.location.href = "https://play.google.com/store/apps/details?id=com.travelanimator.routemap&hl=en_IN&pli=1";
        }
        // Default fallback
        else {
            // Redirect to a general page if the OS is not identified
            window.location.href = "https://www.travelanimator.com/get-the-app"; // Replace with your fallback URL
        }
    });
});
// playstore only
  document.querySelectorAll(".getplayButton").forEach(button => {
    button.addEventListener("click", function () {
        const userAgent = navigator.userAgent || navigator.vendor || window.opera;

        // Check for iOS devices (iPhone, iPad, iPod)
        if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
            // Redirect to Apple App Store
            window.location.href = "https://play.google.com/store/apps/details?id=com.travelanimator.routemap&hl=en_IN&pli=1";
        }
        // Check for Mac devices
        else if (/Macintosh|MacIntel|MacPPC|Mac68K/.test(userAgent)) {
            // Redirect to Apple App Store
            window.location.href = "https://play.google.com/store/apps/details?id=com.travelanimator.routemap&hl=en_IN&pli=1";
        }
        // Check for Android devices
        else if (/android/i.test(userAgent)) {
            // Redirect to Google Play Store
            window.location.href = "https://play.google.com/store/apps/details?id=com.travelanimator.routemap&hl=en_IN&pli=1";
        }
        // Check for Windows and Linux users
        else if (/Win32|Win64|Windows|Linux/.test(userAgent)) {
            // Redirect to Google Play Store
            window.location.href = "https://play.google.com/store/apps/details?id=com.travelanimator.routemap&hl=en_IN&pli=1";
        }
        // Default fallback
        else {
            // Redirect to a general page if the OS is not identified
            window.location.href = "https://play.google.com/store/apps/details?id=com.travelanimator.routemap&hl=en_IN&pli=1"; // Replace with your fallback URL
        }
    });
});
// apple only
  document.querySelectorAll(".getAppleButton").forEach(button => {
    button.addEventListener("click", function () {
        const userAgent = navigator.userAgent || navigator.vendor || window.opera;

        // Check for iOS devices (iPhone, iPad, iPod)
        if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
            // Redirect to Apple App Store
            window.location.href = "https://apps.apple.com/in/app/travelanimator-journey-route/id6462844561";
        }
        // Check for Mac devices
        else if (/Macintosh|MacIntel|MacPPC|Mac68K/.test(userAgent)) {
            // Redirect to Apple App Store
            window.location.href = "https://apps.apple.com/in/app/travelanimator-journey-route/id6462844561";
        }
        // Check for Android devices
        else if (/android/i.test(userAgent)) {
            // Redirect to Google Play Store
            window.location.href = "https://apps.apple.com/in/app/travelanimator-journey-route/id6462844561";
        }
        // Check for Windows and Linux users
        else if (/Win32|Win64|Windows|Linux/.test(userAgent)) {
            // Redirect to Google Play Store
            window.location.href = "https://apps.apple.com/in/app/travelanimator-journey-route/id6462844561";
        }
        // Default fallback
        else {
            // Redirect to a general page if the OS is not identified
            window.location.href = "https://apps.apple.com/in/app/travelanimator-journey-route/id6462844561";; // Replace with your fallback URL
        }
    });
});

</script>
