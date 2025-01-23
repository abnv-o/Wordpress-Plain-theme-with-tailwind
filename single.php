<head>
    <?php wp_head(); // WordPress hook for adding scripts, styles, and metadata ?>
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>" type="text/css" media="all" />
    <?php get_header('white'); ?>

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
fbq('track', 'blogpost');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=339960005585947&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->


</head>

<main class=" mx-auto py-8 px-4 mt-4">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <div class="flex flex-col  items-center lg:px-0 lg:py-20">
                <!-- Post Title -->
                <div class="lg:w-4/6 flex justify-center items-center flex-wrap ">
                    <h1 class="text-[65px] font-bold mb-4 text-center"><?php the_title(); ?></h1>
                    <p class="text-black text-center opacity-60 mb-8 text-2xl">
                        <?php echo get_the_date(); ?> by <?php the_author(); ?>
                    </p>
                </div>

                <!-- Featured Image -->
                <div class="lg:w-[856px] lg:h-[600px] w-[900px] h-[600px] rounded-[3rem] overflow-hidden object-contain mb-10">
                    <?php the_post_thumbnail('large', ['class' => 'lg:w-[856px] lg:h-[600px] w-[900px] h-[600px] rounded-[3rem] object-fill']); ?> 
                </div>

                <!-- Post Content -->
                <div class="prose lg:text-lg text-[49px] leading-relaxed text-left px-10  ">
                    <?php the_content(); ?>

                    <div class="my-3 py-2">
                     <p class="font-medium">Last Updated On:   <?php the_modified_date(); ?></p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <p class="text-center text-gray-600 max-w-none">No posts found.</p>
    <?php endif; ?>
</main>

<?php get_footer('single'); // Load the footer ?>
