<?php
/**
 * Template Name: Rinsr Hero
 * Description: A coming-soon hero template for the homepage.
 *
 * @package RinsrCustomTemplate
 */

get_header();
?>

<!-- Hero / Announcement section -->
<section class="hero-announce" aria-label="Coming soon section">
 
  <div class="hero-inner">
   
     <img class="hero-logo" 
     src="<?php echo esc_url( home_url('/wp-content/uploads/2025/11/rinsr-main-logo.png') ); ?>" 
     alt="<?php echo esc_attr( get_bloginfo('name') ); ?>">
    <h1 class="hero-title">#GetFreshSoon</h1>
    <p class="hero-sub">Something fresh is coming. Stay tuned.</p>
    <a class="hero-cta" href="#waitlist">Join the Waitlist</a>
   
  </div>

<div class="hero-animation city-animation">
    <?php echo do_shortcode('[lottie src="'.home_url().'/wp-content/uploads/2025/11/Hero-Section-Building-Animations-Compressed.json" width="100%" height="400px"]'); ?>
    
</div>

<div class="floating-arrow arrow-top">↓</div>




<div class="hero-animation animation-desktop">
    <?php echo do_shortcode('[lottie src="'.home_url().'/wp-content/uploads/2025/11/Phone-animation-5.json" width="100%" height="700px"]'); ?>
    
</div>
<div class="hero-animation animation-mobile">
    <?php echo do_shortcode('[lottie src="'.home_url().'/wp-content/uploads/2025/11/Phone-animation-Mobile.json" width="100%" height="700px"]'); ?>
    
</div>

<div class="hero-animation animation-desktop">
    <?php echo do_shortcode('[lottie src="'.home_url().'/wp-content/uploads/2025/11/BottomSection.json" width="100%" ]'); ?>
    
</div>
<div class="hero-animation animation-mobile">
    <?php echo do_shortcode('[lottie src="'.home_url().'/wp-content/uploads/2025/11/BottomSectionMobile.json" width="100%" height="700px"]'); ?>
    
</div>
 <a class="hero-cta" href="#waitlist">Join the Waitlist</a>
  
</section>

<?php
get_footer();
