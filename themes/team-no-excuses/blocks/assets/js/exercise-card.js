/**
 * Exercise Card Block Script
 */
(function($) {
    // Add animation class to exercise cards when they come into view
    function animateExerciseCards() {
        $(".crnm-exercise-card").each(function() {
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();
            
            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass("animate");
            }
        });
    }
    
    // Run on page load
    $(document).ready(function() {
        animateExerciseCards();
    });
    
    // Run on scroll
    $(window).scroll(function() {
        animateExerciseCards();
    });
})(jQuery); 