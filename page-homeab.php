<!doctype html>
<html lang="en">

<head>
  <?php wp_head(); // WordPress hook for adding scripts, styles, and metadata 
  ?>
  <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>" type="text/css" media="all" />
  <style>
    /* Styling for the semi-circular bottom curve */
    .clip-top-div {
      clip-path: ellipse(250% 100% at 50% 0%);
    }
  </style>
  <?php get_header('home'); ?><!-- Meta Pixel Code -->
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
fbq('track', 'homepageab);
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=339960005585947&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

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
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=339960005585947&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

</head>

<body class="min-h-screen flex flex-col bg-[#0B161C] overflow-x-hidden text-[#FDFDFD] ">

  <!-- Header Section -->
  <div class="relative flex flex-col items-center ">
    <!-- Main Content -->
    <main id="blog_card" class=" flex flex-col items-center w-full pt-10 px-4   lg:mb-0 relative z-10  bg-[#0B161C]">

      <div class="h-[90vh]  lg:hidden w-full flex justify-center bg-gradient-to-b from-[#0F4A99] to-[#197CFF] rounded-[3rem] overflow-hidden relative">
        <div class="absolute bottom-0 w-full h-10/12">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/hub3.png" alt="Travel Animator " class="object-fill h-10/12 w-full rounded-[3rem] ">
        </div>

        <div class="w-full absolute bottom-8 flex justify-center items-center">
          <button class="bg-white getAppButton  text-black text-7xl font-medium py-8 rounded-full w-11/12 test-center  ">
            Get the app
          </button>
        </div>

      </div>

      <div class="flex flex-col items-center px- mt-16">
        <h1 class="text-7xl lg:hidden font-bold text-center">Ready to begin <br>your cinematic Adventure</h1>
        <h1 class="text-7xl hidden lg:flex lg:text-5xl font-bold text-center">Ready to begin your cinematic Adventure</h1>
        <p class="text-4xl lg:text-2xl lg:px-32 text-center mt-14 opacity-60 ">
          Join the community of travelers who've choosen Travel Animator to immortalise their adventures. Let's turn your travel memmories into cinematic gold
        </p>
      </div>


      <!-- Model Preview -->
      <div class="w-full h-full flex flex-col py-4 px-16 items-center">
        <div class="w-full flex flex-col justify-center items-center text-center mt-24">
          <h1 class="text-7xl font-medium lg:hidden">Top models</h1>
          <h1 class="text-2xl  font-medium  hidden lg:flex opacity-60">56 models</h1>
          <h1 class="text-5xl font-medium  hidden lg:flex">Preview</h1>
        </div>


        <div class="grid grid-cols-2 lg:grid-cols-4 gap-0 px-4 py-16 h-full">
          <!-- Image Set 1 -->
          <div class="w-full h-full lg:h-[285px] lg:w-[255px]">
            <h1 class="text-[##D9D9D9C2] opacity-35 text-center text-2xl">Vintage Taxi</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/taxi.png" alt="Taxi Model" class="object-contain w-full h-full ">
          </div>
          <div class="w-full h-full lg:h-[285px] lg:w-[255px]">
            <h1 class="text-[##D9D9D9C2] opacity-35 text-center text-2xl">Classic Chevrolet</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/taxigrn.png" alt="Green Taxi Model" class="object-contain w-full h-full ">
          </div>
          <div class="w-full h-full lg:h-[285px] lg:w-[255px]">
            <h1 class="text-[##D9D9D9C2] opacity-35 text-center text-2xl">Truck</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/truck.png" alt="Truck Model" class="object-contain w-full h-full ">
          </div>
          <div class="w-full h-full lg:h-[285px] lg:w-[255px]">

            <h1 class="text-[##D9D9D9C2] opacity-35 text-center text-2xl">Motorhome</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/motoroad.png" alt="Moto Road Model" class="object-contain w-full h-full ">
          </div>

          <!-- Image Set 2 -->
          <!-- <div class="w-full h-full lg:h-[285px] lg:w-[255px]">
            <h1 class="text-[##D9D9D9C2] opacity-35 text-center text-2xl">Motorhome</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/motoroad.png" alt="Moto Road Model" class="object-contain w-full h-full ">
          </div>
          <div class="w-full h-full lg:h-[285px] lg:w-[255px]">
            <h1 class="text-[##D9D9D9C2] opacity-35 text-center text-2xl">Pickup</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pickup.png" alt="Pickup Model" class="object-contain w-full h-full ">
          </div>
          <div class="w-full h-full lg:h-[285px] lg:w-[255px]">
            <h1 class="text-[##D9D9D9C2] opacity-35 text-center text-2xl">Vintage Taxi</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/taxi.png" alt="Taxi Model" class="object-contain w-full h-full ">
          </div>
          <div class="w-full h-full lg:h-[285px] lg:w-[255px]">
            <h1 class="text-[##D9D9D9C2] opacity-35 text-center text-2xl">Classic Chevrolet</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/taxigrn.png" alt="Green Taxi Model" class="object-contain w-full h-full ">
          </div> -->
        </div>
      </div>


      <!-- insta posts -->
      <div class="hidden w-full lg:flex flex-col items-center gap-12 my-10 px-8 ">

        <h1 class="text-4xl font-medium">Travel Animator's Viral Favorites</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 ">
          <?php
          $insta_query = new WP_Query(array(
            'post_type' => 'instagram_post',
            'posts_per_page' => 4, // Show all posts
            'order' => 'DESC', // Show latest posts first
          ));

          if ($insta_query->have_posts()) :
            while ($insta_query->have_posts()) : $insta_query->the_post();
              // Fetch custom field for profile picture
              $profile_picture = get_field('profile_picture'); // ACF field for profile picture
              $name = get_field('name'); // ACF field for name
          ?>
              <div class="bg-[#172228] w-full h-[635px]  flex flex-col items-center rounded-[32px] shadow-md ">
                <!-- Header -->
                <div class="w-full flex justify-between items-center mb-4 p-2">
                  <div class="flex items-center gap-4">
                    <!-- Profile Picture -->
                    <?php if ($profile_picture): ?>
                      <img src="<?php echo esc_url($profile_picture['url']); ?>" alt="Profile" class="w-12 h-12 rounded-full object-cover">
                    <?php else: ?>
                      <div class="w-16 h-16 rounded-full bg-gray-200"></div> <!-- Placeholder if no image -->
                    <?php endif; ?>

                    <!-- Profile Name and Post Title -->
                    <div>
                      <h3 class="text-white text-lg font-bold"><?php echo esc_html($name); ?></h3>
                      <p class="text-gray-400 text-xl"><?php the_title(); ?></p>
                    </div>
                  </div>
                  <span class="text-white text-xl font-bold">...</span>
                </div>

                <!-- Content Image -->
                <div class="w-full h-3/4 mb-4">
                  <?php if (has_post_thumbnail()) : ?>
                    <img src="<?php the_post_thumbnail_url('large'); ?>" alt="<?php the_title(); ?>" class="w-full h-full object-cover">
                  <?php endif; ?>
                </div>

                <!-- Footer -->
                <div class="w-full flex flex-col items-start px-2 py-4">
                  <div class="flex justify-center items-center">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/instaicons.png" alt="Travel Animator QR Code" class="object-contain">
                  </div>
                  <p class="text-white text-sm">Liked by travel animator and others</p>
                  <p class="text-white text-sm">Travel animator is awesome <span class="text-[#197BFF]">#travelanimator</span></p>
                </div>
              </div>
            <?php endwhile;
          else : ?>
            <p class="text-white">No posts available.</p>
          <?php endif;
          wp_reset_postdata();
          ?>
        </div>

      </div>


      <!-- lg collage -->
      <div class=" hidden lg:flex flex-col justify-center items-center w-full  gap-4 relative mt-24">

        <div class="w-[1180px] h-[320px] flex bg-gradient-to-b from-[#4776B4] to-[#003478] rounded-[3rem] relative">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/featurecard1.png" alt="feature card 1" class="object-cover rounded-[3rem]">
          <div class="w-1/2 h-full flex flex-col items-start justify-center text-5xl ml-10 font-medium absolute">
            <h1>High quality</h1>
            <h1>video exports</h1>
          </div>

          <div class="absolute -top-14 -left-10 z-10">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/earthsticker.svg" alt="Earth Sticker" class="object-cover ">
          </div>


        </div>

        <div class="w-full h- flex justify-center gap-4 ">
 
          <div class="w-[524px] h-[800px] flex flex-col  bg-gradient-to-b from-[#D4811A] to-[#E87F00] rounded-[3rem] relative">
          <div class="text-6xl p-8 font-medium absolute top-0">
              <h1>Indiana Jhones </h1>
              <h1>inspired map & </h1>
              <h1>more</h1>
            </div> 
            <img src="<?php echo get_template_directory_uri(); ?>/assets/featurecard2.png" alt="featurecard2" class="object-cover rounded-[3rem]">
          </div>

          <div class="h-[800px] w-[632px]flex flex-col   bg-[#D0A200] rounded-[3rem]">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/featurecard3.png" alt="Travel Animator Logo" class="object-contain h-[800px] w-[632px]  rounded-[3rem]">

          </div>
        </div>




        <div class="absolute -bottom-28 right-0 z-10">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/logosticker.svg" alt="Travel Animator Logo" class="object-contain ">
        </div>

      </div>



      <!--sm collage  -->

      <div class="lg:hidden flex flex-col w-full h-full items-center justify-center mb-[200px] gap-8">
        <div class="h-[500px] w-[900px] bg-gradient-to-b from-[#0F4A99] to-[#197CFF] flex justify-end rounded-[3rem]  relative">
          <div class="w-full h-full justify-start py-20 px-12 text-6xl items-center font-semibold ">
            <h1>
              High quality<br>
              video exports
            </h1>

          </div>
          <div class="w-full h-full absolute bottom-0 right-0 overflow-hidden rounded-[3rem]">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/tile1.png" alt="tile blue car" class="object-fill h-[500px] w-[900px] rounded-[3rem] ">
          </div>

          <div class="absolute -top-24 -left-12">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/logosticker.svg" alt="Travel Animator Logo" class="object-contain h-full w-3/4 ">
          </div>
        </div>

        <div class="h-[800px] w-[900px] bg-gradient-to-b from-[#F5A543] to-[#FF8C00] flex flex-col items-center  rounded-[3rem] overflow-hidden relative">
          <div class="w-full h-1/4 text-5xl px-20 py-20 font-semibold  ">
            <h1>
              Indiana Jhones
              inspired <br> map &
              more
            </h1>
          </div>


          <img src="<?php echo get_template_directory_uri(); ?>/assets/tile2.png" alt="Travel Animator Logo" class="object-fill h-[800px] w-[900px] rounded-[3rem]">

        </div>


        <div class="h-[930px] w-[900px] bg-[#FDCF2F] flex flex-col items-center justify-center  rounded-[3rem]  relative py-4  ">

          <img src="<?php echo get_template_directory_uri(); ?>/assets/tile3.png" alt="Travel Animator Logo" class="object-cover h-full w-full  ">
          <div class="w-full h-[1/4] text-5xl px-20  font-semibold flex justify-center ">
            <h1>
              Share and Inspire !
            </h1>
          </div>

          <div class="absolute -bottom-20 right-0">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/vector57.png" alt="Travel Animator Logo" class="object-contain h-[180px] w-[140px] ">

          </div>
        </div>

      </div>








  </div>






  <!-- Reviews Section lg -->
  <section id="reviews" class="hidden lg:flex flex-col container mx-auto py-36 mt-20  lg:mb-0 ">
    <h2 class="text-6xl lg:text-4xl font-bold text-center mb-16">Real reviews from the road</h2>
    <div class="grid grid-cols-1 justify-items-center lg:grid-cols-4 gap-6  mb-24">
      <?php
      $reviews_query = new WP_Query(array('post_type' => 'reviews', 'posts_per_page' => 8));
      if ($reviews_query->have_posts()) :
        while ($reviews_query->have_posts()) : $reviews_query->the_post(); ?>
          <div class="bg-white bg-opacity-5 shadow-lg rounded-[6rem] lg:rounded-[3rem]  p-6 text-center flex flex-col items-center w-full min-h-[30vh] max-h-[30vh] lg:min-h-[50vh] lg:max-h-[50vh] overflow-hidden">
            <div class="flex justify-start items-center h-1/4  gap-12 lg:gap-6 w-full">
              <?php if (has_post_thumbnail()) : ?>
                <img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title(); ?>" class="w-28 h-28 lg:w-20 lg:h-20  rounded-full lg:rounded-full object-contain">
              <?php else : ?>
                <div class="w-24 h-24 rounded-full bg-gray-200 mb-4"></div>
              <?php endif; ?>
              <h3 class="text-5xl lg:text-xl font-medium text-white"><?php the_title(); ?></h3>
            </div>
            <div class="flex flex-wrap justify-center items-start h-3/4 overflow-hidden mt-6 p-8 lg:p-0">
              <p class="text-[#757575]  text-3xl lg:text-lg  text-start"><?php echo wp_trim_words(get_the_content(), 100, '...'); ?></p>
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
  <section id="reviews" class=" lg:hidden container mx-auto  mb-24 lg:mb-0 lg:py-12">
    <h2 class="text-6xl lg:text-4xl font-bold text-center mb-24">Real reviews from the road</h2>
    <div id="reviews-container" class="grid grid-cols-1 justify-items-center lg:grid-cols-4 gap-10 lg:gap-6 mb-24">
      <?php
      $reviews_query = new WP_Query(array('post_type' => 'reviews', 'posts_per_page' => -1)); // Get all reviews
      if ($reviews_query->have_posts()) :
        $count = 0;
        while ($reviews_query->have_posts()) : $reviews_query->the_post();
          $count++;
      ?>
          <div class="review-card min-h-[30vh] max-h-[30vh] bg-white bg-opacity-5 shadow-lg rounded-[4rem] flex flex-col w-full   <?php echo ($count > 3) ? 'hidden' : ''; ?>">
            <!-- Head -->
            <div class="flex h-1/4 w-full gap-8 items-center px-8 ">
              <img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title(); ?>" class="w-28 h-28 rounded-full object-contain">
              <h3 class="text-5xl font-medium text-white"><?php the_title(); ?></h3>
            </div>

            <!-- Content -->
            <div class="w-full  px-8  pt-4">
              <p class="text-[#757575] text-3xl line-clamp-[10]"><?php echo wp_trim_words(get_the_content(), 80, '...'); ?></p>
            </div>
          </div>
        <?php endwhile;
      else : ?>
        <p class="text-center col-span-3 text-white">No reviews available at the moment.</p>
      <?php endif;
      wp_reset_postdata(); ?>
    </div>
    <div class="flex justify-center mb-32">
      <button id="load-more-reviews" class="bg-white text-black shadow-lg px-20 py-6 rounded-full text-3xl ">View More</button>
    </div>
  </section>




  </main>











  </div>


  <?php get_footer('black'); // WordPress footer hook for adding scripts 
  ?>
</body>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const loadMoreButton = document.getElementById('load-more-reviews');
    const hiddenCards = document.querySelectorAll('.review-card.hidden');

    loadMoreButton.addEventListener('click', function() {
      hiddenCards.forEach(card => {
        card.classList.remove('hidden'); // Show all hidden cards
      });
      loadMoreButton.style.display = 'none'; // Hide the Load More button after all cards are shown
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

</html>