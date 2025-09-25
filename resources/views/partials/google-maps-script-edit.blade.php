<script>
    function initMap() { /* ... Script Google Maps untuk halaman EDIT ... */ }
    
    const map = new google.maps.Map(document.getElementById("map"), {
    center: initialPosition,
    zoom: 15,
    mapTypeControl: true, // <-- Ubah menjadi true
});
</script>