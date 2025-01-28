jQuery(document).ready(function($) {
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 0) {
        $('body').addClass('scrolled');
    } else {
        $('body').removeClass('scrolled');
    }
  });

  new VenoBox({
    selector: '.venobox-links',
    numeration: true,
    infinigall: true,
    share: true
  });
});