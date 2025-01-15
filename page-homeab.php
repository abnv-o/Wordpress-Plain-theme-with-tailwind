<?php
/**
 * Template Name: home page abnv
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
    <?php get_header('home');?>
  </head>
  <body class="min-h-screen flex flex-col bg-[#0B161C] overflow-x-hidden text-[#FDFDFD] ">
    <!-- Header Section -->
    

    <div class="relative flex flex-col items-center ">



    <!-- Main Content -->
    <main id="blog_card" class=" flex flex-col items-center w-full pt-10 px-4   lg:mb-0 relative z-10  bg-[#0B161C]">


    <div class="flex flex-col items-center px-64 mt-16">
        <h1 class="text-4xl font-bold">Ready to begin your cinematic Adventure</h1>
        <p class="text-lg text-center mt-6 ">
            Join the community of travelers who've choosen Travel Animator to immortalise their adventures. Let's turn your travel memmories into cinematic gold
        </p>
    </div>


    <!-- model preview -->

    <div class="w-full flex flex-col items-center gap-4 mt-32 px-20">
        <p>56 models</p>
        <h1 class="text-4xl font-medium">Preview</h1>


        <div class="px-16 py-16">
<!-- image set 1 -->

<div class="w-full flex justify-start items-center p-4">
            <div class="w-1/4 px-6 h-3/4">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/taxi.png" alt="Travel Animator QR Code" class="object-contain ">

            </div>

            <div class="w-1/4 px-6 h-3/4">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/taxigrn.png" alt="Travel Animator QR Code" class="object-contain ">

            </div>

            <div class="w-1/4 px-6 h-3/4">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/truck.png" alt="Travel Animator QR Code" class="object-contain ">

            </div>

            <div class="w-1/4 px-6 h-3/4">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/motoroad.png" alt="Travel Animator QR Code" class="object-contain ">

            </div>
        </div>



         <!-- image set 2 -->

         <div class="w-full flex justify-start items-center p-4">
            <div class="w-1/4 px-6 h-3/4">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/motoroad.png" alt="Travel Animator QR Code" class="object-contain ">
                
            </div>
            
            <div class="w-1/4 px-6 h-3/4">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/pickup.png" alt="Travel Animator QR Code" class="object-contain ">
                
                </div>
                
                <div class="w-1/4 px-6 h-3/4">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/taxi.png" alt="Travel Animator QR Code" class="object-contain ">
                    
                </div>
                
                <div class="w-1/4 px-6 h-3/4">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/taxigrn.png" alt="Travel Animator QR Code" class="object-contain ">

            </div>
        </div>
</div>

<div class="w-full flex flex-col items-center gap-12 my-10 ">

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


<div class="flex flex-col justify-center items-center w-10/12  gap-6 relative mt-24">

<div class="w-full h- flex bg-gradient-to-b from-[#4776B4] to-[#003478] rounded-[3rem]">
    <div class="w-1/2 flex flex-col items-start justify-center text-5xl ml-6">
    <h1>High quality</h1>
    <h1>video exports</h1>
    </div>

    <div class="w-1/2 flex justify-center items-center">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/hubtaxi.png" alt="Travel Animator Logo" class="object-cover rounded-[3rem]">
    </div>

</div>

<div class="w-full h- flex items-center justify-center gap-8">

<div class="w- flex flex-col h-full bg-gradient-to-b from-[#D4811A] to-[#E87F00] rounded-[3rem]">
    <div class="text-6xl p-8">
        <h1>Indiana Jhones </h1>
    <h1>inspired map & </h1>
    <h1>more</h1>
</div>
    
<img src="<?php echo get_template_directory_uri(); ?>/assets/indiana.png" alt="Travel Animator Logo" class="object-cover rounded-[3rem]">

</div>

<div class="flex flex-col  h-full bg-[#D0A200] rounded-[3rem]">
<img src="<?php echo get_template_directory_uri(); ?>/assets/postcollage.png" alt="Travel Animator Logo" class="object-fill rounded-[3rem]">

</div>
</div>


<div class="absolute -top-12 -left-10 z-10">
<img src="<?php echo get_template_directory_uri(); ?>/assets/earth_sticker.png" alt="Travel Animator Logo" class="object-cover ">
</div>

<div class="absolute -bottom-28 right-0 z-10">
<img src="<?php echo get_template_directory_uri(); ?>/assets/logo_sticker.svg" alt="Travel Animator Logo" class="object-contain ">
</div>
  
</div>





            


    </div>
      
      




      <!-- Reviews Section -->
      <section id="reviews" class="container mx-auto py-36 mt-20 mb-[43rem] lg:mb-0 ">
  <h2 class="text-6xl lg:text-4xl font-bold text-center mb-16">Real reviews from the road</h2>
  <div class="grid grid-cols-1 justify-items-center lg:grid-cols-4 gap-10 lg:gap-6 mb-64">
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
            <p class="text-[#757575] mt-2 text-3xl lg:text-lg line-clamp-5 text-start"><?php echo wp_trim_words(get_the_content(), 100, '...'); ?></p>
          </div>
        </div>
      <?php endwhile;
    else : ?>
      <p class="text-center col-span-3 text-gray-500">No reviews available at the moment.</p>
    <?php endif;
    wp_reset_postdata(); ?>
  </div>
</section>


    </main>




   


 



  </div>


    <?php get_footer('black'); // WordPress footer hook for adding scripts ?>
  </body>
</html>
