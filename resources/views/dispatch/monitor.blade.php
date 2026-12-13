<style>
.fm-dispatch{width:100%;min-width:0;color:#202124}
.fm-dispatch *{box-sizing:border-box}
.fm-dispatch h1{font-size:30px;font-weight:800;margin:8px 0}
.fm-dispatch p{color:#64748b;margin:8px 0}
.fm-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:20px 0}
.fm-stat,.fm-panel{background:white;border:1px solid #e5e7eb;border-radius:15px;padding:16px;min-width:0}
.fm-stat strong{display:block;font-size:28px;margin-top:6px}
.fm-stat span{font-size:13px;color:#64748b}
.fm-tools{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px}
.fm-tools h2{font-size:18px;font-weight:700}
.fm-dispatch button,.fm-dispatch select{background:white;border:1px solid #d1d5db;border-radius:8px;padding:8px 12px;cursor:pointer;color:#222}
.fm-dispatch button:disabled{opacity:.5;cursor:not-allowed}
.fm-dispatch button[hidden]{display:none}
#fm-map{width:100%;height:500px;border-radius:12px;z-index:0;background:#eee}
.fm-legend{display:flex;gap:15px;flex-wrap:wrap;font-size:13px;margin-bottom:12px}
.fm-dot{display:inline-block;width:11px;height:11px;border-radius:50%;margin-right:5px}
.fm-item{padding:14px;border:1px solid #e5e7eb;border-radius:10px;margin-top:10px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.fm-item small{display:block;color:#64748b}
.fm-item strong{display:block}
.fm-panel+.fm-panel{margin-top:16px}
@media(max-width:600px){
    .fm-stat,.fm-panel{padding:10px}
    .fm-stat strong{font-size:20px}
    .fm-stat span{font-size:11px}
    #fm-map{height:380px}
}
</style>

<div class="fm-dispatch">

    <h1>Live Dispatch</h1>

    <p>
        {{ $mode === 'admin'
            ? 'Monitor mechanic shop availability in Calapan City.'
            : 'Monitor all accepted roadside requests, including completed services.' }}
    </p>

    <div class="fm-stats">

        <div class="fm-stat">
            <span>
                {{ $mode === 'admin'
                    ? 'Total Shops'
                    : 'Total Accepted Requests' }}
            </span>
            <strong id="fm-total">--</strong>
        </div>

        <div class="fm-stat">
            <span>
                {{ $mode === 'admin'
                    ? 'Online Shops'
                    : 'Completed Requests' }}
            </span>
            <strong id="fm-online" style="color:#15803d">--</strong>
        </div>

        <div class="fm-stat">
            <span>
                {{ $mode === 'admin'
                    ? 'Offline Shops'
                    : 'Shop Status' }}
            </span>
            <strong id="fm-offline">--</strong>
        </div>

    </div>

    <section class="fm-panel">

        <div class="fm-tools">
            <h2>
                {{ $mode === 'admin'
                    ? 'Mechanic Shop Map'
                    : 'Live Service Map' }}
            </h2>

            @if($mode === 'admin')
                <select id="fm-filter">
                    <option value="all">All Shops</option>
                    <option value="online">Online Shops</option>
                    <option value="offline">Offline Shops</option>
                </select>
            @endif

            <button type="button" id="fm-fit">
                Fit Map
            </button>
        </div>

        <div class="fm-legend">

            <span>
                <i class="fm-dot" style="background:#15803d"></i>
                Online Shop
            </span>

            <span>
                <i class="fm-dot" style="background:#dc2626"></i>
                Offline Shop
            </span>

            @if($mode === 'mechanic')

                <span>
                    <i class="fm-dot" style="background:#d97706"></i>
                    Rider Request
                </span>
                <span>
                    <i class="fm-dot"
                       style="background:#9333ea"></i>
                    Completed Request
                </span>

                <span>
                    <i class="fm-dot"
                       style="background:#64748b"></i>
                    Cancelled Request
                </span>


                

            @endif

        </div>

        <p id="fm-sync" role="status">Connecting...</p>

        <div id="fm-map"></div>

        

    </section>

    <section class="fm-panel">

        <h2>
            {{ $mode === 'admin'
                ? 'Mechanic Shops'
                : 'All Accepted Requests' }}
        </h2>

        <div id="fm-list"></div>

    </section>

</div>

<script>
(() => {

    const admin = @json($mode === 'admin');

    const endpoint = @json(
        route($mode.'.live-dispatch.data', [], false)
    );

    const el = id => document.getElementById(id);

    if (typeof L === 'undefined') {
        el('fm-sync').textContent = 'Map library unavailable.';
        return;
    }

    const map = L.map('fm-map')
        .setView([13.4112, 121.1803], 13);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);

    const layer = L.layerGroup().addTo(map);

    let bounds = [];
    let data = null;
    let first = true;
    let loading = false;


    function marker(lat, lng, color, label) {

        if (lat == null || lng == null ||
            lat === '' || lng === '') {
            return null;
        }

        lat = Number(lat);
        lng = Number(lng);

        if (!Number.isFinite(lat) ||
            !Number.isFinite(lng) ||
            Math.abs(lat) > 90 ||
            Math.abs(lng) > 180) {
            return null;
        }

        const m = L.circleMarker([lat, lng], {
            radius: 9,
            color: '#ffffff',
            weight: 2,
            fillColor: color,
            fillOpacity: 1
        }).addTo(layer);

        const popup = document.createElement('div');
        popup.textContent = label;

        m.bindPopup(popup);

        bounds.push([lat, lng]);

        return m;
    }

    function fit() {
        if (bounds.length) {
            map.fitBounds(bounds, {
                padding: [30, 30],
                maxZoom: 16
            });
        }
    }

    el('fm-fit').onclick = fit;

    function button(label, action) {
        const b = document.createElement('button');
        b.type = 'button';
        b.textContent = label;
        b.onclick = action;
        return b;
    }

    function item(name, description, status, color, m, job) {

        const row = document.createElement('div');
        row.className = 'fm-item';

        const info = document.createElement('div');

        const title = document.createElement('strong');
        title.textContent = name;

        const details = document.createElement('small');
        details.textContent = description;

        const state = document.createElement('strong');
        state.textContent = status;
        state.style.color = color;

        info.append(title, details, state);
        row.append(info);

        if (m) {
            row.append(button('View on Map', () => {
                map.setView(m.getLatLng(), 16);
                m.openPopup();
            }));
        }



        el('fm-list').append(row);
    }

    function render() {

        if (!data) return;

        layer.clearLayers();
        bounds = [];

        el('fm-list').replaceChildren();

        if (admin) {

            const shops = data.shops;
            const online = shops.filter(s => s.online).length;

            el('fm-total').textContent = shops.length;
            el('fm-online').textContent = online;
            el('fm-offline').textContent = shops.length - online;
            el('fm-offline').style.color = '#dc2626';

            const filter = el('fm-filter').value;

            const visible = shops.filter(s =>
                filter === 'all' ||
                s.online === (filter === 'online')
            );

            visible.forEach(s => {

                const color = s.online
                    ? '#15803d'
                    : '#dc2626';

                const status = s.online
                    ? 'Online'
                    : 'Offline';

                const m = marker(
                    s.latitude,
                    s.longitude,
                    color,
                    `${s.name} - ${status}`
                );

                item(
                    s.name,
                    s.address || s.barangay || 'No address',
                    status,
                    color,
                    m
                );
            });

            if (!visible.length) {
                el('fm-list').textContent =
                    'No verified mechanic shops found.';
            }

        } else {

            const shop = data.shop;
            const jobs = data.jobs;

            const color = shop.online
                ? '#15803d'
                : '#dc2626';

            el('fm-total').textContent = jobs.length;

            el('fm-online').textContent =
                jobs.filter(j => j.status === 'completed').length;

            el('fm-offline').textContent =
                shop.online ? 'Online' : 'Offline';

            el('fm-offline').style.color = color;

            marker(
                shop.latitude,
                shop.longitude,
                color,
                shop.name
            );

            jobs.forEach(j => {

                // REQUEST STATUS MARKER COLORS

                const requestColor =
                    j.status === 'completed'
                        ? '#9333ea'
                        : j.status === 'cancelled'
                            ? '#64748b'
                            : '#d97706';


                const m = marker(
                    j.latitude,
                    j.longitude,
                    requestColor,
                    `${j.reference} - ${j.status_label}`
                );



                const distance = ['completed', 'cancelled'].includes(j.status)
                    ? 'Historical service location'
                    : j.distance_km == null
                    ? 'Distance unavailable'
                    : `${j.distance_km} km from shop`;

                item(
                    `${j.reference} - ${j.service}`,
                    `${j.mechanic || 'Unassigned'} | ${distance}`,
                    j.status_label,
                    requestColor,
                    m,
                    j
                );

            });

            if (!jobs.length) {
                el('fm-list').textContent =
                    'No accepted rider requests found.';
            }
        }

        if (first && bounds.length) {
            fit();
            first = false;
        }
    }

    if (admin) {
        el('fm-filter').onchange = () => {
            render();
            fit();
        };
    }

    async function refresh() {

        if (loading || document.hidden) return;

        loading = true;

        try {

            const response = await fetch(endpoint, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    Accept: 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            data = await response.json();



            render();

            el('fm-sync').textContent =
                'Last updated: ' +
                new Date().toLocaleTimeString();

        } catch (error) {

            el('fm-sync').textContent =
                'Unable to refresh: ' + error.message;

        } finally {

            loading = false;

        }
    }

    if (typeof ResizeObserver !== 'undefined') {

        new ResizeObserver(() => {
            map.invalidateSize({pan: false});
        }).observe(el('fm-map'));

    }

    refresh();

    setInterval(refresh, 5000);

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) refresh();
    });

})();
</script>