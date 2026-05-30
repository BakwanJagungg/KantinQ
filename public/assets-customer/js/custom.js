// to get current year
function getYear() {
    var currentDate = new Date();
    var currentYear = currentDate.getFullYear();
    document.querySelector("#displayYear").innerHTML = currentYear;
}

getYear();


// isotope js
$(window).on('load', function () {

    var $grid = $('.grid').isotope({
        itemSelector: '.all',
        layoutMode: 'fitRows'
    });

    $('.filters_menu li').on('click', function () {

        $('.filters_menu li').removeClass('active');
        $(this).addClass('active');

        var filterValue = $(this).attr('data-filter');

        $grid.isotope({
            filter: filterValue
        });

    });

});
// nice select
$(document).ready(function() {
    $('select').niceSelect();
  });

const stars = document.querySelectorAll('.rating input');

const loveIcon = document.getElementById('wishlist-icon');

loveIcon.addEventListener('click', function() {
  // Toggle antara heart (kosong) dan heart-fill (berisi)
  this.classList.toggle('bi-heart');
  this.classList.toggle('bi-heart-fill');
});


// client section owl carousel
$(".client_owl-carousel").owlCarousel({
    loop: true,
    margin: 0,
    dots: false,
    nav: true,
    navText: [],
    autoplay: true,
    autoplayHoverPause: true,
    navText: [
        '<i class="fa fa-angle-left" aria-hidden="true"></i>',
        '<i class="fa fa-angle-right" aria-hidden="true"></i>'
    ],
    responsive: {
        0: {
            items: 1
        },
        768: {
            items: 2
        },
        1000: {
            items: 2
        }
    }
});

