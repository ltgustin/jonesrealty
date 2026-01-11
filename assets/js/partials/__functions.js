var ltgscripts = {};
jQuery(function($){
    $('.schema-faq-section').expand();
    /* - - - - - - - - - - - - - - - - - - - - - - - - - -
    /* HAMBURGER
    */
    $('header .hamburger').on('click', function(e) {
        e.preventDefault();
        $('html').toggleClass('nav-open');
        $(this).toggleClass('open');
    });


    /* - - - - - - - - - - - - - - - - - - - - - - - - - -
    /* SOCIAL SHARING NEW WINDOWS
    */
    $('.social-share .nw').click(function(){
        var left  = ($(window).width() / 2) - (900 / 2),
            top   = ($(window).height() / 2) - (600 / 2);
        window.open($(this).attr('href'), "Share!", "width=900, height=600, top=" + top + ", left=" + left);
        return false;
      });

    /* - - - - - - - - - - - - - - - - - - - - - - - - - -
    /* TINY SLIDER STUFF
    */
   
    // $('.wp-block-gallery').each(function(i){
    //     $(this).append('swiper-slide');
    // });

    setTimeout(function() {
      var gutenberg_swiper = new Swiper('.wp-block-gallery', {
        // loop: true,
        wrapperClass: 'blocks-gallery-grid', // what is wrapping the individual items
        slideClass: 'blocks-gallery-item', // individual slide
        // slideActiveClass: 'active',
        slidesPerView: 1,
        // spaceBetween: 10,
        // Responsive breakpoints
        // breakpoints: {
        //   420: {
        //     slidesPerView: 2,
        //   },
        //   768: {
        //     slidesPerView: 3,
        //   },
        //   960: {
        //     slidesPerView: 4,
        //   }
        // },

        // pagination: {
        //   el: '.swiper-pagination',
        // },

        // navigation: {
        //   nextEl: '.swiper-button-next',
        //   prevEl: '.swiper-button-prev',
        // },
      })
    }, 50);

    /* - - - - - - - - - - - - - - - - - - - - - - - - - -
    /* MICROMODAL - https://micromodal.now.sh/
    */
   
   // example of trigger one specifically:
   // MicroModal.show('ID');
   // MicroModal.close('ID');
   
    MicroModal.init({
      // onShow: modal => console.info(`${modal.id} is shown`),
      // onClose: modal => console.info(`${modal.id} is hidden`),
      // openTrigger: 'data-custom-open',
      // closeTrigger: 'data-custom-close',
      // openClass: 'is-open',
      // disableScroll: true,
      // disableFocus: false,
      // awaitOpenAnimation: false,
      // awaitCloseAnimation: false,
      // debugMode: true
    });

    /* - - - - - - - - - - - - - - - - - - - - - - - - - -
    /* BACK TO TOP
    */
    var backtotop = $('.back-to-top');
    $(window).scroll(function() {
        if ($(window).scrollTop() > 900) {
            backtotop.addClass('show');
        } else {
            backtotop.removeClass('show');
        }
    });
    backtotop.on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({scrollTop:0}, '400');
    });

});
'use strict';