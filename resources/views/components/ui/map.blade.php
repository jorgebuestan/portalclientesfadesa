@props(['center' => null, 'zoom' => 16])
@php
    $key = config('services.google.maps_api_key', null);
@endphp
<div x-data="maps" wire:ignore {{ $attributes }}>
    <div x-ref="map" class="w-full h-full"></div>
</div>
@push('js')
    <script>
        (g => {
            var h, a, k, p = "The Google Maps JavaScript API",
                c = "google",
                l = "importLibrary",
                q = "__ib__",
                m = document,
                b = window;
            b = b[c] || (b[c] = {});
            var d = b.maps || (b.maps = {}),
                r = new Set,
                e = new URLSearchParams,
                u = () => h || (h = new Promise(async (f, n) => {
                    await (a = m.createElement("script"));
                    e.set("libraries", [...r] + "");
                    for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                    e.set("callback", c + ".maps." + q);
                    a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                    d[q] = f;
                    a.onerror = () => h = n(Error(p + " could not load."));
                    a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                    m.head.append(a)
                }));
            d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() =>
                d[l](f, ...n))
        })({
            key: '{{ $key }}',
            v: "weekly",
        });
    </script>
@endpush
@script
    <script>
        Alpine.data('maps', () => ({
            init() {
                this.initMap();
            },
            position: {
                lat: {{ $center['lat'] ?? -2.19169 }},
                lng: {{ $center['lng'] ?? -79.856422 }}
            },
            zoom: {{ $zoom }},
            map: null,
            marker: null,
            async initMap() {
                let map;
                let bounds;
                let mapEl = this.$refs.map;
                if (mapEl) {
                    const {
                        Map
                    } = await google.maps.importLibrary("maps");
                    const {
                        AdvancedMarkerElement
                    } = await google.maps.importLibrary("marker");
                    map = new Map(mapEl, {
                        center: this.position,
                        zoom: this.zoom,
                        mapId: 'DEMO_MAP_ID',
                        scaleControl: true,
                    });
                    this.map = map;
                    this.marker = new google.maps.marker.AdvancedMarkerElement({
                        position: this.position,
                        map,
                        gmpDraggable: true,
                        title: "Has click para hacer zoom",
                    });
                    google.maps.event.addListener(this.map, "click", (e) => {
                        this.map.panTo(e.latLng);
                        this.marker.position = e.latLng;
                        this.setCoordinates(e.latLng.lat(), e.latLng.lng());

                    });
                    this.marker.addListener("dragend", (event) => {
                        const position = event.latLng;
                        this.marker.position = event.latLng;
                        this.map.panTo(position);
                        this.setCoordinates(position.lat(), position.lng());
                    });
                    Livewire.on('locationChanged', (position) => {
                        this.position = position;
                        this.map.setCenter(position);
                        this.marker.position = position;
                    });
                }
            },
            setCoordinates(lat, lng) {
                this.position = {
                    lat,
                    lng
                };
                $dispatch('centered', {
                    lat,
                    lng
                })
            }
        }))
    </script>
@endscript
