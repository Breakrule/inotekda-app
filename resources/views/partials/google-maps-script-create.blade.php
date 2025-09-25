<script>
    function initMap() {
        // Koordinat default untuk halaman input baru
        const initialPosition = {
            lat: -3.228,
            lng: 116.223
        };

        const map = new google.maps.Map(document.getElementById("map"), {
            center: initialPosition,
            zoom: 15,
            mapTypeControl: true, // <-- Ubah menjadi true
        });
        const marker = new google.maps.Marker({
            position: initialPosition,
            map: map,
            draggable: true,
        });

        const latInput = document.getElementById('latitude');
        const lonInput = document.getElementById('longitude');
        const koordinatDisplay = document.getElementById('koordinat-terpilih');

        function updateMarkerPosition(latLng) {
            marker.setPosition(latLng);
            const lat = latLng.lat();
            const lng = latLng.lng();
            latInput.value = lat;
            lonInput.value = lng;
            koordinatDisplay.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        }

        // Panggil sekali di awal untuk mengisi nilai default
        updateMarkerPosition(marker.getPosition());

        // Event Listeners
        map.addListener('click', (e) => updateMarkerPosition(e.latLng));
        marker.addListener('dragend', () => updateMarkerPosition(marker.getPosition()));

        // Places Autocomplete
        const input = document.getElementById("pac-input");
        const autocomplete = new google.maps.places.Autocomplete(input);
        autocomplete.bindTo("bounds", map);
        autocomplete.setFields(["geometry", "name"]);
        autocomplete.addListener("place_changed", () => {
            const place = autocomplete.getPlace();
            if (!place.geometry || !place.geometry.location) {
                return;
            }
            map.setCenter(place.geometry.location);
            map.setZoom(17);
            updateMarkerPosition(place.geometry.location);
        });
    }
</script>
