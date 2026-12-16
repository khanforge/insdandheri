
/* -------------------------------	
LOADER JS START
/* ----------------------------- */
// var $preloader = $('.loader'),
// $spinner = $preloader.find('.nothing');
// $spinner.fadeOut();
// $preloader.delay('100').fadeOut(100);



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



// aos-start
AOS.init({
  easing: 'ease-in-out-sine',
  once: true,
  duration: 600,
  disable: "mobile",
});
// aos-close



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
items:6, //Set Testimonial items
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
items:6,
}
}   
});




$("#usp-slider").owlCarousel({
  //autoPlay:5000, //Set AutoPlay to 5 seconds
  autoplay:true,
  //smartSpeed:2000, // Default is 250
  items:1, //Set Testimonial items
  loop:true,
  margin:10,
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
  items:1,
  autoplay:true,
  stagePadding:25,
  },
  321:{
  items:1,
  autoplay:true,
  stagePadding:25,
  },
  480:{
  items:1,
  autoplay:true,
  stagePadding:25,
  },
  568:{
  items:1,
  autoplay:true,
  stagePadding:25,
  },
  768:{
  items:2,
  autoplay:true,
  },
  992:{
  items:2,
  autoplay:true,
  },
  1000:{
  items:3,
  dots:false,
  nav:true,
  }
  }   
  });

// alumni-slider
$("#alumni-slider").owlCarousel({
  //autoPlay:5000, //Set AutoPlay to 5 seconds
  autoplay:true,
  //smartSpeed:2000, // Default is 250
  items:5, //Set Testimonial items
  loop:true,
  margin:15,
  // singleItem:true,
  touchDrag:true,
  mouseDrag:true,
  pagination:false,
  nav:true,
  dots:false,

  // navText:["<i class='fas fa-arrow-left'></i>", "<i class='fas fa-arrow-right'></i>"],//fas fa-angle-right
  navText:["<i class='fal fa-angle-left'></i>", "<i class='fal fa-angle-right'></i>"],
  responsiveClass:true,
  responsive:{
    0:{
      items:2,
      nav:false,
      dots:false,
      stagePadding:30,
      margin:10,
    },
    480:{
      items:2,
       nav:false,
      dots:false,

    },
    576:{
      items:2,
       nav:false,
      dots:true,

    },
    600:{
      items:1,
      nav:false,
      dots:true,
    },
    768:{
      items:5,
      margin:10,
    },
    992:{
      items:5,
    },
    1000:{
      items:6,
    }
  }   
});



// alumni-slider
$("#alumni-slider-two").owlCarousel({
  autoplay:true,
  autoplayTimeout:1500,
  autoplayHoverPause:true,
  // Default is 250
loop:true,
  items:1, //Set Testimonial items
  margin:20,
  singleItem:true,
  touchDrag:true,
  mouseDrag:true,
  pagination:false,
  nav:false,
  dots:false,
  // navText:["<i class='fas fa-arrow-left'></i>", "<i class='fas fa-arrow-right'></i>"],//fas fa-angle-right
  navText:["<i class='fal fa-angle-left'></i>", "<i class='fal fa-angle-right'></i>"],
  responsiveClass:true,
  responsive:{
    0:{
      items:2,
      nav:false,
      margin:10,
      dots:true,
    },
    480:{
      items:2,
      nav:false,
      dots:true,
    },
    576:{
      items:2,
      nav:false,
      dots:true,
    },
    600:{
      items:3,
      nav:false,
      dots:true,
    },
    768:{
      items:4,
      margin:10,
    },
    992:{
      items:5,
    },
    1000:{
      items:5,
    }
  }   
});

$("#alumni-slider-three").owlCarousel({
  autoplay:true,
  autoplayTimeout:2000,
  autoplayHoverPause:true,
  // Default is 250
loop:true,
  items:1, //Set Testimonial items
smartSpeed:1500,
  margin:20,
  touchDrag:true,
  mouseDrag:true,
  pagination:false,
  nav:false,
  dots:false,
  // navText:["<i class='fas fa-arrow-left'></i>", "<i class='fas fa-arrow-right'></i>"],//fas fa-angle-right
  navText:["<i class='fal fa-angle-left'></i>", "<i class='fal fa-angle-right'></i>"],
  responsiveClass:true,
  responsive:{
    0:{
      items:1,
      nav:false,
      dots:true,
    },
    480:{
      items:1,
      nav:false,
      dots:true,
    },
    576:{
      items:1,
      nav:false,
      dots:true,
    },
    600:{
      items:1,
      nav:false,
      dots:true,
    },
    768:{
      items:1,
      stagePadding:20,
      margin:10,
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
var offset
if(window.innerWidth < 700){
    offset =50
}
else{
    offset = 100;
}
$('a[href^="#applyBox"]').on('click', function(event) {
    var target = $(this.getAttribute('href'));
    if( target.length ) {
        event.preventDefault();
        $('html, body').stop().animate({
            scrollTop: target.offset().top - offset
        }, 400);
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

/*---------------- readmore-START  ----------------*/
class readMore {
constructor() {
this.content = '.readmore__content';
this.buttonToggle = '.readmore__toggle';
}

bootstrap() {
this.setNodes();
this.init();
this.addEventListeners();
}

setNodes() {
this.nodes = {
contentToggle: document.querySelector(this.content)
};

this.buttonToggle = this.nodes.contentToggle.parentElement.querySelector(this.buttonToggle);
}

init() {
const { contentToggle } = this.nodes;

this.stateContent = contentToggle.innerHTML;

contentToggle.innerHTML = `${this.stateContent.substring(0, 500)}...`;
}

addEventListeners() {
this.buttonToggle.addEventListener('click', this.onClick.bind(this))
}

onClick(event) {
const targetEvent = event.currentTarget;
const { contentToggle } = this.nodes

if (targetEvent.getAttribute('aria-checked') === 'true') {
targetEvent.setAttribute('aria-checked', 'false')
contentToggle.innerHTML = this.stateContent;
this.buttonToggle.innerHTML = '-Read Less...'

} else {
targetEvent.setAttribute('aria-checked', 'true')
contentToggle.innerHTML = `${this.stateContent.substring(0, 500)}...`
this.buttonToggle.innerHTML = '+Read More...'
}
}
}


const initReadMore = new readMore();
initReadMore.bootstrap()
/*---------------- readmore-CLOSE  ----------------*/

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
