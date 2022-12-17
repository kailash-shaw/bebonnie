var btn = $('#backto-top');

$(window).scroll(function() {
  if ($(window).scrollTop() > 300) {
    btn.addClass('show');
  } else {
    btn.removeClass('show');
  }
});

btn.on('click', function(e) {
  e.preventDefault();
  $('html, body').animate({scrollTop:0}, '300');
});


$(function(){
  $(window).scroll(function(){
    var winTop = $(window).scrollTop();
    if(winTop >= 100){
      $(".main-header").addClass("sticky-header");
    }else{
      $(".main-header").removeClass("sticky-header");
    }
  });
});
$(document).ready(function(){
    $(".dropdown").hover(            
        function() {
            $('.dropdown-menu', this).not('.in .dropdown-menu').stop(true,true).slideDown("400");
            $(this).toggleClass('open');        
        },
        function() {
            $('.dropdown-menu', this).not('.in .dropdown-menu').stop(true,true).slideUp("400");
            $(this).toggleClass('open');       
        }
    );
});


 $(document).ready(function(){
        // Show hide popover
        $(".sec-account").click(function(){
            $(this).find(".account-details").slideToggle("slow");
			
        });
    });
    $(document).on("click", function(event){
        var $trigger = $(".sec-account");
        if($trigger !== event.target && !$trigger.has(event.target).length){
            $(".account-details").slideUp("slow");
        }  
    });
	
	
	 $(document).ready(function(){
        // Show hide popover
        $(".sec-cart").click(function(){
            $(this).find(".card-details").slideToggle("slow");
        });
    });
    $(document).on("click", function(event){
        var $trigger = $(".sec-cart");
        if($trigger !== event.target && !$trigger.has(event.target).length){
            $(".card-details").slideUp("slow");
        }            
    });
	
	
	 $(document).ready(function(){
        // Show hide popover
        $(".mobile-search").click(function(){
            $(this).find(".search-box").slideToggle("slow");
        });
    });
    $(document).on("click", function(event){
        var $trigger = $(".mobile-search");
        if($trigger !== event.target && !$trigger.has(event.target).length){
            $(".search-box").slideUp("slow");
        }            
    });

$('body').on('click', '.slide', function () {

    var self = $(this);

    if (self.hasClass('active')) {
        $('.slide').removeClass('active');
        return true;
    }

    $('.slide').removeClass('active');

    self.toggleClass('active');
    hide = true;
});







$('#banner').owlCarousel({
      loop:true,
      margin:0,
      nav:true,
      dots:false,
      autoplay:true,
      autoplayTimeout:6000,
      smartSpeed :1500,
      //autoplayHoverPause:true,
      responsive:{
          0:{
              items:1
          },
          600:{
              items:1
          },
          1000:{
              items:1
          }
      }

});




$(function() {
    var owl = $('#product-slider, #treatment-slider, #conditioner, #related-slider'),

        owlOptions = {
          loop: false,
			    margin: 0,
			    smartSpeed: 700,
			    nav: false,
			    items: 2
        };

    if ( $(window).width() < 768 ) {
        var owlActive = owl.owlCarousel(owlOptions);
    } else {
        owl.addClass('off');
    }

    $(window).resize(function() {
        if ( $(window).width() < 768 ) {
            if ( $('.owl-carousel').hasClass('off') ) {
                var owlActive = owl.owlCarousel(owlOptions);
                owl.removeClass('off');
            }
        } else {
            if ( !$('.owl-carousel').hasClass('off') ) {
                owl.addClass('off').trigger('destroy.owl.carousel');
                owl.find('.owl-stage-outer').children(':eq(0)').unwrap();
            }
        }
    });
});

 
$('#clients').owlCarousel({
      loop:true,
      margin:0,
      nav:false,
      dots:false,
      autoplay:true,
      autoplayTimeout:6000,
      smartSpeed :1500,
      //autoplayHoverPause:true,
      responsive:{
          0:{
              items:3
          },
          600:{
              items:5
          },
          1000:{
              items:6
          }
      }

});





$(document).ready(function() {
  $('.navbar-nav .nav-item.dropdown').append('<a href="" class="dropdown-toggle cutomedrop" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-chevron-down"></i></a>');
});


// Mobile side menu
function openNav() {
  document.getElementById("mySidenav").style.width = "100%";
}
function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
}


 $('.mobile-menu-links li.dropdown').each(function(index) {
   $(this).prepend('<span class="opener">&nbsp;</span>');
   
  });
 
 $('.opener').click(function() {
	$(".mobile-menu-links ul.dropdown-menu").toggle();
	});
   
  $( ".opener" ).click(function() {
    //alert($( this ).css( "transform" ));
    if (  $( this ).css( "transform" ) == 'none' ){
        $(this).css("transform","rotate(180deg)");
    } else {
        $(this).css("transform","" );
    }
});
  
  
	$(document).ready(function() {
			$('.minus').click(function () {
				var $input = $(this).parent().find('input');
				var count = parseInt($input.val()) - 1;
				count = count < 1 ? 1 : count;
				$input.val(count);
				$input.change();
				return false;
			});
			$('.plus').click(function () {
				var $input = $(this).parent().find('input');
				$input.val(parseInt($input.val()) + 1);
				$input.change();
				return false;
			});
		});
  
  
  
//------------Price filter------------  
var lowerSlider = document.querySelector('#lower');
var  upperSlider = document.querySelector('#upper');

document.querySelector('#two').value=upperSlider.value;
document.querySelector('#one').value=lowerSlider.value;

var  lowerVal = parseInt(lowerSlider.value);
var upperVal = parseInt(upperSlider.value);

upperSlider.oninput = function () {
    lowerVal = parseInt(lowerSlider.value);
    upperVal = parseInt(upperSlider.value);

    if (upperVal < lowerVal + 4) {
        lowerSlider.value = upperVal - 4;
        if (lowerVal == lowerSlider.min) {
        upperSlider.value = 4;
        }
    }
    document.querySelector('#two').value=this.value
};

lowerSlider.oninput = function () {
    lowerVal = parseInt(lowerSlider.value);
    upperVal = parseInt(upperSlider.value);
    if (lowerVal > upperVal - 4) {
        upperSlider.value = lowerVal + 4;
        if (upperVal == upperSlider.max) {
            lowerSlider.value = parseInt(upperSlider.max) - 4;
        }
    }
    document.querySelector('#one').value=this.value
};


//--------------quantity--------------------

