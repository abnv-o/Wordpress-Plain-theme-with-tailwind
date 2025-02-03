<?php
/**
 * Template Name: hub page abnv
 */ ?>

<!doctype html>
<html lang="en">
  <head>
<?php wp_head(); // WordPress hook for adding scripts, styles, and metadata ?>
   
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>" type="text/css" media="all" />
    <style>
      /* Styling for the semi-circular bottom curve */
      .clip-top-div {
        clip-path: ellipse(250% 100% at 50% 0%);
      }
    </style>

<div class="lg:hidden">
    <?php get_header('white'); ?>
</div>
<div class="hidden lg:block">
    <?php get_header(); ?>
</div>

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '339960005585947');
fbq('track', 'hub');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=339960005585947&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->



  </head>
  <body class="min-h-screen flex flex-col bg-gray-100 overflow-x-hidden relative ">
    <!-- Header Section -->
    

    <div class="relative flex flex-col items-center ">



    <!-- Main Content -->
    <main id="blog_card" class="  flex flex-col items-center w-full py-10 px-4  mb-0 lg:mb-0 relative z-10 clip-top-div bg-gray-100 ">
      <div class="mb-8 mt-6 lg:mt-0">
      <h1 class="text-6xl lg:text-4xl font-bold text-center mt-4 ">Latest Blogs</h1>
      </div>
    
      
      

      <!-- Blog Posts Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-16 lg:gap-6 w-full justify-items-center p-2 lg:p-0">
    <?php
    // Custom Query for Blog Posts
    $blog_query = new WP_Query(array(
        'post_type' => 'post', // Fetch only blog posts

        'paged' => get_query_var('paged') ? get_query_var('paged') : 1, // Handle pagination
    ));

    if ($blog_query->have_posts()) :
        while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
            <!-- Individual Blog Card -->
            <div class="h-[43vh] w-10/12 lg:h-[539px] lg:w-[404px] pt-8 px-8 lg:pt-2.5 lg:px-2.5 bg-white shadow-lg rounded-[4rem] lg:rounded-[3rem] overflow-hidden flex flex-col  items-center">
                <!-- Featured Image -->
                <div class="w-full h-3/4 lg:h-[343px] lg:w-[380px] overflow-hidden rounded-[4rem] lg:rounded-[3rem] flex ">
                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>" class="block w-full h-full">
                            <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title(); ?>" class="h-full w-full object-cover rounded-[3rem]">
                        </a>
                    <?php endif; ?>
                </div>

                <div class="flex flex-col items-center mt-2 pb-4 ">
                  <!-- Post Category and Date -->
                   <div class="flex flex-col  w-full text-3xl lg:text-sm text-center text-gray-400">
                    <p><?php echo get_the_category_list(', '); ?></p>
                    <p><?php echo get_the_date(); ?></p>
                   </div>

                   <!-- title -->
                   <div class="flex  text-5xl lg:text-xl font-medium  mt-4 text-center ">
                    <h1>
                      <a href="<?php the_permalink(); ?>" class="hover:text-blue-500">
                            <?php the_title(); ?>
                        </a>
                      </h1>
                   </div>
                </div>

                
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <!-- No Posts Found -->
        <p class="text-center text-gray-600 col-span-3">No posts found.</p>
    <?php endif;

    // Reset Post Data
    wp_reset_postdata();
    ?>
</div>


      <!-- Reviews Section -->
      <section id="reviews" class="hidden lg:flex flex-col container mx-auto py-36 mt-20  lg:mb-0 ">
    <h2 class="text-6xl lg:text-4xl font-bold text-center mb-16">Real reviews from the road</h2>
    <div class="grid grid-cols-1 justify-items-center lg:grid-cols-4 gap-6  mb-24">
      <?php
      $reviews_query = new WP_Query(array('post_type' => 'reviews', 'posts_per_page' => 8));
      if ($reviews_query->have_posts()) :
        while ($reviews_query->have_posts()) : $reviews_query->the_post(); ?>
          <div class="bg-white bg-opacity-5 shadow-xl  rounded-[6rem] lg:rounded-[3rem]  p-6 text-center flex flex-col items-center w-full min-h-[30vh] max-h-[30vh] lg:min-h-[50vh] lg:max-h-[50vh] overflow-hidden">
            <div class="flex justify-start items-center h-1/4  gap-12 lg:gap-6 w-full">
              <?php if (has_post_thumbnail()) : ?>
                <img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title(); ?>" class="w-28 h-28 lg:w-20 lg:h-20  rounded-full lg:rounded-full object-contain">
              <?php else : ?>
                <div class="w-24 h-24 rounded-full bg-gray-200 mb-4"></div>
              <?php endif; ?>
              <h3 class="text-5xl lg:text-xl font-medium text-[#0B161C]"><?php the_title(); ?></h3>
            </div>
            <div class="flex flex-wrap justify-center items-start h-3/4 overflow-hidden mt-6 p-8 lg:p-0">
              <p class="text-[#757575]  text-3xl lg:text-lg  text-start line-clamp-[8]"><?php echo wp_trim_words(get_the_content(), 100, '...'); ?></p>
            </div>
          </div>
        <?php endwhile;
      else : ?>
        <p class="text-center col-span-3 text-gray-500">No reviews available at the moment.</p>
      <?php endif;
      wp_reset_postdata(); ?>
    </div>
  </section>


<!-- review sm -->
<section id="reviews" class=" lg:hidden container mx-auto pt-36 mt-20 mb-64 lg:mb-0 lg:py-12">
  <h2 class="text-6xl lg:text-4xl font-bold text-center mb-16">Real reviews from the road</h2>
  <div id="reviews-container" class="grid grid-cols-1 justify-items-center lg:grid-cols-4 gap-10 lg:gap-6 mb-64">
    <?php
    $reviews_query = new WP_Query(array('post_type' => 'reviews', 'posts_per_page' => -1)); // Get all reviews
    if ($reviews_query->have_posts()) :
      $count = 0;
      while ($reviews_query->have_posts()) : $reviews_query->the_post();
        $count++;
        ?>
        <div class="review-card min-h-[30vh] max-h-[30vh] bg-white shadow-lg rounded-[6rem] flex flex-col w-full <?php echo ($count > 3) ? 'hidden' : ''; ?>">
          <!-- Head -->
          <div class="flex h-1/4 w-full gap-16 items-center p-4">
            <img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title(); ?>" class="w-32 h-32 rounded-full object-contain">
            <h3 class="text-5xl font-medium text-[#0B161C]"><?php the_title(); ?></h3>
          </div>

          <!-- Content -->
          <div class="w-full  px-8  pt-4 overflow-hidden">
            <p class="text-[#757575] text-[2.6rem] line-clamp-[7]"><?php echo wp_trim_words(get_the_content(), 39, '...'); ?></p>
          </div>
        </div>
      <?php endwhile;
    else : ?>
      <p class="text-center col-span-3 text-gray-500">No reviews available at the moment.</p>
    <?php endif;
    wp_reset_postdata(); ?>
  </div>
  <div class="flex justify-center mb-[60rem]">
    <button id="load-more-reviews" class="bg-white text-black shadow-lg px-20 py-6 rounded-full text-3xl ">View More</button>
  </div>
</section>



 

    </main>


    <!-- newsletter -->

 <div class="lg:hidden flex flex-col   h-[1400px] w-full    bg-gradient-to-br from-[#0080FF] to-[#00AEFF]  text-white rounded-[3rem] absolute z-30  bottom-[65rem] overflow-hidden    ">
  <div class="flex flex-col w-full h-full px-10 py-10  rounded-[3rem]  relative">

  
<!-- heading -->
 <div class="flex w-full font-bold mt-8 ">
  <h1 class="text-8xl">Subscribe to<br>our newsletter</h1>
</div>
<!-- para -->
<div class="w-[540px] mt-8">
  <p class="text-3xl opacity-50">Want to get special offers before they ran out? Subscribe to our email to get exclusive discounts and new features</p>
</div>
<!-- input box -->
<div class="w-full flex flex-col  mt-24 gap-8 px-2">
<input
      type="email"
      placeholder="Enter your email"
      class="w-full py-10 px-8  text-4xl  bg-black bg-opacity-10 text-white rounded-full focus:outline-none"
    /> 

    <button
      class=" w-full py-10 bg-white text-4xl     text-[#0080FF] font-medium  rounded-full  transition-all"
    >
      Subscribe
    </button>
   
</div>

<div class="w-full h-full absolute -bottom-1 right-0 overflow-hidden rounded-[3rem]">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/newsletter.png" alt="Travel Animator Newsletter" class="object-fill  h-full rounded-[3rem]">
</div>
</div>
</div>



   

    

     <!-- newsletter lg-->

     <div class="hidden lg:flex flex-col-reverse lg:flex-row lg:items-center  w-full lg:w-11/12  bottom-[70rem]    bg-gradient-to-br from-[#0080FF] to-[#00AEFF]  text-white rounded-[3rem] absolute z-30  gap-8  ">

<!-- image -->
<div class="w-full lg:w-1/2 overflow-hidden rounded-[3rem]">
<img src="<?php echo get_template_directory_uri(); ?>/assets/newsletter-lg.png" alt="Travel Animator Newsletter" class="hidden lg:flex object-fill lg:object-contain">
</div>

<!-- text -->

<div class="h-full flex flex-col  items-start justify-start px-0 py-0 gap-1">
  <h1 class="text-8xl  font-bold lg:hidden">Subscribe to </h1>
  <h1 class="text-5xl  font-bold hidden lg:flex">Subscribe to our </h1>
  <h1 class="text-8xl  font-bold lg:hidden">our newsletter</h1>
  <h1 class="text-5xl  font-bold hidden lg:flex">our newsletter</h1>
  <p class="opacity-50 mt-4 text-xl w-3/4 pr-24  ">
  Want to get special offers before they ran out? Subscribe to our email to get exclusive discounts and new features
  </p>
  
  <div class="flex flex-col lg:flex-row mt-14 w-full  gap-8 lg:gap-2">
    <input
      type="email"
      placeholder="Enter your email"
      class="w-full lg:w-6/12 text-3xl px-4 py-4  lg:text-lg bg-black bg-opacity-10 text-white rounded-full focus:outline-none"
    /> 

    <button
      class=" bg-white text-3xl lg:text-lg px-4 py-4  text-[#0080FF] font-medium  rounded-full hover:bg-gray-200 transition-all"
    >
      Subscribe
    </button>
   
  </div>
</div>
</div>



 <!-- Above Footer -->
 <div class="h-[1318px] w-full bg-[#0B0E1C] relative flex flex-col items-center justify-center pt-64 overflow-hidden lg:-top-16 ">
<!-- blured circle -->
 <div class="h-[665.7px] w-[665.7px] lg:h-[700px] lg:w-full bg-gradient-to-br from-[#00AEFF] to-[#0080FF] rounded-full opacity-30 blur-3xl absolute  ">

 </div>

 <div class="z-20 flex flex-col justify-center items-center h-full w-ful text-white">
<div>
  <h1 class="text-8xl text-center font-black">
    JOIN<br>THE FUN
  </h1>
 </div>

 <div class="mt-8 text-3xl opacity-50">
  Download the app and start creating
 </div>

 <div class="flex flex-col mt-12 w-full gap-8">
  <!-- Google Play Button -->
  <button class="getPlayButton bg-white  text-black w-full py-8 rounded-3xl text-4xl font-medium flex items-center justify-center gap-4 hover:bg-gray-200 z-40">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/playstore.png" alt="Travel Animator Playstore" class="ml-6 w-8 h-10 object-contain">
    Google Play 
  </button>

  <!-- App Store Button -->
  <button class="getAppleButton bg-white  text-black w-full py-8 rounded-3xl text-4xl font-medium flex items-center justify-center gap-4 hover:bg-gray-200 z-40">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/appstore.png" alt="Travel Animator App Store" class="w-10 h-10 object-contain">
    App Store 
  </button>
</div>

<div class="lg:hidden w-full h-full absolute -bottom-22 z-30 flex justify-center overflow-hidden">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/planes.png" alt="Travel Animator " class="object-contain lg:hidden  ">
</div>

<div class="hidden lg:flex w- h- absolute  z-30  justify-center overflow-hidden">
  <img src="<?php echo get_template_directory_uri(); ?>/assets/planes-lg.png" alt="Travel Animator " class="object-contain   ">
</div>

</div>
 
    
  
  </div>




  </div>


    <?php get_footer(); // WordPress footer hook for adding scripts ?>
  </body>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const loadMoreButton = document.getElementById('load-more-reviews');
    const hiddenCards = document.querySelectorAll('.review-card.hidden');

    loadMoreButton.addEventListener('click', function () {
      hiddenCards.forEach(card => {
        card.classList.remove('hidden'); // Show all hidden cards
      });
      loadMoreButton.style.display = 'none'; // Hide the Load More button after all cards are shown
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
document.querySelectorAll(".getPlayButton").forEach(button => {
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
</html>
