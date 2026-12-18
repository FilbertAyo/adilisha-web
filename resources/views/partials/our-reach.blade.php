@php
    $hubs = config('reach.hubs');
    $offices = config('reach.offices');
    $schools = collect(config('reach.schools'))->map(fn ($s) => [
        'name' => $s[0],
        'region' => $s[1],
        'district' => $s[2],
        'lat' => $s[3],
        'lng' => $s[4],
        'hub' => $s[1] === 'Dar es Salaam' ? 'dar' : 'mwanza',
    ]);
    $byHub = $schools->countBy('hub');
    $byRegion = $schools->groupBy('region');
@endphp

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        .reach-stat { background: #fff; border-radius: 10px; padding: 1.5rem; text-align: center; box-shadow: 0 4px 18px rgba(0,0,0,.06); height: 100%; }
        .reach-stat .number { font-size: 2.5rem; font-weight: 700; line-height: 1; }
        .reach-stat .label { margin-top: .5rem; color: #555; }
        #reach-map { height: 520px; border-radius: 10px; z-index: 0; }
        .reach-filter .btn { margin: 0 .25rem .5rem; }
        .reach-filter .btn.active { color: #fff !important; }
        .reach-legend-dot { display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 6px; vertical-align: middle; }
        .reach-office { background: #fff; border-radius: 10px; padding: 1.25rem; border-left: 5px solid; height: 100%; }
        .reach-list summary { cursor: pointer; font-weight: 600; padding: .5rem 0; }
        .reach-list ul { columns: 2; padding-left: 1.25rem; font-size: .95rem; }
        @media (max-width: 767px) { .reach-list ul { columns: 1; } #reach-map { height: 400px; } }
    </style>
@endpush

<section class="ftco-section bg-light" id="our-reach">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-md-10 heading-section text-center ftco-animate">
                <h2 class="text-secondary mb-3">Our Reach</h2>
                <p style="font-size: 1.15rem;">
                    From our offices in <strong>Mwanza</strong> and <strong>Dar es Salaam</strong>, Adilisha delivers
                    hands-on STEM learning to public secondary schools across the Lake Zone and the coast.
                    Every point on the map is a school we have reached so far.
                </p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-6 col-md-3 mb-3">
                <div class="reach-stat">
                    <div class="number text-primary">{{ $schools->count() }}</div>
                    <div class="label">Schools reached</div>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="reach-stat">
                    <div class="number" style="color: {{ $hubs['mwanza']['color'] }};">{{ $byHub['mwanza'] ?? 0 }}</div>
                    <div class="label">{{ $hubs['mwanza']['label'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="reach-stat">
                    <div class="number" style="color: {{ $hubs['dar']['color'] }};">{{ $byHub['dar'] ?? 0 }}</div>
                    <div class="label">{{ $hubs['dar']['label'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <div class="reach-stat">
                    <div class="number text-primary">9</div>
                    <div class="label">Regions reached so far </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 text-center reach-filter">
                <button type="button" class="btn btn-outline-primary active" data-reach-filter="all">All schools</button>
                <button type="button" class="btn btn-outline-primary" data-reach-filter="mwanza">Mwanza &amp; Lake Zone</button>
                <button type="button" class="btn btn-outline-primary" data-reach-filter="dar">Dar es Salaam</button>
            </div>
            <div class="col-md-12">
                <div id="reach-map" aria-label="Map of schools reached by Adilisha"></div>
                <p class="mt-2 small text-muted text-center">
                    @foreach ($hubs as $hub)
                        <span class="mr-3"><span class="reach-legend-dot" style="background: {{ $hub['color'] }};"></span>{{ $hub['label'] }} schools</span>
                    @endforeach
                    <span><span class="reach-legend-dot" style="background: #222; border: 2px solid #fff; box-shadow: 0 0 0 2px #222;"></span>Adilisha offices</span>
                </p>
            </div>
        </div>

        <div class="row mt-4">
            @foreach ($offices as $office)
                <div class="col-md-6 mb-3">
                    <div class="reach-office" style="border-color: {{ $hubs[$office['hub']]['color'] }};">
                        <h5 class="mb-1">{{ $office['name'] }}</h5>
                        <p class="mb-0"><span class="icon-map-marker mr-2"></span>{{ $office['address'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        
    </div>
</section>

@push('scripts')
    <script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof L === 'undefined') return;

            const hubs = @json($hubs);
            const offices = @json($offices);
            const schools = @json($schools->filter(fn ($s) => $s['lat'] !== null)->values());

            const map = L.map('reach-map', { scrollWheelZoom: false });
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const layers = { mwanza: L.featureGroup(), dar: L.featureGroup() };
            const escape = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

            schools.forEach(function (s) {
                L.circleMarker([s.lat, s.lng], {
                    radius: 6, color: '#fff', weight: 1.5, fillColor: hubs[s.hub].color, fillOpacity: 0.9
                }).bindPopup('<strong>' + escape(s.name) + '</strong><br>' + escape(s.district) + ', ' + escape(s.region))
                  .addTo(layers[s.hub]);
            });

            offices.forEach(function (o) {
                L.circleMarker([o.lat, o.lng], {
                    radius: 10, color: '#fff', weight: 3, fillColor: '#222', fillOpacity: 1
                }).bindPopup('<strong>Adilisha ' + escape(o.name) + '</strong><br>' + escape(o.address))
                  .addTo(layers[o.hub]);
            });

            Object.values(layers).forEach((layer) => layer.addTo(map));

            const all = L.featureGroup(Object.values(layers));
            const show = function (key) {
                const target = key === 'all' ? all : layers[key];
                map.fitBounds(target.getBounds(), { padding: [30, 30] });
            };
            show('all');

            document.querySelectorAll('[data-reach-filter]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('[data-reach-filter]').forEach((b) => b.classList.remove('active'));
                    btn.classList.add('active');
                    show(btn.dataset.reachFilter);
                });
            });
        });
    </script>
@endpush
