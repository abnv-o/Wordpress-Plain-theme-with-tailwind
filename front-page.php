<?php
/**
 * Template Name: Front Page
 */
?>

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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

  <?php get_header('home'); ?>
  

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
fbq('track', 'homepage');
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

      <div class="h-[80vh]  lg:hidden w-full flex justify-center bg-gradient-to-b from-[#0F4A99] to-[#197CFF] rounded-[3rem] overflow-hidden relative">
        <div class="absolute bottom-0 w-full h-10/12">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/heroelementsm.png" alt="Travel Animator " class="object-fill  w-full rounded-[3rem] ">
        </div>

        <div class="w-full h-full  flex flex-col items-center justify-center z-20 text-8xl font-bold absolute ">
    <h1>Travel</h1>
    <h1 class=" " style="  color: transparent; -webkit-text-stroke: 1px white; text-stroke: 1px white; ">Animate</h1>
    <h1>Inspire!</h1>

  </div>



        <div class="w-full absolute bottom-8 flex justify-center items-center z-30">
          <button class="bg-white getAppButton  text-black text-[55px] font-semibold py-8 rounded-full w-11/12 test-center  ">
            Get the app           
          </button>
        </div>

      </div>

      <div class="flex flex-col items-center px- mt-28">
        <h1 class="text-7xl lg:hidden font-bold text-center">Ready to begin <br>your cinematic Adventure</h1>
        <h1 class="text-7xl hidden lg:flex lg:text-5xl font-bold text-center">Ready to begin your cinematic Adventure</h1>
        <p class="text-4xl lg:text-2xl lg:px-32 text-center mt-14 opacity-60 px-5 ">
          Join the community of travelers who've choosen Travel Animator to immortalise their adventures. Let's turn your travel memmories into cinematic gold
        </p>
      </div>


      <!-- Model Preview -->
      <div class="w-full h-full flex flex-col py-4 px-16 items-center">
        <div class="w-full flex flex-col justify-center items-center text-center mt-24">
          <h1 class="text-7xl font-medium lg:hidden">Top models</h1>
          <h1 class="text-2xl  font-medium  hidden lg:flex opacity-60">40+ models</h1>
          <h1 class="text-5xl font-medium  hidden lg:flex">Preview</h1>
        </div>


        <div class="lg:hidden grid grid-cols-2 gap-4 " id="image-grid">
    <?php
    // Define the images array
    $images = [
        ["src" => "3d/18.png", "alt" => "carsports"],
        ["src" => "3d/5.png", "alt" => "bike"],
        ["src" => "3d/6.png", "alt" => "caravan"],
        ["src" => "3d/35.png", "alt" => "container"],
        ["src" => "3d/34.png", "alt" => "cruisship"],
        ["src" => "3d/26.png", "alt" => "horse"],
        ["src" => "3d/24.png", "alt" => "ksrtc"],
        ["src" => "3d/3.png", "alt" => "metro"],
        ["src" => "3d/9.png", "alt" => "carsports"],
        ["src" => "3d/22.png", "alt" => "bike"],
        ["src" => "3d/17.png", "alt" => "caravan"],
        ["src" => "3d/16.png", "alt" => "container"],
        ["src" => "3d/31.png", "alt" => "cruisship"],
        ["src" => "3d/33.png", "alt" => "horse"],
        ["src" => "3d/25.png", "alt" => "ksrtc"],
        ["src" => "3d/37.png", "alt" => "metro"],
        ["src" => "3d/38.png", "alt" => "carsports"],
        ["src" => "3d/36.png", "alt" => "bike"],
        ["src" => "3d/42.png", "alt" => "caravan"],
        ["src" => "3d/39.png", "alt" => "container"],
        ["src" => "3d/2.png", "alt" => "cruisship"],
        ["src" => "3d/20.png", "alt" => "horse"],
        ["src" => "3d/13.png", "alt" => "ksrtc"],
        ["src" => "3d/11.png", "alt" => "metro"],
        ["src" => "3d/12.png", "alt" => "carsports"],
        ["src" => "3d/10.png", "alt" => "bike"],
        ["src" => "3d/32.png", "alt" => "caravan"],
        ["src" => "3d/8.png", "alt" => "container"],
        ["src" => "3d/30.png", "alt" => "cruisship"],
        ["src" => "3d/28.png", "alt" => "horse"],
        ["src" => "3d/27.png", "alt" => "ksrtc"],
        ["src" => "3d/4.png", "alt" => "metro"],
        ["src" => "3d/41.png", "alt" => "metro"],
        ["src" => "3d/21.png", "alt" => "metro"],
        ["src" => "3d/7.png", "alt" => "metro"],
        ["src" => "3d/15.png", "alt" => "metro"],
    ];

    // Loop through each image and render the HTML
    foreach ($images as $index => $image) {
        $rowIndex = floor($index / 2); // Calculate the row index
        echo '<div class="flex flex-col items-center row-item" data-row="' . $rowIndex . '" style="display: ' . ($rowIndex < 4 ? 'block' : 'none') . ';">
                <img src="' . get_template_directory_uri() . '/assets/' . $image["src"] . '" alt="' . $image["alt"] . '" class="object-cover rounded-[3rem]">
              </div>';
    }
    ?>
</div>

<div class=" lg:hidden flex justify-center mt-8 mb-24">
    <button id="load-more" class=" bg-opacity-30 shadow-lg shadow-white border border-opacity-50 text-[#d9d9d9] text-5xl py-8 px-20 rounded-full">
        View more
    </button>
</div>


        

<div id="controls-carousel" class="relative w-full hidden lg:block  " data-carousel="static">
    <!-- Carousel wrapper -->
    <div class="relative  overflow-hidden rounded-lg h-[700px]  ">
         <!-- Item 1 -->
        <div class="hidden  duration-700 ease-in-out" data-carousel-item="active">
          <div class="grid grid-cols-4">
            <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/18.png" alt="carsports " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/5.png" alt="bike " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/6.png" alt="caravan " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/35.png" alt="Tcontainer " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>
          
          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/34.png" alt="cruisship " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/26.png" alt="horse " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/24.png" alt="ksrtc " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/3.png" alt="Metro " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          </div>

        </div>
        <!-- Item 2 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item="">
        <div class="grid grid-cols-4">
            <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/9.png" alt="pickup " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/22.png" alt="pickup2 " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/17.png" alt="pickupred " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/16.png" alt="plane2 " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>
          
          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/31.png" alt="run " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/33.png" alt="sailboat " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/25.png" alt="sailship " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/37.png" alt="Tship " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          </div>
        </div>
        <!-- Item 3 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item="">
        <div class="grid grid-cols-4">
            <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/38.png" alt="Travel Animator " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/36.png" alt="Travel Animator " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/42.png" alt="Travel Animator " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/39.png" alt="Travel Animator " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>
          
          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/2.png" alt="Travel Animator " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/20.png" alt="Travel Animator " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/13.png" alt="Travel Animator " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/11.png" alt="Travel Animator " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          </div>
        </div>
        <!-- Item 4 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item="">
        <div class="grid grid-cols-4">
            <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/12.png" alt="tanker " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/10.png" alt="train" class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/32.png" alt="truck2 " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/8.png" alt="van " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>
          
          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/30.png" alt="vespa " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/28.png" alt="bike2 " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/29.png" alt="carmini " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          <div class="flex flex-col items-center">
            
          <img src="<?php echo get_template_directory_uri(); ?>/assets/3d/27.png" alt="vanyellow " class="object-cover  rounded-[3rem] 2xl:h-[300px]">
          </div>

          </div>
        </div>
        
    </div>
    <!-- Slider controls -->
    <button type="button" class="hidden lg:flex absolute top-0 start-0 z-30  items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
            <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
            </svg>
            <span class="sr-only">Previous</span>
        </span>
    </button>
    <button type="button" class="hidden lg:flex absolute top-0 end-0 z-30  items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
            <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
            </svg>
            <span class="sr-only">Next</span>
        </span>
    </button>
</div>




        



      </div>


      <div class="hidden w-full lg:flex flex-col items-center gap-12 my-10 px-8 ">

<h1 class="text-4xl font-medium">Travel Animator's Viral Favorites</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 ">
<?php
  $insta_query = new WP_Query(array(
    'post_type' => 'instagram_post',
    'posts_per_page' => 4,
    'order' => 'DESC',
  ));

  if ($insta_query->have_posts()) :
    while ($insta_query->have_posts()) : $insta_query->the_post();
      $profile_picture = get_field('profile_picture'); // ACF field for profile picture
      $name = get_field('name'); // ACF field for name
      $video = get_field('video'); // ACF field for video
      $redirect_link = get_field('redirect_link'); // ACF field for redirect link
      $insta_content = get_field('insta_content'); // ACF field for post content
      
      // Limit the content to 20 words and add "..."
      $limited_content = $insta_content ? wp_trim_words($insta_content, 12, '...') : 'No content available.';
  ?>
      <a href="<?php echo esc_url($redirect_link); ?>" target="_blank" class="block">
        <div class="bg-[#172228] w-full h-[635px] flex flex-col items-center rounded-[32px] shadow-md ">
          <!-- Header -->
          <div class="w-full flex justify-between items-center mb-2 p-2">
            <div class="flex items-center gap-4">
              <?php if ($profile_picture): ?>
                <img src="<?php echo esc_url($profile_picture['url']); ?>" alt="Profile" class="w-12 h-12 rounded-full object-cover">
              <?php else: ?>
                <div class="w-16 h-16 rounded-full bg-gray-200"></div>
              <?php endif; ?>
              <div>
                <h3 class="text-white text-lg font-bold"><?php echo esc_html($name); ?></h3>
                <p class="text-gray-400 text-xl"><?php the_title(); ?></p>
              </div>
            </div>
            <span class="text-white text-xl font-bold">...</span>
          </div>

          <!-- Video -->
          <div class="w-full h-3/4 mb-1">
            <?php if ($video): ?>
              <video class="w-full h-full object-cover " controls>
                <source src="<?php echo esc_url($video['url']); ?>" type="video/mp4" class="object-contain">
                Your browser does not support the video tag.
              </video>
            <?php else: ?>
              <p class="text-white">No video available.</p>
            <?php endif; ?>
          </div>

          <!-- Footer -->
          <div class="w-full flex flex-col items-start px-2 py-4">
            <div class="flex justify-center items-center">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/instaicons.png" alt="Travel Animator QR Code" class="object-contain">
            </div>
            
            <p class="text-white text-sm"><?php echo esc_html($limited_content); ?></p>
          </div>
        </div>
      </a>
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

          <div class="h-[800px] w-[632px]flex flex-col   bg-[#D0A200] rounded-[3rem] relative">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/featurecard3.png" alt="Travel Animator Logo" class="object-contain h-[800px] w-[632px]  rounded-[3rem]">
            <div class="absolute -bottom-28 -right-20 z-10">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/logosticker.svg" alt="Travel Animator Logo" class="object-contain ">
        </div>

          </div>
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
            <img src="<?php echo get_template_directory_uri(); ?>/assets/tile1sm.png" alt="tile blue car" class="object-cover h-[500px] w-[900px] rounded-[3rem] ">
          </div>

          <div class="absolute -top-24 -left-12">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/logosticker.svg" alt="Travel Animator Logo" class="object-contain h-full w-3/4 ">
          </div>
        </div>

        <div class="h-[800px] w-[900px] bg-gradient-to-b from-[#F5A543] to-[#FF8C00] flex flex-col items-center  rounded-[4rem] overflow-hidden relative">
          <div class="w-full h-1/4 text-5xl px-20 py-20 font-semibold z-20 ">
            <h1>
              Indiana Jhones
              inspired <br> map &
              more
            </h1>
          </div>

          <div class="absolute top-0">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/tile2sm.png" alt="Travel Animator Logo" class="object-fill  ">
          </div>

        </div>


        <div class="h-[930px] w-[900px] bg-[#FDCF2F] flex flex-col items-center justify-center  rounded-[3rem]  relative py-4  ">

          <img src="<?php echo get_template_directory_uri(); ?>/assets/tile3sm.png" alt="Travel Animator Logo" class="object-cover h-full w-full  ">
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
            <div class="flex h-1/4 w-full gap-8 items-center px-8 pt-2 ">
              <img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title(); ?>" class="w-28 h-28 rounded-full object-contain">
              <h3 class="text-5xl font-medium text-white"><?php the_title(); ?></h3>
            </div>

            <!-- Content -->
            <div class="w-full  px-8  pt-4 overflow-hidden">
              <p class="text-[#757575] text-[2.6rem] line-clamp-[7]"><?php echo wp_trim_words(get_the_content(), 39, '...'); ?></p>
            </div>
          </div>
        <?php endwhile;
      else : ?>
        <p class="text-center col-span-3 text-white">No reviews available at the moment.</p>
      <?php endif;
      wp_reset_postdata(); ?>
    </div>
    <div class="flex justify-center mb-32 w-full">
      <button id="load-more-reviews" class="flex justify-between items-center gap-8 bg-opacity-30 border border-opacity-50 text-[#d9d9d9] shadow-lg px-20 py-6 rounded-full text-3xl "> View More <img src="<?php echo get_template_directory_uri(); ?>/assets/arrowwhite.png" alt="Travel Animator " class="object-contain  w-8 h-8 rounded-[3rem] ">
      </button>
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

document.addEventListener("DOMContentLoaded", function () {
        const loadMoreButton = document.getElementById("load-more");
        const rows = document.querySelectorAll(".row-item");
        const rowsPerClick = 4; // Number of rows to display on each button click
        let currentRow = 4; // Initial visible rows count

        loadMoreButton.addEventListener("click", function () {
            let rowsDisplayed = 0;

            rows.forEach((row) => {
                const rowIndex = parseInt(row.getAttribute("data-row"));
                if (rowIndex >= currentRow && rowIndex < currentRow + rowsPerClick) {
                    row.style.display = "block";
                    rowsDisplayed++;
                }
            });

            currentRow += rowsPerClick;

            // Hide the button if all rows are displayed
            if (currentRow >= Math.ceil(rows.length / 2)) {
                loadMoreButton.style.display = "none";
            }
        });
    });
</script>

</html>