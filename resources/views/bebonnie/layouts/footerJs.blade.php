<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="{{ asset('public/bebonnie') }}/js/bootstrap.js" type="text/javascript"></script>
<script src="{{ asset('public/bebonnie') }}/js/owl.carousel.js" type="text/javascript"></script>
<script src="{{ asset('public/bebonnie') }}/js/aos.js" type="text/javascript"></script>
<script src="{{ asset('public/bebonnie') }}/js/custom.js" type="text/javascript"></script>


{{-- <script src="https://code.jquery.com/jquery-3.6.0.js"></script> --}}
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


<script>
    $( function () {
        $( "#autoSearch" ).autocomplete( {
            source: "{{ route('productAutoSearch') }}",
            minLength: 2,
            select: function ( event, ui ) {
                $( this ).val( ui.item.value )
                // log( "Selected: " + ui.item.value + " aka " + ui.item.id );
            }
        } );
    } );

</script>
