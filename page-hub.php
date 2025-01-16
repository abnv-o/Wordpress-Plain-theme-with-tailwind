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
  </head>
  <body class="min-h-screen flex flex-col bg-gray-100 overflow-x-hidden ">
    <!-- Header Section -->
    

    <div class="relative flex flex-col items-center ">



    <!-- Main Content -->
    <main id="blog_card" class="  flex flex-col items-center w-full py-10 px-4  mb-[56rem] lg:mb-0 relative z-10 clip-top-div bg-gray-100">
      <div class="mb-8 mt-6 lg:mt-0">
      <h1 class="text-6xl lg:text-4xl font-bold text-center mt-4 ">Latest Blogs</h1>
      </div>
    
      <div class="mb-8 px-52  ">
      <p class="text-black opacity-30 text-center text-3xl lg:text-xl  ">Discover trending topics, app features, and expert insights curated just for you.</p>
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
                            <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title(); ?>" class="h-full w-full object-fill rounded-[3rem]">
                        </a>
                    <?php endif; ?>
                </div>

                <div class="flex flex-col items-center mt-2 pb-4 ">
                  <!-- Post Category and Date -->
                   <div class="flex flex-col  w-full text-3xl lg:text-lg text-center text-gray-400">
                    <p><?php echo get_the_category_list(', '); ?></p>
                    <p><?php echo get_the_date(); ?></p>
                   </div>

                   <!-- title -->
                   <div class="flex  text-5xl lg:text-2xl  mt-4 text-center ">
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
      <section id="reviews" class="hidden lg:flex flex-col container mx-auto py-36 mt-20 mb-[43rem] lg:mb-0 lg:py-12">
  <h2 class="text-6xl lg:text-4xl font-bold text-center mb-16">Real reviews from the road</h2>
  <div class="grid grid-cols-1 justify-items-center lg:grid-cols-4 gap-10 lg:gap-6 mb-64">
    <?php
    $reviews_query = new WP_Query(array('post_type' => 'reviews', 'posts_per_page' => 8));
    if ($reviews_query->have_posts()) :
      while ($reviews_query->have_posts()) : $reviews_query->the_post(); ?>
        <div class=" lg:w-[278px] lg:h-[312px] bg-white shadow-lg rounded-[6rem] lg:rounded-[3rem] flex flex-col ">

        <!-- head -->
         <div class="flex   gap-16 items-center p-3 lg:p-2 ">
             <img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title(); ?>" class="w-16 h-16  rounded-full  object-contain">
             <h3 class="text-5xl lg:text-xl font-medium text-[#0B161C]"><?php the_title(); ?></h3> 
         </div>

         <!-- content -->
          <div class="w-full h-full px-4 py-4 lg:py-2 lg:px-3 lg:rounded-[3rem]">
          <p class="text-[#757575] text-3xl lg:text-sm"><?php echo wp_trim_words(get_the_content(), 50, '...'); ?></p>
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
<section id="reviews" class=" lg:hidden container mx-auto py-36 mt-20 mb-[30rem] lg:mb-0 lg:py-12">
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
          <div class="w-full  px-8  pt-4">
            <p class="text-[#757575] text-3xl"><?php echo wp_trim_words(get_the_content(), 80, '...'); ?></p>
          </div>
        </div>
      <?php endwhile;
    else : ?>
      <p class="text-center col-span-3 text-gray-500">No reviews available at the moment.</p>
    <?php endif;
    wp_reset_postdata(); ?>
  </div>
  <div class="flex justify-center">
    <button id="load-more-reviews" class="bg-white text-black shadow-lg px-20 py-6 rounded-full text-3xl ">Load More</button>
  </div>
</section>



    </main>




    <!-- newsletter -->

    <div class="lg:hidden flex flex-col-reverse lg:flex-row lg:items-center  h-[70vh] w-full lg:w-3/4  bottom-[60rem]    bg-gradient-to-br from-[#0080FF] to-[#00AEFF]  text-white rounded-[3rem] absolute z-30   ">

    <!-- image -->
    <div class="w-full lg:w-1/2 overflow-hidden rounded-[3rem] absolute z-20">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/newsletter.png" alt="Travel Animator Newsletter" class="lg:hidden object-fill lg:object-contain">
    </div>

    <!-- text -->
    
    <div class="h-full flex flex-col  items-start justify-start  px-20 py-32">
      <h1 class="text-8xl  font-bold lg:hidden">Subscribe to </h1>
      <h1 class="text-5xl  font-bold hidden lg:flex">Subscribe to our </h1>
      <h1 class="text-8xl  font-bold lg:hidden">our newsletter</h1>
      <h1 class="text-5xl  font-bold hidden lg:flex">our newsletter</h1>
      <p class="opacity-50 my-4 w-full text-3xl lg:text-xl lg:w-3/4">
      Want to get special offers before they ran out? Subscribe to our email to get exclusive discounts and new features
      </p>
      
      <div class="flex flex-col lg:flex-row mt-6 w-full  gap-8 lg:gap-2 z-30">
        <input
          type="email"
          placeholder="Enter your email"
          class="w-full lg:w-6/12 text-3xl px-8 py-10 lg:px-4 lg:py-2  lg:text-xl bg-black bg-opacity-10 text-white rounded-full focus:outline-none"
        /> 

        <button
          class=" bg-white text-3xl lg:text-xl py-10 px-8 lg:px-4 lg:py-2  text-[#0080FF] font-bold   rounded-full hover:bg-gray-200 transition-all"
        >
          Subscribe
        </button>
       
      </div>
    </div>
    </div>

    

     <!-- newsletter lg-->

     <div class="hidden lg:flex flex-col-reverse lg:flex-row lg:items-center  w-full lg:w-3/4  bottom-[55rem]    bg-gradient-to-br from-[#0080FF] to-[#00AEFF]  text-white rounded-[3rem] absolute z-30   ">

<!-- image -->
<div class="w-full lg:w-1/2 overflow-hidden rounded-[3rem]">
<img src="<?php echo get_template_directory_uri(); ?>/assets/newsletter-lg.png" alt="Travel Animator Newsletter" class="hidden lg:flex object-fill lg:object-contain">
</div>

<!-- text -->

<div class="h-full flex flex-col  items-start justify-center lg:justify-start   px-20 py-10 lg:px-0 lg:py-0">
  <h1 class="text-8xl  font-bold lg:hidden">Subscribe to </h1>
  <h1 class="text-5xl  font-bold hidden lg:flex">Subscribe to our </h1>
  <h1 class="text-8xl  font-bold lg:hidden">our newsletter</h1>
  <h1 class="text-5xl  font-bold hidden lg:flex">our newsletter</h1>
  <p class="opacity-50 my-4 w-full text-3xl lg:text-xl lg:w-3/4">
  Want to get special offers before they ran out? Subscribe to our email to get exclusive discounts and new features
  </p>
  
  <div class="flex flex-col lg:flex-row mt-6 w-full  gap-8 lg:gap-2">
    <input
      type="email"
      placeholder="Enter your email"
      class="w-full lg:w-6/12 text-3xl px-8 py-10 lg:px-4 lg:py-2  lg:text-xl bg-black bg-opacity-10 text-white rounded-full focus:outline-none"
    /> 

    <button
      class=" bg-white text-3xl lg:text-xl py-10 px-8 lg:px-4 lg:py-2  text-[#0080FF] font-bold   rounded-full hover:bg-gray-200 transition-all"
    >
      Subscribe
    </button>
   
  </div>
</div>
</div>



 <!-- Above Footer -->
 <div class="relative w-full flex bg-[#0B0E1C] justify-center items-center m-0 overflow-hidden  pt-[10rem] pb-[20rem] z-0 lg:-top-14">
    <!-- Blurred Circle -->
    <div class="absolute w-[40vh] h-[45vh] bg-gradient-to-br from-[#0080FF] to-[#00AEFF] opacity-20 rounded-full blur-3xl"></div>

    <!-- Main Content -->
    <div class="z-10 flex flex-col justify-center items-center w-full h-full text-7xl text-white font-black gap-4 py-24">
      <h1>JOIN</h1>
      <h1>THE FUN</h1>

      <!-- QR Code and Text -->
      <div class="flex justify-start items-center bg-white rounded-3xl bg-opacity-5  border-2 border-gray-600  gap-4 lg:pt-22">
        <!-- QR Code -->
        <div class="hidden lg:flex w-1/2  items-center justify-center h-full">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/qrcode.png" alt="Travel Animator QR Code" class="object-contain">
        </div>

        <!-- Text -->
        <div class="hidden lg:flex  w-1/2  justify-start items-center text-lg font-normal h-full opacity-50">
          <p>
            Download <br> the app now
          </p>
        </div>

        
      </div>

  

      <!-- playstore -->

      <div class="flex flex-col items-center justify-center gap-4">
        
      <button
          class="lg:hidden flex gap-4 justify-center items-center bg-white text-3xl lg:text-xl py-10 px-16    text-black font-bold   rounded-3xl hover:bg-gray-200 transition-all"
        >
        <img src="<?php echo get_template_directory_uri(); ?>/assets/playstore.png" alt="Travel Animator QR Code" class="object-contain w-10 h-10">
        Get The App
        </button>
       


        <!-- app store -->
     
        <button
          class="lg:hidden flex justify-center items-center gap-4 bg-white text-3xl lg:text-xl py-10 px-16   text-black font-bold   rounded-3xl hover:bg-gray-200 transition-all"
        >
        <img src="<?php echo get_template_directory_uri(); ?>/assets/appstore.png" alt="Travel Animator QR Code" class="object-contain w-10 h-10">
        Get The App
    </button>
      </div>

    </div>

    <!-- Plane Images -->
     <div class="absolute -bottom-28  h-full w-full  lg:-bottom-5 z-30">
     <img src="<?php echo get_template_directory_uri(); ?>/assets/planes.png" alt="Plane 1"
     class="w-full h-wull object-contain" />
     </div>
    
  
  </div>




  </div>


    <?php get_footer(); // WordPress footer hook for adding scripts ?>
  </body>
</html>
