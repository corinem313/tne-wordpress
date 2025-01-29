jQuery(document).ready(function($) {
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 0) {
        $('body').addClass('scrolled');
    } else {
        $('body').removeClass('scrolled');
    }

    let scrollPosition = $(window).scrollTop();
    
    $('.bg-parallax').each(function() {
        $(this).css('background-position-y', `${scrollPosition * 0.5}px`);
    });

  });

  new VenoBox({
    selector: '.venobox-links',
    numeration: true,
    infinigall: true,
    share: true
  });
});