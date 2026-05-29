<x-public-layout>
    <div class="bg-slate-950 pt-10">
        <div class="max-w-7xl mx-auto">
            <x-launch-hero :stats="$stats" />
        </div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <livewire:portal-inovasi :opdList="$opdList" />
    </div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <section>
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-slate-800 dark:text-slate-200">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-indigo-400">Peta Sebaran Inovasi</span>
                </h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Klik pin untuk melihat detail inovasi di lokasi tersebut</p>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-lg border border-gray-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
                {{-- Skeleton Loader --}}
                <div id="map-skeleton" class="absolute inset-0 z-30 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-900 transition-opacity duration-700">
                    <div class="w-12 h-12 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin mb-4"></div>
                    <p class="text-sm font-medium text-slate-500 animate-pulse">Menyiapkan peta inovasi...</p>
                </div>

                <div id="map-sebaran" class="h-[550px] w-full invisible"></div>
                {{-- Map Legend --}}
                <div id="map-legend" class="hidden absolute bottom-4 left-4 bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm rounded-xl shadow-md px-4 py-3 text-xs border border-gray-100 dark:border-slate-700">
                    <div class="font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Keterangan</div>
                    <div class="flex items-center gap-3">
                        <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-indigo-500 mr-1.5 shadow-sm"></span> 1 Inovasi</span>
                        <span class="flex items-center"><span class="w-5 h-5 rounded-full bg-indigo-600 text-white text-[10px] font-bold flex items-center justify-center mr-1.5 shadow-sm">...</span> Beberapa Inovasi</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            let mapInitialized = false;
            let map;

            // Intersection Observer to lazy load map
            const mapObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !mapInitialized) {
                        loadGoogleMaps();
                        mapInitialized = true;
                    }
                });
            }, { rootMargin: '200px' });

            mapObserver.observe(document.getElementById('map-sebaran'));

            function loadGoogleMaps() {
                const script = document.createElement('script');
                script.src = `https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initSebaranMap&loading=async`;
                script.async = true;
                script.defer = true;
                document.head.appendChild(script);
            }

            async function initSebaranMap() {
                try {
                    const response = await fetch('{{ route("portal.map-locations") }}');
                    const locations = await response.json();
                    
                    const placeholderImg = '{{ asset("images/placeholder-inovasi.webp") }}';
                    const mapElement = document.getElementById("map-sebaran");

                    const lightStyles = [
                        { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] },
                        { featureType: "transit", elementType: "labels", stylers: [{ visibility: "off" }] },
                        { featureType: "water", elementType: "geometry.fill", stylers: [{ color: "#c9d8ef" }] },
                        { featureType: "landscape.natural", elementType: "geometry.fill", stylers: [{ color: "#f1f5f9" }] },
                        { featureType: "road.highway", elementType: "geometry.fill", stylers: [{ color: "#cbd5e1" }] },
                        { featureType: "road.highway", elementType: "geometry.stroke", stylers: [{ color: "#94a3b8" }] }
                    ];

                    const darkStyles = [
                        { elementType: "geometry", stylers: [{ color: "#0f172a" }] },
                        { elementType: "labels.text.stroke", stylers: [{ color: "#0f172a" }] },
                        { elementType: "labels.text.fill", stylers: [{ color: "#64748b" }] },
                        { featureType: "administrative", elementType: "geometry", stylers: [{ color: "#1e293b" }] },
                        { featureType: "administrative.country", elementType: "labels.text.fill", stylers: [{ color: "#94a3b8" }] },
                        { featureType: "poi", stylers: [{ visibility: "off" }] },
                        { featureType: "road", elementType: "geometry", stylers: [{ color: "#1e293b" }] },
                        { featureType: "road", elementType: "geometry.stroke", stylers: [{ color: "#0f172a" }] },
                        { featureType: "road", elementType: "labels.text.fill", stylers: [{ color: "#475569" }] },
                        { featureType: "road.highway", elementType: "geometry", stylers: [{ color: "#312e81" }] },
                        { featureType: "road.highway", elementType: "geometry.stroke", stylers: [{ color: "#1e1b4b" }] },
                        { featureType: "road.highway", elementType: "labels.text.fill", stylers: [{ color: "#818cf8" }] },
                        { featureType: "water", elementType: "geometry", stylers: [{ color: "#020617" }] },
                        { featureType: "water", elementType: "labels.text.fill", stylers: [{ color: "#334155" }] }
                    ];

                    const isDarkTheme = document.documentElement.classList.contains('dark');

                    map = new google.maps.Map(mapElement, {
                        center: { lat: -3.228, lng: 116.223 },
                        zoom: 9,
                        mapTypeControl: true,
                        streetViewControl: false,
                        fullscreenControl: true,
                        zoomControl: true,
                        styles: isDarkTheme ? darkStyles : lightStyles,
                        mapTypeControlOptions: {
                            style: google.maps.MapTypeControlStyle.DROPDOWN_MENU,
                            position: google.maps.ControlPosition.TOP_RIGHT
                        }
                    });

                    // Dynamic Theme Update Listener
                    window.addEventListener('dark-mode-changed', (e) => {
                        if (map) {
                            map.setOptions({ styles: e.detail ? darkStyles : lightStyles });
                        }
                    });

                    const infoWindow = new google.maps.InfoWindow({ maxWidth: 360 });
                    const bounds = new google.maps.LatLngBounds();

                    // Group locations
                    const groups = {};
                    locations.forEach(loc => {
                        const lat = parseFloat(loc.latitude);
                        const lng = parseFloat(loc.longitude);
                        if (isNaN(lat) || isNaN(lng)) return;
                        const key = lat.toFixed(5) + ',' + lng.toFixed(5);
                        if (!groups[key]) groups[key] = { lat, lng, items: [] };
                        groups[key].items.push(loc);
                    });

                    for (const key in groups) {
                        const group = groups[key];
                        const count = group.items.length;
                        const position = { lat: group.lat, lng: group.lng };
                        bounds.extend(position);

                        let marker;
                        if (count === 1) {
                            const item = group.items[0];
                            marker = new google.maps.Marker({
                                position, map,
                                icon: {
                                    path: google.maps.SymbolPath.CIRCLE,
                                    scale: 10,
                                    fillColor: item.is_featured ? '#f59e0b' : '#6366f1',
                                    fillOpacity: 1,
                                    strokeColor: '#ffffff',
                                    strokeWeight: 2.5,
                                },
                            });
                            marker.addListener('click', () => {
                                infoWindow.setContent(buildSingleInfoWindow(item, placeholderImg));
                                infoWindow.open(map, marker);
                            });
                        } else {
                            marker = new google.maps.Marker({
                                position, map,
                                label: { text: String(count), color: '#ffffff', fontSize: '12px', fontWeight: 'bold' },
                                icon: {
                                    path: google.maps.SymbolPath.CIRCLE,
                                    scale: 16,
                                    fillColor: '#4338ca',
                                    fillOpacity: 1,
                                    strokeColor: '#ffffff',
                                    strokeWeight: 3,
                                },
                            });
                            marker.addListener('click', () => {
                                infoWindow.setContent(buildGroupInfoWindow(group.items, placeholderImg));
                                infoWindow.open(map, marker);
                            });
                        }
                    }

                    if (!bounds.isEmpty()) {
                        map.fitBounds(bounds, { top: 50, right: 50, bottom: 60, left: 50 });
                    }

                    // Hide skeleton and show map
                    document.getElementById('map-skeleton').style.opacity = '0';
                    setTimeout(() => {
                        document.getElementById('map-skeleton').style.display = 'none';
                        mapElement.classList.remove('invisible');
                        document.getElementById('map-legend').classList.remove('hidden');
                    }, 700);

                } catch (error) {
                    console.error('Error loading map data:', error);
                    document.getElementById('map-skeleton').innerHTML = '<p class="text-red-500">Gagal memuat peta sebaran.</p>';
                }
            }

            function buildSingleInfoWindow(item, placeholderImg) {
                const imgSrc = item.cover_image_url || placeholderImg;
                const jenisColor = item.jenis === 'Digital' ? '#3b82f6' : '#10b981';
                const tahapanColor = item.tahapan === 'Penerapan' ? '#22c55e' : (item.tahapan === 'Uji Coba' ? '#eab308' : '#6366f1');

                return `
                    <div style="font-family: 'Segoe UI', system-ui, sans-serif; width: 280px; padding: 5px;">
                        <div style="position:relative; width:100%; height:140px; overflow:hidden; border-radius:10px; margin-bottom:10px; background:#f1f5f9;">
                            <img src="${imgSrc}" alt="${item.nama_inovasi}"
                                style="width:100%; height:100%; object-fit:cover;"
                                onerror="this.onerror=null;this.src='${placeholderImg}'">
                            <div style="position:absolute; bottom:6px; left:6px; display:flex; gap:4px;">
                                <span style="background:${jenisColor}; color:#fff; font-size:10px; font-weight:600; padding:2px 7px; border-radius:10px;">${item.jenis}</span>
                            </div>
                        </div>
                        <div style="font-size:15px; font-weight:700; color:#1e293b; line-height:1.3; margin-bottom:4px;">${item.nama_inovasi}</div>
                        <div style="font-size:12px; color:#64748b; margin-bottom:8px;">${item.nama_opd}</div>
                        <a href="${item.url}" style="display:inline-flex; align-items:center; background:linear-gradient(135deg,#6366f1,#4f46e5); color:#fff; text-decoration:none; font-weight:600; font-size:12px; padding:8px 16px; border-radius:8px; width: 100%; justify-content: center;">
                            Lihat Detail
                        </a>
                    </div>
                `;
            }

            function buildGroupInfoWindow(items, placeholderImg) {
                let listHTML = '';
                for (const item of items) {
                    const imgSrc = item.cover_image_url || placeholderImg;
                    listHTML += `
                        <a href="${item.url}" style="display:flex; align-items:center; padding:8px; border-radius:10px; text-decoration:none; color:inherit; transition:background 0.15s; margin-bottom:2px;"
                           onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                            <img src="${imgSrc}" alt="${item.nama_inovasi}"
                                style="width:40px; height:40px; object-fit:cover; border-radius:6px; flex-shrink:0; margin-right:10px;"
                                onerror="this.onerror=null;this.src='${placeholderImg}'">
                            <div style="flex:1; min-width:0;">
                                <div style="font-size:13px; font-weight:600; color:#1e293b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.nama_inovasi}</div>
                                <div style="font-size:11px; color:#64748b;">${item.nama_opd}</div>
                            </div>
                        </a>
                    `;
                }

                return `
                    <div style="font-family: 'Segoe UI', system-ui, sans-serif; width: 300px;">
                        <div style="font-size:14px; font-weight:700; color:#1e293b; margin-bottom:8px; padding-bottom:4px; border-bottom:1px solid #e2e8f0;">${items.length} Inovasi di Lokasi Ini</div>
                        <div style="max-height:240px; overflow-y:auto;">${listHTML}</div>
                    </div>
                `;
            }
        </script>
    @endpush
</x-public-layout>
