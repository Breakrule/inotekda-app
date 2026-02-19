<x-public-layout>
    <section class="relative h-[50vh] min-h-[400px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/70 via-slate-900/60 to-indigo-800/70 z-10"></div>

        <img src="{{ asset('images/bg-header.webp') }}" alt="Latar Belakang Portal Inovasi"
            class="absolute h-full w-full object-cover z-0"
            onerror="this.onerror=null;this.src='{{ asset('images/bg-header.jpg') }}'">

        <div class="relative z-20 text-center text-white px-4">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight drop-shadow-lg">
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-white to-indigo-200">Selamat Datang di Inotekda</span>
            </h1>
            <p class="mt-4 text-lg md:text-xl max-w-3xl mx-auto drop-shadow-md text-indigo-100/90 font-medium">
                "Inovasi Bersatu, Membangun Bumi Sa-ijaan"
            </p>
        </div>

        {{-- Scroll Indicator --}}
        <div class="absolute bottom-6 z-20 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <livewire:portal-inovasi :opdList="$opdList" lazy />
    </div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <section>
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-slate-800 dark:text-slate-200">
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-indigo-400">Peta Sebaran Inovasi</span>
                </h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Klik pin untuk melihat detail inovasi di lokasi tersebut</p>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-lg border border-gray-100 dark:border-slate-700">
                <div id="map-sebaran" class="h-[550px] w-full"></div>
                {{-- Map Legend --}}
                <div class="absolute bottom-4 left-4 bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm rounded-xl shadow-md px-4 py-3 text-xs border border-gray-100 dark:border-slate-700">
                    <div class="font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Keterangan</div>
                    <div class="flex items-center gap-3">
                        <span class="flex items-center"><span class="w-3 h-3 rounded-full bg-indigo-500 mr-1.5 shadow-sm"></span> 1 Inovasi</span>
                        <span class="flex items-center"><span class="w-5 h-5 rounded-full bg-indigo-600 text-white text-[10px] font-bold flex items-center justify-center mr-1.5 shadow-sm">3</span> Beberapa Inovasi</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            function initSebaranMap() {
                const locations = @json($lokasiInovasi);
                const placeholderImg = '{{ asset("images/placeholder-inovasi.webp") }}';

                const mapStyles = [
                    { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] },
                    { featureType: "transit", elementType: "labels", stylers: [{ visibility: "off" }] },
                    { featureType: "water", elementType: "geometry.fill", stylers: [{ color: "#c9d8ef" }] },
                    { featureType: "landscape.natural", elementType: "geometry.fill", stylers: [{ color: "#e8f0e8" }] },
                    { featureType: "road.highway", elementType: "geometry.fill", stylers: [{ color: "#f5d6a0" }] },
                    { featureType: "road.highway", elementType: "geometry.stroke", stylers: [{ color: "#e8c07a" }] }
                ];

                const map = new google.maps.Map(document.getElementById("map-sebaran"), {
                    center: { lat: -3.228, lng: 116.223 },
                    zoom: 9,
                    mapTypeControl: true,
                    streetViewControl: false,
                    fullscreenControl: true,
                    zoomControl: true,
                    styles: mapStyles,
                    mapTypeControlOptions: {
                        style: google.maps.MapTypeControlStyle.DROPDOWN_MENU,
                        position: google.maps.ControlPosition.TOP_RIGHT
                    }
                });

                const infoWindow = new google.maps.InfoWindow({ maxWidth: 360 });
                const bounds = new google.maps.LatLngBounds();

                // Group locations by lat/lng coordinate key
                const groups = {};
                for (const loc of locations) {
                    const lat = parseFloat(loc.latitude);
                    const lng = parseFloat(loc.longitude);
                    if (isNaN(lat) || isNaN(lng)) continue;
                    // Round to 5 decimal places for grouping (about 1m precision)
                    const key = lat.toFixed(5) + ',' + lng.toFixed(5);
                    if (!groups[key]) groups[key] = { lat, lng, items: [] };
                    groups[key].items.push(loc);
                }

                for (const key in groups) {
                    const group = groups[key];
                    const count = group.items.length;
                    const position = { lat: group.lat, lng: group.lng };
                    bounds.extend(position);

                    let marker;

                    if (count === 1) {
                        // Single marker — custom styled pin
                        const item = group.items[0];
                        marker = new google.maps.Marker({
                            position,
                            map,
                            title: item.nama_inovasi,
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
                        // Cluster marker — numbered pin
                        marker = new google.maps.Marker({
                            position,
                            map,
                            title: count + ' inovasi di lokasi ini',
                            label: {
                                text: String(count),
                                color: '#ffffff',
                                fontSize: '12px',
                                fontWeight: 'bold',
                            },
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

                // Fit map to show all markers
                if (!bounds.isEmpty()) {
                    map.fitBounds(bounds, { top: 50, right: 50, bottom: 60, left: 50 });
                }
            }

            function buildSingleInfoWindow(item, placeholderImg) {
                const imgSrc = item.cover_image_url || placeholderImg;
                const jenisColor = item.jenis === 'Digital' ? '#3b82f6' : '#10b981';
                const tahapanColor = item.tahapan === 'Penerapan' ? '#22c55e' : (item.tahapan === 'Uji Coba' ? '#eab308' : '#6366f1');

                return `
                    <div style="font-family: 'Segoe UI', system-ui, sans-serif; width: 280px;">
                        <div style="position:relative; width:100%; height:140px; overflow:hidden; border-radius:10px; margin-bottom:10px;">
                            <img src="${imgSrc}" alt="${item.nama_inovasi}"
                                style="width:100%; height:100%; object-fit:cover;"
                                onerror="this.onerror=null;this.src='${placeholderImg}'">
                            <div style="position:absolute; bottom:6px; left:6px; display:flex; gap:4px;">
                                <span style="background:${jenisColor}; color:#fff; font-size:10px; font-weight:600; padding:2px 7px; border-radius:10px;">${item.jenis}</span>
                                <span style="background:${tahapanColor}; color:#fff; font-size:10px; font-weight:600; padding:2px 7px; border-radius:10px;">${item.tahapan}</span>
                                ${item.is_featured ? '<span style="background:#f59e0b; color:#1e293b; font-size:10px; font-weight:700; padding:2px 7px; border-radius:10px;">★ Unggulan</span>' : ''}
                            </div>
                        </div>
                        <div style="font-size:15px; font-weight:700; color:#1e293b; line-height:1.3; margin-bottom:4px;">${item.nama_inovasi}</div>
                        <div style="font-size:12px; color:#64748b; margin-bottom:2px; display:flex; align-items:center;">
                            <svg style="width:12px;height:12px;margin-right:4px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0v-4m0 4h5m0-4v-4m0 4h2"></path></svg>
                            ${item.nama_opd}
                        </div>
                        <div style="font-size:11px; color:#94a3b8; margin-bottom:8px; display:flex; align-items:center;">
                            <svg style="width:12px;height:12px;margin-right:4px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            ${item.inisiator}
                        </div>
                        <a href="/inovasi/${item.slug}" style="display:inline-flex; align-items:center; background:linear-gradient(135deg,#6366f1,#4f46e5); color:#fff; text-decoration:none; font-weight:600; font-size:12px; padding:6px 14px; border-radius:8px;">
                            Lihat Detail
                            <svg style="width:12px;height:12px;margin-left:4px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                `;
            }

            function buildGroupInfoWindow(items, placeholderImg) {
                let listHTML = '';
                for (const item of items) {
                    const imgSrc = item.cover_image_url || placeholderImg;
                    const jenisColor = item.jenis === 'Digital' ? '#3b82f6' : '#10b981';
                    listHTML += `
                        <a href="/inovasi/${item.slug}" style="display:flex; align-items:center; padding:8px; border-radius:10px; text-decoration:none; color:inherit; transition:background 0.15s; margin-bottom:2px;"
                           onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                            <img src="${imgSrc}" alt="${item.nama_inovasi}"
                                style="width:48px; height:48px; object-fit:cover; border-radius:8px; flex-shrink:0; margin-right:10px;"
                                onerror="this.onerror=null;this.src='${placeholderImg}'">
                            <div style="flex:1; min-width:0;">
                                <div style="font-size:13px; font-weight:600; color:#1e293b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.nama_inovasi}</div>
                                <div style="font-size:11px; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.nama_opd}</div>
                                <div style="display:flex; gap:3px; margin-top:2px;">
                                    <span style="background:${jenisColor}; color:#fff; font-size:9px; font-weight:600; padding:1px 5px; border-radius:6px;">${item.jenis}</span>
                                    ${item.is_featured ? '<span style="background:#f59e0b; color:#1e293b; font-size:9px; font-weight:700; padding:1px 5px; border-radius:6px;">★</span>' : ''}
                                </div>
                            </div>
                            <svg style="width:14px;height:14px;color:#cbd5e1;flex-shrink:0;margin-left:4px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    `;
                }

                return `
                    <div style="font-family: 'Segoe UI', system-ui, sans-serif; width: 310px;">
                        <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:8px; margin-bottom:4px; border-bottom:1px solid #e2e8f0;">
                            <div style="font-size:15px; font-weight:700; color:#1e293b;">${items.length} Inovasi di Lokasi Ini</div>
                            <span style="background:#4338ca; color:#fff; font-size:11px; font-weight:700; padding:2px 8px; border-radius:10px;">${items.length}</span>
                        </div>
                        <div style="max-height:260px; overflow-y:auto; scrollbar-width:thin;">
                            ${listHTML}
                        </div>
                    </div>
                `;
            }
        </script>

        <script
            src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initSebaranMap"
            async defer></script>
    @endpush
</x-public-layout>
