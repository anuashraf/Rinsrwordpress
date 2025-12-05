<?php
/**
 * Footer template.
 *
 * @package RinsrCustomTemplate
 */
?>

<!-- <footer style="border-top: 1px solid #e5e5e5; margin-top: 3rem; padding: 1.5rem 1rem;">
	<div style="max-width: 960px; margin: 0 auto; font-size: 0.875rem; color: #666; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
		<div>
			&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
		</div>
		<div>
			<?php
			/* Translators: %s is WordPress. */
			// printf( esc_html__( 'Powered by %s', 'rinsr-custom-template' ), 'WordPress' );
			// ?>
		</div>
	</div>
</footer> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/css/intlTelInput.min.css">
<svg xmlns="http://www.w3.org/2000/svg" class="goo" style="position:absolute; width:1px; height:1px; visibility:hidden;">
  <defs>
    <filter id="goo">
      <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur" />
      <feColorMatrix in="blur" mode="matrix"
        values="1 0 0 0 0  
                0 1 0 0 0  
                0 0 1 0 0  
                0 0 0 19 -9"
        result="goo" />
      <feComposite in="SourceGraphic" in2="goo" />
    </filter>
  </defs>
</svg>


<!-- RINSR WAITLIST MODAL -->
<div id="rinsr-waitlist-modal" style="display:none;" aria-hidden="true">
  <div class="rinsr-modal-backdrop"></div>
  <div class="rinsr-modal-dialog" role="dialog" aria-modal="true">
    <button class="rinsr-modal-close" aria-label="Close">&times;</button>
    <div class="rinsr-modal-grid">
      <div class="rinsr-modal-left">
        <img src="<?php echo esc_url( home_url('/wp-content/uploads/2025/11/rinsr-main-logo.png') ); ?>" alt="Rinsr" class="rinsr-logo" />
        <h1>Get Ready For A Fresh Start!</h1>
        <p>Be first in line when something fresh drops. Join now, lock your spot, and we'll keep you in the loop—only when it matters.</p>
<div class="hero-animation modal-card-animation">
    <?php echo do_shortcode('[lottie src="'.home_url().'/wp-content/uploads/2025/11/Animation-Fill-Form-1.json" width="100%" height="400px"]'); ?>
    
</div>
      </div>

      <div class="rinsr-modal-right">
        <h2>Save your spot</h2>
        <form id="rinsr-waitlist-form" novalidate>
          <div class="rinsr-field">
            <label>Full name</label>
            <input type="text" id="rinsr-name" name="name" placeholder="Enter your name" required />
            <div class="rinsr-error" data-for="name"></div>
          </div>

          <div class="rinsr-field">
            <label>Email</label>
            <input type="email" id="rinsr-email" name="email" placeholder="Enter Email" required />
            <div class="rinsr-error" data-for="email"></div>
          </div>

          <!-- <div class="rinsr-field">
            <label>Phone</label>
            <div style="display:flex;gap:8px;">
              <select id="rinsr-country" name="country"><option value="+91">+91</option></select>
              <input type="text" id="rinsr-phone" name="phone" maxlength="10" placeholder="Enter Phone Number" required />
            </div>
            <div class="rinsr-error" data-for="phone"></div>
          </div> -->

<div class="rinsr-field">
  <label>Phone</label>
          <div class="input-group input-group-sm">
           <input type="tel"  class="phoneInput" id="rinsr-phone" name="phone" maxlength="10" placeholder="Enter phone number" required>
           <div class="rinsr-error" data-for="phone"></div>
      </div>
      </div>

          <div style="margin-top:14px;">
            <button id="rinsr-submit" type="submit" class="rinsr-btn">Join the waitlist</button>
          </div>

          <div id="rinsr-success" style="display:none;margin-top:16px;">
            <p>Thanks! You're on the waitlist — we'll be in touch soon.</p>
            <button id="rinsr-success-close" class="rinsr-btn">Close</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>





<!-- BUBBLES: place this where you want the visual (HTML widget / page) -->
 <div class="bubble-wrap" aria-hidden="true">
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
     <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
  </div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/js/intlTelInput.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/js/utils.min.js"></script>

<?php wp_footer(); ?>
</body>
</html>


