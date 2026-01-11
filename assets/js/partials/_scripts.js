jQuery(function($){
    // Initialize GSAP ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // // Basic page load animations
    // gsap.from('.nav-wrap', {
    //     duration: 1,
    //     y: -50,
    //     opacity: 0,
    //     ease: 'power3.out'
    // });

    // MOBILE ONLY
    if(Modernizr.mq('only screen and (max-width: 767px)')) {
        $('.nav-wrap .main-nav > li').each(function(){
            if( $(this).find('> .sub-menu').length ) {
                var opener = $(this).find('> a').clone().empty().addClass('opener');
                $(this).append(opener);
                $(this).find('> a.opener').on('click',function(e){
                    e.preventDefault();
                    $(this).parent().siblings().removeClass('open');
                    $(this).parent().toggleClass('open');
                }).next('.sub-menu').prepend($('<li/>'));
            }

        });
    }

    // DESKTOP ONLY
    if(Modernizr.mq('only screen and (min-width: 768px)')) {
        // Define all selectors that should animate
        const animatedElements = [
            '.animate-on-scroll',
            '.hero-inner',
            '.block.ctas',
            '.wp-block-media-text',
            '.wp-block-quote',
            '.wp-block-cover',
            '.wp-block-heading',
            '.wp-block-columns',
            '.wp-block-buttons',
            '.entry-content p:not(.no-animate)',
        ].join(', ');

        // Apply the same animation to all elements
        gsap.utils.toArray(animatedElements).forEach(element => {
            gsap.from(element, {
                scrollTrigger: {
                    trigger: element,
                    start: 'top 90%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 50,
                opacity: 0,
                ease: 'power2.out'
            });
        });
    }


});