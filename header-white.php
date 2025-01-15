<?php
/**
 * Header file for the white header variation
 */
?>

<!-- Navbar -->
<div class="flex flex-col bg-transparent text-black  px-6 py-4  relative">
  <div class="w-full flex justify-between items-center">
    <!-- Left Section -->
    <div class="w-full flex items-center gap-8">
    <a href="<?php echo home_url(); ?>" class=" flex items-center gap-4">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="Travel Animator Logo" class="h-20 w-20 object-contain">
    <h1 class="text-5xl font-bold tracking-widest">Travel Animator</h1>
</a>
    </div>

    <!-- Right Section for Large Screens -->
    <div class="hidden lg:flex w-full justify-end gap-8 items-center">
      <p class="hover:text-[#197BFF] cursor-pointer">Forum</p>
      <p class="hover:text-[#197BFF] cursor-pointer">Be Our Partner</p>
      <p class="hover:text-[#197BFF] cursor-pointer">Be An Influencer</p>
      <button class="bg-gradient-to-b from-[#0F4A99] to-[#197CFF] text-white bg-opacity-35 shadow-md rounded-3xl px-2.5 py-1.5 text-center">
        Get The App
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
    class="fixed top-0 right-0 h-full w-3/4 bg-white text-black transform translate-x-full transition-transform duration-500 ease-in-out z-50 lg:hidden shadow-lg"
  >
    <div class="p-6 flex flex-col gap-6">
      <button id="close-menu" class="text-black self-end">
        <!-- Close Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      <p class="py-2 text-center border-b border-gray-300 hover:text-[#197BFF] cursor-pointer">Forum</p>
      <p class="py-2 text-center border-b border-gray-300 hover:text-[#197BFF] cursor-pointer">Be Our Partner</p>
      <p class="py-2 text-center border-b border-gray-300 hover:text-[#197BFF] cursor-pointer">Be An Influencer</p>
      <button class="bg-[#197BFF] text-white shadow-md rounded-3xl px-4 py-2 text-center w-full mt-4">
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
</script>
