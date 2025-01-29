jQuery(document).ready(function($) {
  $('.bg-parallax').each(function() {
    let initialBgPosition = $(this).css('background-position-y'); // Get initial value
    let initialBgPositionPx = parseFloat(initialBgPosition) || 0; // Convert to number (default 0 if NaN)

    console.log('initialBgPosition', initialBgPosition);

    // Store initial position in data attribute
    $(this).data('initialBgPosition', initialBgPositionPx);
  });

  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 0) {
      $('body').addClass('scrolled');
    } else {
        $('body').removeClass('scrolled');
    }


    let scrollPosition = $(window).scrollTop();

    $('.bg-parallax').each(function() {
      let initialBgPosition = $(this).data('initialBgPosition'); // Retrieve stored value
      let newBgPosition = initialBgPosition + (scrollPosition * 0.5); // Adjust with scroll effect
      
      this.style.setProperty('background-position-y', `${newBgPosition}px`, 'important');
    });
  });

  new VenoBox({
    selector: '.venobox-links',
    numeration: true,
    infinigall: true,
    share: true
  });
});