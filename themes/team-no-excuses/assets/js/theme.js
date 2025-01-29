jQuery(document).ready(function($) {

  function isElementInViewport(el) {
    let rect = el.getBoundingClientRect();
    return (
        rect.top < window.innerHeight && rect.bottom > 0
    );
  }

  $('.bg-parallax').each(function() {
    let initialBgPosition = $(this).css('background-position-y');
    let initialBgPositionPx = parseFloat(initialBgPosition) || 0;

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

      

      if (isElementInViewport(this)) {
        console.log('this', this);
        let initialBgPosition = $(this).data('initialBgPosition');
        let newBgPosition = initialBgPosition + (scrollPosition * 0.5);
        
        this.style.setProperty('background-position-y', `${newBgPosition}px`, 'important');
      }
    });
  });

  new VenoBox({
    selector: '.venobox-links',
    numeration: true,
    infinigall: true,
    share: true
  });
});