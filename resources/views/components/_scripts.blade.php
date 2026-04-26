<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/flickity.min.js') }}"></script>

<script>
    $(document).ready(function() {
        var $carousel = $('.main-carousel').flickity({
            cellAlign: 'left',
            contain: true,
            prevNextButtons: false,
            pageDots: false,
            autoPlay: 4000,
            wrapAround: true
        });

        // Navigasi Tombol Manual
        $('.button--previous').on('click', function() { 
            $carousel.flickity('previous'); 
        });
        $('.button--next').on('click', function() { 
            $carousel.flickity('next'); 
        });
    });
</script>