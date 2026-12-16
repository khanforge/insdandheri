
/* -------------------------------	
LOADER JS START
/* ----------------------------- */
var $preloader = $('.loader'),
$spinner = $preloader.find('.nothing');
$spinner.fadeOut();
$preloader.delay('100').fadeOut(100);

// wow-start
  new WOW().init();
// wow-close

// fancybox_image
// $('.galleryfancybox').fancybox({
//   // Options will go here
// });

// // fancybox_video
// $('.playvideofancybox').fancybox({
//   youtube : {
//     controls : 0,
//     showinfo : 0
//   },
//   vimeo : {
//     color : 'f00'
//   }
// });

// heroo-slider
$("#heroo").owlCarousel({
  // autoPlay:5000, //Set AutoPlay to 5 seconds
  autoplay:true,
  // autoplayTimeout:5000,
  // smartSpeed:2000, // Default is 250
  items:1, //Set Testimonial items
  loop:true,
  margin:10,
  singleItem:true,
  touchDrag:true,
  mouseDrag:true,
  pagination:false,
  nav:false,
  dots:true,
  navText:["<i class='fal fa-angle-left'></i>", "<i class='fal fa-angle-right'></i>"],
  responsiveClass:true,  
});

// opp-slider
$("#opp-slider").owlCarousel({
  //autoPlay:5000, //Set AutoPlay to 5 seconds
  autoplay:true,
  //smartSpeed:2000, // Default is 250
  items:7, //Set Testimonial items
  loop:true,
  margin:5,
  singleItem:true,
  touchDrag:true,
  mouseDrag:true,
  pagination:true,
  nav:false,
  dots:true,
  navText:["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
  responsiveClass:true,
  responsive:{
    0:{
      items:2,
      autoplay:true,
    },
    321:{
      items:3,
      autoplay:true,
    },
    480:{
      items:4,
      autoplay:true,
    },
    568:{
      items:4,
      autoplay:true,
    },
    768:{
      items:5,
      autoplay:true,
    },
    992:{
      items:6,
      autoplay:true,
    },
    1000:{
      items:7,
    }
  }   
});

//prog-slider
$("#prog-slider").owlCarousel({
  //autoPlay:5000, //Set AutoPlay to 5 seconds
  autoplay:false,
  //smartSpeed:2000, // Default is 250
  items:6, //Set Testimonial items
  loop:true,
  margin:20,
  singleItem:true,
  touchDrag:false,
  mouseDrag:false,
  pagination:false,
  nav:false,
  dots:false,
  // navText:["<i class='fas fa-arrow-left'></i>", "<i class='fas fa-arrow-right'></i>"],//fal fa-angle-right
  navText:["<i class='fas fa-angle-left'></i>", "<i class='fas fa-angle-right'></i>"],
  responsiveClass:true,
  responsive:{
    0:{
      items:1,
      autoplay:true,
      nav:true,
      singleItem:true,
      touchDrag:true,
      mouseDrag:true,
      margin:10,
    },
    321:{
      items:2,
      autoplay:true,
      nav:true,
      singleItem:true,
      touchDrag:true,
      mouseDrag:true,
      margin:10,
    },
    480:{
      items:2,
      autoplay:true,
      nav:true,
      singleItem:true,
      touchDrag:true,
      mouseDrag:true,
      margin:10,
    },
    576:{
      items:3,
      autoplay:true,
      nav:true,
      singleItem:true,
      touchDrag:true,
      mouseDrag:true,
      margin:10,
    },
    600:{
      items:3,
      autoplay:true,
      nav:true,
      singleItem:true,
      touchDrag:true,
      mouseDrag:true,
      margin:10,
    },
    768:{
      items:4,
      autoplay:true,
      nav:true,
      singleItem:true,
      touchDrag:true,
      mouseDrag:true,
      margin:10,
    },
    992:{
      items:5,
      autoplay:true,
      nav:true,
      singleItem:true,
      touchDrag:true,
      mouseDrag:true,
      margin:15,
    },
    1000:{
      items:6,
    }
  }   
});

// testi-slider
$("#testi-slider").owlCarousel({
  //autoPlay:5000, //Set AutoPlay to 5 seconds
  autoplay:true,
  //smartSpeed:2000, // Default is 250
  items:2, //Set Testimonial items
  loop:true,
  margin:15,
  singleItem:true,
  touchDrag:true,
  mouseDrag:true,
  pagination:false,
  nav:true,
  dots:false,
  // navText:["<i class='fas fa-arrow-left'></i>", "<i class='fas fa-arrow-right'></i>"],//fal fa-angle-right
  navText:["<i class='fas fa-angle-left'></i>", "<i class='fas fa-angle-right'></i>"],
  responsiveClass:true,
  responsive:{
    0:{
      items:1,
      autoplay:true,
      nav:false,
        dots:true,
    },
    480:{
      items:1,
      autoplay:true,
      nav:false,
      dots:true,
    },
    576:{
      items:1,
      autoplay:true,
      nav:false,
      dots:true,
    },
    600:{
      items:2,
      autoplay:true,
      nav:false,
        dots:true,
    },
    992:{
      items:3,
      nav:false,
        dots:true,
    },
    1000:{
      items:3,
      dots:true,
      nav:false,
    }
  }   
});


// alumni-slider
$("#alumni-slider").owlCarousel({
  //autoPlay:5000, //Set AutoPlay to 5 seconds
  autoplay:true,
  //smartSpeed:2000, // Default is 250
  items:2, //Set Testimonial items
  loop:true,
  margin:15,
  singleItem:true,
  touchDrag:true,
  mouseDrag:true,
  pagination:false,
  nav:true,
  dots:false,
  // navText:["<i class='fas fa-arrow-left'></i>", "<i class='fas fa-arrow-right'></i>"],//fal fa-angle-right
  navText:["<i class='fas fa-angle-left'></i>", "<i class='fas fa-angle-right'></i>"],
  responsiveClass:true,
  responsive:{
    0:{
      items:1,
      autoplay:true,
      nav:true,
    },
    480:{
      items:1,
      autoplay:true,
      nav:true,
    },
    576:{
      items:1,
      autoplay:true,
      nav:true,
    },
    600:{
      items:1,
      autoplay:true,
      nav:true,
    },
    992:{
      items:2,
    },
    1000:{
      items:2,
    }
  }   
});

/* -------------------------------	

INPUT PLACEHOLDER

/* ----------------------------- */

$('input,textarea').focus(function() {
  $(this).data('placeholder',$(this).attr('placeholder')).attr('placeholder','');
}).blur(function(){
  $(this).attr('placeholder',$(this).data('placeholder'));
});


/* ---------------------	
back-top
/* --------------------- */

if ($('#back-top').length) {
  var scrollTrigger = 100, // px
  backToTop = function () {
    var scrollTop = $(window).scrollTop();
    if (scrollTop > scrollTrigger) {
      $('#back-top').addClass('showme');
    } else {
      $('#back-top').removeClass('showme');
    }
  };

  backToTop();

  $(window).on('scroll', function () {
    backToTop();
  });

  $('#back-top').on('click', function (e) {
    e.preventDefault();
    $('html,body').animate({scrollTop:0}, 700);
  });
}

/*----------------  scrollTop-START  ----------------*/
$('a[href^="#applyBox"]').on('click', function(event) {
  var target = $(this.getAttribute('href'));
  if( target.length ) {
    event.preventDefault();
    $('html, body').stop().animate ({ scrollTop:target.offset().top }, 1000);
  }
});
$(document).scroll(function () {
  var y = $(this).scrollTop();
  if (y > 300) {
    $('#sideNavi').fadeIn();
  } else {
    $('#sideNavi').fadeOut();
  }
});
/*---------------- scrollTop-CLOSE  ----------------*/

/*---------------- StickyNav-START  ----------------*/
if($(window).width() < 767) {
  // change functionality for smaller screens
} else {
  // change functionality for larger screens
  var stickyNavTop = $('#header').offset().top;
  var stickyNav = function(){
    var scrollTop = $(window).scrollTop();
    if (scrollTop > stickyNavTop) { 
      $('#header').addClass('sticky');
    } else {
      $('#header').removeClass('sticky'); 
    }
  };
  stickyNav();
  $(window).scroll(function() { 
    stickyNav(); 
  });  
}

$('.moreless-button').click(function(e) {
  e.preventDefault();
  $('.moretext').slideToggle();
  if ($('.moreless-button').text() == "...Read more...") {
    $(this).text("...Read less...")
  } else {
    $(this).text("...Read more...")
  }
});

/*---------------- StickyNav-CLOSE  ----------------*/

/*---------------- Scrollspy-START  ----------------*/
// $.scrollIt({
//   upKey: false,             // key code to navigate to the next section
//   downKey: false, 
//   //upKey: 38,             // key code to navigate to the next section
//   //downKey: 40,           // key code to navigate to the previous section
//   easing: 'linear',      // the easing function for animation
//   scrollTime: 700,       // how long (in ms) the animation takes
//   activeClass: 'is-active-top-nav__1level', // class given to the active nav element
//   onPageChange: null,    // function(pageIndex) that is called when page is changed
//   topOffset: -95           // offset (in px) for fixed top navigation
// }); 
/*---------------- Scrollspy-CLOSE  ----------------*/
