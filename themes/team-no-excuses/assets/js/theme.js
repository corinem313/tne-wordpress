jQuery(document).ready(function($) {
  $('.bg-parallax').each(function() {
    let $this = $(this);
    let bgPosition = $this.css('background-position-y'); // Get initial background position
    let initialBgPositionPercentage;

    if (bgPosition.includes('%')) {
      // Extract numerical percentage
      initialBgPositionPercentage = parseFloat(bgPosition);
    } else {
      // If it's in px, approximate a percentage based on the element's height
      let elementHeight = $this.outerHeight();
      let pixelValue = parseFloat(bgPosition) || 0;
      initialBgPositionPercentage = (pixelValue / elementHeight) * 100;
    }

    // Store converted initial percentage in a data attribute
    $this.data('initialBgPosition', initialBgPositionPercentage);
  });


  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 0) {
        $('body').addClass('scrolled');
    } else {
        $('body').removeClass('scrolled');
    }

    let scrollPosition = $(window).scrollTop();

    $('.bg-parallax').each(function() {
      let $this = $(this);
      let initialBgPosition = $this.data('initialBgPosition'); // Retrieve stored percentage
      let newBgPosition = initialBgPosition + (scrollPosition * 0.05); // Adjust with scroll effect (smaller factor for smoother effect)

      $this.css('background-position-y', `${newBgPosition}%`);
    });
  });

  new VenoBox({
    selector: '.venobox-links',
    numeration: true,
    infinigall: true,
    share: true
  });
});