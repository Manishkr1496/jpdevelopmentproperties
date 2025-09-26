$.fn.extend({
    mtmSlider: function(action){
        switch(action){
            case 'init': {
                return this.each(function(){
                    if($(this).prop('tagName') != 'UL') return;
                    var totalSlides = $(this).children('li').length;
                    var slideWidth = $(this).attr('data-slide-width');
                    $(this).attr('data-total-slides', totalSlides);
                    $(this).attr('data-scroll-left-margin', 0);
                    $(this).width(totalSlides * slideWidth);
                });
                break;
            }
            case 'next': {
                return this.each(function(){
                    if($(this).prop('tagName') != 'UL') return;
                    var scrollPane = $(this).parent('div').eq(0);
                    var scrollContent = $(this);
                    if(scrollContent.width() < scrollPane.width()) return;
                    var scrollLeftMargin = Number.parseInt($(this).attr('data-scroll-left-margin'));
                    var slideWidth = Number.parseInt($(this).attr('data-slide-width'));
                    var newScrollLeftMargin = 0;
                    if((scrollLeftMargin + scrollPane.width()) >= scrollContent.width()){
                        var scrollLeftMargin = 0;
                        $(this).animate({marginLeft: 0});
                        $(this).attr('data-scroll-left-margin', 0);    
                        return;
                    }
                    if((scrollLeftMargin + slideWidth + scrollPane.width()) <= scrollContent.width()){
                        newScrollLeftMargin = (scrollLeftMargin + slideWidth);
                    }else{
                        var scrollWidthAllowed = scrollContent.width() - (scrollLeftMargin + scrollPane.width());
                        newScrollLeftMargin = (scrollLeftMargin + scrollWidthAllowed);
                    }
                    $(this).animate({marginLeft: -newScrollLeftMargin});
                    $(this).attr('data-scroll-left-margin', newScrollLeftMargin);
                    
                    $('.project-history-slider-control-wrapper .progress').animate({marginLeft: -newScrollLeftMargin});
                    
                });
                break; 
            }
            case 'prev': {
                if($(this).prop('tagName') != 'UL') return;
                var scrollContent = $(this);
                var scrollPane = $(this).parent('div').eq(0);
                var scrollLeftMargin = Number.parseInt($(this).attr('data-scroll-left-margin'));
                var slideWidth = Number.parseInt($(this).attr('data-slide-width'));
                if(scrollLeftMargin == 0){ 
                    scrollLeftMargin = scrollContent.width() - scrollPane.width();
                }else{
                    if(scrollLeftMargin <= slideWidth){
                        scrollLeftMargin = 0;
                    }else{
                        scrollLeftMargin -= slideWidth;   
                    }
                }
                $(this).animate({marginLeft: -scrollLeftMargin});
                $(this).attr('data-scroll-left-margin', scrollLeftMargin);
                
                $('.project-history-slider-control-wrapper .progress').animate({marginLeft: -scrollLeftMargin});
                
                break;
            }
        }
    }
});