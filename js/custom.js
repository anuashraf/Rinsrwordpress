(function($){
  $(function(){

    console.log('[bubble] init');

    // Basic checks
    if (typeof $ === 'undefined') {
      console.error('[bubble] jQuery not found!');
      return;
    }
    if (typeof TimelineLite === 'undefined' || typeof TweenMax === 'undefined') {
      console.error('[bubble] GSAP (TimelineLite/TweenMax) not found! Make sure TweenMax is enqueued BEFORE custom.js');
      return;
    }

    // Helper to build effect DOM
    function buildEffectContainer() {
      var $c = $('<span class="button--bubble__effect-container" aria-hidden="true"></span>');
      $c.append('<span class="circle top-left"></span>');
      $c.append('<span class="circle top-left"></span>');
      $c.append('<span class="circle top-left"></span>');
      $c.append('<span class="button effect-button"></span>');
      $c.append('<span class="circle bottom-right"></span>');
      $c.append('<span class="circle bottom-right"></span>');
      $c.append('<span class="circle bottom-right"></span>');
      return $c;
    }

    var $buttons = $('.hero-cta');
    console.log('[bubble] found hero-cta count:', $buttons.length);

    if ($buttons.length === 0) {
      console.warn('[bubble] No .hero-cta elements found on page. Check selector or ensure HTML is present.');
      // still continue so if elements appear later you can call initBubble() manually
    }

    // Enhance any .hero-cta present now
    $buttons.each(function(){
      var $a = $(this);
      if ($a.parent().hasClass('button--bubble__container')) {
        console.log('[bubble] already enhanced:', $a.text().trim());
        return;
      }
      $a.addClass('button button--bubble');
      $a.wrap('<span class="button--bubble__container"></span>');
      $a.after(buildEffectContainer());
      console.log('[bubble] enhanced:', $a.text().trim());
    });

    // Animation setup (GSAP v2)
    function attachAnimations() {
      $('.button--bubble').each(function(index) {
        var $this = $(this);
        var $circlesTopLeft = $this.parent().find('.circle.top-left');
        var $circlesBottomRight = $this.parent().find('.circle.bottom-right');

        var tl = new TimelineLite();
        var tl2 = new TimelineLite();
        var btTl = new TimelineLite({ paused: true });

        tl.to($circlesTopLeft, 1.2, { x: -25, y: -25, scaleY: 2, ease: SlowMo.ease.config(0.1, 0.7, false) });
        tl.to($circlesTopLeft.eq(0), 0.1, { scale: 0.2, x: '+=6', y: '-=2' });
        tl.to($circlesTopLeft.eq(1), 0.1, { scaleX: 1, scaleY: 0.8, x: '-=10', y: '-=7' }, '-=0.1');
        tl.to($circlesTopLeft.eq(2), 0.1, { scale: 0.2, x: '-=15', y: '+=6' }, '-=0.1');
        tl.to($circlesTopLeft.eq(0), 1, { scale: 0, x: '-=5', y: '-=15', opacity: 0 });
        tl.to($circlesTopLeft.eq(1), 1, { scaleX: 0.4, scaleY: 0.4, x: '-=10', y: '-=10', opacity: 0 }, '-=1');
        tl.to($circlesTopLeft.eq(2), 1, { scale: 0, x: '-=15', y: '+=5', opacity: 0 }, '-=1');

        var tlBt1 = new TimelineLite();
        var tlBt2 = new TimelineLite();

        tlBt1.set($circlesTopLeft, { x: 0, y: 0, rotation: -45 });
        tlBt1.add(tl);

        tl2.set($circlesBottomRight, { x: 0, y: 0 });
        tl2.to($circlesBottomRight, 1.1, { x: 30, y: 30, ease: SlowMo.ease.config(0.1, 0.7, false) });
        tl2.to($circlesBottomRight.eq(0), 0.1, { scale: 0.2, x: '-=6', y: '+=3' });
        tl2.to($circlesBottomRight.eq(1), 0.1, { scale: 0.8, x: '+=7', y: '+=3' }, '-=0.1');
        tl2.to($circlesBottomRight.eq(2), 0.1, { scale: 0.2, x: '+=15', y: '-=6' }, '-=0.2');
        tl2.to($circlesBottomRight.eq(0), 1, { scale: 0, x: '+=5', y: '+=15', opacity: 0 });
        tl2.to($circlesBottomRight.eq(1), 1, { scale: 0.4, x: '+=7', y: '+=7', opacity: 0 }, '-=1');
        tl2.to($circlesBottomRight.eq(2), 1, { scale: 0, x: '+=15', y: '-=5', opacity: 0 }, '-=1');

        tlBt2.set($circlesBottomRight, { x: 0, y: 0, rotation: 45 });
        tlBt2.add(tl2);

        btTl.add(tlBt1);
        btTl.to($this.parent().find('.button.effect-button'), 0.8, { scaleY: 1.1 }, 0.1);
        btTl.add(tlBt2, 0.2);
        btTl.to($this.parent().find('.button.effect-button'), 1.8, { scale: 1, ease: Elastic.easeOut.config(1.2, 0.4) }, 1.2);

        btTl.timeScale(2.6);

        $this.on('mouseover', function() {
          btTl.restart();
        });

        console.log('[bubble] animation attached to button #' + index + ':', $this.text().trim());
      });
    }

    // Attach now
    attachAnimations();

    // If your theme injects .hero-cta later (e.g., via AJAX), you can call these functions again,
    // e.g., window.initBubbleButtons && window.initBubbleButtons();
    window.initBubbleButtons = function(){
      console.log('[bubble] manual init requested');
      $('.hero-cta').not(function(){ return $(this).parent().hasClass('button--bubble__container'); })
        .each(function(){ $(this).addClass('button button--bubble').wrap('<span class="button--bubble__container"></span>').after(buildEffectContainer()); });
      attachAnimations();
    };

  });
})(jQuery);

// Modal

(function($){
  $(function(){
    var $modal   = $('#rinsr-waitlist-modal');
    var $form    = $('#rinsr-waitlist-form');
    var $success = $('#rinsr-success');
    var $btn     = $('#rinsr-submit');

    // --- shared regex so we can use in submit + live validation ---
    var emailRegex       = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var indianPhoneRegex = /^[6-9]\d{9}$/;

    function clearErrors() {
      $form.find('.rinsr-error').text('');
    }

    // open modal on hero-cta click
    $(document).on('click', '.hero-cta', function(e){
      e.preventDefault();
      openRinsrModal();
    });

    function openRinsrModal(){
      clearErrors();
      if ($form[0]) $form[0].reset();
      $success.hide();
      $form.show();

      $modal.show().attr('aria-hidden','false');

      // lottie loader (unchanged)
      $('.rinsr-lottie').each(function(){
        var $el = $(this);
        if ($el.data('lottie-loaded')) return;
        var src = $el.data('src');
        if (typeof lottie !== 'undefined' && src) {
          lottie.loadAnimation({
            container: this,
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: src
          });
          $el.data('lottie-loaded', true);
        }
      });
    }

    function closeModal() {
      $modal.hide().attr('aria-hidden','true');
      $success.hide();
      $form.show();
      clearErrors();
      if ($form[0]) $form[0].reset();
    }

    $modal.on('click', '.rinsr-modal-close, .rinsr-modal-backdrop, #rinsr-success-close', function(){
      closeModal();
    });

    $(document).on('keydown', function(e){
      if (e.key === 'Escape' && $modal.is(':visible')) closeModal();
    });

    // ======================
    // LIVE VALIDATION (NEW)
    // ======================

    // Name: clear error when user types something
    $('#rinsr-name').on('input', function(){
      var val = $(this).val().trim();
      if (val.length >= 2) {
        $('.rinsr-error[data-for="name"]').text('');
      }
    });

    // Email: clear error when email becomes valid
    $('#rinsr-email').on('input', function(){
      var val = $(this).val().trim();
      if (!val) {
        // you can either show nothing or a "required" msg; here we hide
        $('.rinsr-error[data-for="email"]').text('');
      } else if (emailRegex.test(val)) {
        $('.rinsr-error[data-for="email"]').text('');
      }
    });

    // Phone: clean input + clear error when valid
    $('#rinsr-phone').on('input', function(){
      // keep your existing sanitization
      this.value = this.value.replace(/\D/g,'').slice(0,10);

      var val = this.value;
      if (indianPhoneRegex.test(val)) {
        $('.rinsr-error[data-for="phone"]').text('');
      }
    });

    // ======================
    // SUBMIT HANDLER
    // ======================
    $form.off('submit.rinsrApi').on('submit.rinsrApi', async function(e){
      e.preventDefault();

      var payload = {
        name:  $('#rinsr-name').val().trim(),
        email: $('#rinsr-email').val().trim(),
        phone: $('#rinsr-phone').val().trim(),
      };

      console.log('[rinsr] client payload:', payload);

      var hasError = false;

      // name
      if (!payload.name) {
        $('.rinsr-error[data-for="name"]').text('Full name is required.');
        hasError = true;
      } else {
        $('.rinsr-error[data-for="name"]').text('');
      }

      // email
      if (!payload.email) {
        $('.rinsr-error[data-for="email"]').text('Email is required.');
        hasError = true;
      } else if (!emailRegex.test(payload.email)) {
        $('.rinsr-error[data-for="email"]').text('Please enter a valid email address.');
        hasError = true;
      } else {
        $('.rinsr-error[data-for="email"]').text('');
      }

      // phone
      if (!indianPhoneRegex.test(payload.phone)) {
        $('.rinsr-error[data-for="phone"]').text('Please enter a valid 10-digit Indian phone number.');
        hasError = true;
      } else {
        $('.rinsr-error[data-for="phone"]').text('');
      }

      if (hasError) return;

      // UI: submitting
      $btn.prop('disabled', true).text('Submitting...');

      try {
        var res = await fetch('https://rinsrapi.aproitsolutions.in/api/webusers', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });

        var txt = await res.text();
        var json;
        try { json = JSON.parse(txt); } catch(err) {
          console.warn('[rinsr] non-JSON response:', txt);
          throw new Error('Invalid response from server');
        }

        console.log('[rinsr] API response:', res.status, json);

        if (res.ok && (json.success === true || json.status === 'success')) {
          closeModal();  // close and reset
          $success.show();
          try {
            if (typeof confetti === 'function') {
              confetti({ particleCount: 80, spread: 60, origin: { y: 0.6 } });
            }
          } catch(e){}

          setTimeout(function(){
            $btn.prop('disabled', false).text('Submit');
            if ($form[0]) $form[0].reset();
            $form.show();
            $success.hide();
          }, 2000);
        } else {
          var msg = json && (json.message || (json.error && json.error.message))
            ? (json.message || json.error.message)
            : 'API returned an error';
          alert('Submission failed: ' + msg);
          $btn.prop('disabled', false).text('Submit');
        }

      } catch (err) {
        console.error('[rinsr] submission error:', err);
        alert('Error submitting form. See console for details.');
        $btn.prop('disabled', false).text('Submit');
      }
    });

  });
})(jQuery);





document.addEventListener("DOMContentLoaded", function () {
  const phoneInput = document.querySelector(".phoneInput");

  const iti = window.intlTelInput(phoneInput, {
    initialCountry: "in",        // Force India
    onlyCountries: ["in"],       // Only India allowed
    nationalMode: false,         // Show +91 prefix
    separateDialCode: true,      // Shows +91 outside input
    dropdownContainer: null,     // Disable popup menu
  });

  // Remove dropdown click
  const flag = phoneInput.closest(".iti").querySelector(".iti__selected-flag");
  flag.style.pointerEvents = "none";
});




