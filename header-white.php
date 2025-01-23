<?php
/**
 * Header file for the white header variation
 */
?>

<!-- Navbar -->
<div class="flex flex-col bg-transparent text-black  px-6 py-4  relative">
  <div class="w-full flex justify-between items-center">
    <!-- Left Section -->
    <div class="w-full flex items-center gap-2">
    <a href="<?php echo home_url(); ?>" class=" flex items-center gap-1 lg:gap-1">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="Travel Animator Logo" class="h-20 w-20 lg:h-12 lg:w-12 object-contain">
    <h1 class="text-4xl lg:text-2xl font-bold tracking-widest">Travel Animator</h1>
</a>
    </div>

    <!-- Right Section for Large Screens -->
    <div class="hidden lg:flex w-full justify-end gap-8  items-center">
    <a href="http://support.travelanimator.com/" class="hover:text-blue-500">Forum</a>
      <a href="mailto:connect@lascade.com" class="hover:text-blue-500">Be Our Partner</a>
      <a href="https://airtable.com/appbc8jMEFA2bbnzx/pagwP6ZWi67qw4j3b/form" class="hover:text-blue-500">Be An Influencer</a>
      <a href="/hub" class="hover:text-blue-500">Blogs</a>
      <button class="getAppButton bg-gradient-to-b from-[#197CFF] to-[#0F4A99] text-white bg-opacity-35 shadow-md rounded-3xl px-4 py-1.5 text-center">
Get the app
      </button>
    </div>

    <!-- Hamburger Menu Button for Small and Medium Screens -->
    <button id="hamburger-btn" class="text-black lg:hidden">
      <!-- Hamburger Icon (SVG) -->
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-20 h-20">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>
  </div>

 <!-- Mobile Menu (Dropdown for Small and Medium Screens) -->
<div
  id="mobile-menu"
  class="fixed top-0 right-0 h-full w-full bg-white text-black transform translate-x-full transition-transform duration-500 ease-in-out z-50 lg:hidden flex flex-col items-center p-4"
>
  <!-- Close Button -->
  <button id="close-menu" class="text-black absolute top-4 right-4">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-20 h-20">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
    </svg>
  </button>

  <!-- Links -->
  <div class="p-4 flex flex-col gap-6 items-center w-full mt-[250px]">
    <a href="http://support.travelanimator.com/"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 border-b border-gray-300 w-full text-gray-800"
    >
      Forum
    </a>
    <a href="mailto:connect@lascade.com"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 border-b border-gray-300 w-full text-gray-800"
    >
      Be Our Partner
    </a>
    <a href="https://airtable.com/appbc8jMEFA2bbnzx/pagwP6ZWi67qw4j3b/form"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 border-b border-gray-300 w-full text-gray-800"
    >
      Be An Influencer
    </a>
    <a href="/hub"
       class="py-4 text-4xl text-center font-semibold hover:text-blue-600 border-b border-gray-300 w-full text-gray-800"
    >
      Blogs
    </a>
    
    <button 
       class="getAppButton  py-4 text-4xl text-center font-semibold hover:text-blue-600 w-full text-gray-800"
    >
      Get The App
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
</script>
