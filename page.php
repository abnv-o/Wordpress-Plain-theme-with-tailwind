<?php
/**
 * Template for Pages
 */
?>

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
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=339960005585947&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->


</head>

<main class="container mx-auto py-8 px-4 mt-4">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <div class="flex flex-col items-center lg:px-24 lg:py-20">
                <!-- Page Title -->
                <div class="lg:w-4/6 flex justify-center items-center flex-wrap">
                    <h1 class="text-5xl font-semibold mb-4 text-center"><?php the_title(); ?></h1>
                </div>

                <!-- Page Content -->
                <div class="prose lg:w-5/6">
                    <?php the_content(); ?>
                </div>

                <!-- Last Modified Date -->
                <div class="my-3 py-2">
                    <p class="font-medium">Last Updated On: <?php the_modified_date(); ?></p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <p class="text-center text-gray-600 max-w-none">No content found.</p>
    <?php endif; ?>
</main>

<?php get_footer('single'); // Load the footer ?>
