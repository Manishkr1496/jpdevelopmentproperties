$(document).ready(function(){
    $('*[data-animation]').each( function() {
        var osElement = $(this),
            osAnimationClass = osElement.attr('data-animation'),
            osAnimationDelay = osElement.attr('data-animation-delay');
            osAnimationRepeat = osElement.attr('data-animation-repeat');
        
        if(osAnimationClass == "") return;
     
        osElement.css({
            '-webkit-animation-delay':              osAnimationDelay,
            '-moz-animation-delay':                 osAnimationDelay,
            'animation-delay':                      osAnimationDelay,
            '-webkit-animation-iteration-count' :   osAnimationRepeat,
            'animation-iteration-count':            osAnimationRepeat
        });
     
        osElement.waypoint(function() {
            osElement.addClass('animated').addClass(osAnimationClass);
        },{
            triggerOnce: true,
            offset: '85%'
        });
    });
    $('body').on('click', '[data-cms-anchor="true"]', function(event){
        event.preventDefault();
        var anchor = $(this).attr('href');
        $('html,body').animate({scrollTop: $(anchor).offset().top - $('header').outerHeight()}, 1000);
    });
});