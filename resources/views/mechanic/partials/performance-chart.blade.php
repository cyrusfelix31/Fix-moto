<style>
.fm-performance {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 18px;
    padding: 24px;
    margin: 24px 0;
    min-width: 0;
    color: #171717;
}

.fm-performance * {
    box-sizing: border-box;
}

.fm-perf-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 22px;
}

.fm-perf-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #fce8e9;
    color: #dc2626;
    display: grid;
    place-items: center;
    flex-shrink: 0;
}

.fm-perf-heading h2 {
    margin: 0 0 5px;
    font-size: 21px;
    font-weight: 800;
}

.fm-perf-heading p {
    margin: 0;
    font-size: 13px;
    color: #64748b;
}

.fm-perf-filters {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.fm-perf-field label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.fm-perf-field select {
    width: 100%;
    min-height: 44px;
    padding: 10px;
    background: white;
    border: 1px solid #d1d5db;
    border-radius: 9px;
    color: #171717;
    font-size: 13px;
}

.fm-perf-field select:focus {
    border-color: #dc2626;
    outline: 2px solid #fee2e2;
}

.fm-perf-stats {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 12px;
    margin-bottom: 26px;
}

.fm-perf-stat {
    background: #fafafa;
    border: 1px solid #e5e7eb;
    padding: 16px;
    border-radius: 12px;
}

.fm-perf-stat span {
    display: block;
    font-size: 12px;
    color: #64748b;
}

.fm-perf-stat strong {
    display: block;
    font-size: 28px;
    font-weight: 800;
    margin-top: 8px;
}

.fm-perf-stat:first-child strong {
    color: #dc2626;
}

.fm-perf-scroll {
    width: 100%;
    overflow-x: auto;
    padding-top: 15px;
}

.fm-perf-layout {
    display: flex;
    min-width: 100%;
    width: max-content;
}

.fm-perf-axis {
    width: 36px;
    height: 240px;
    position: relative;
    flex-shrink: 0;
}

.fm-perf-tick {
    position: absolute;
    right: 8px;
    transform: translateY(50%);
    color: #64748b;
    font-size: 11px;
}

.fm-perf-plot {
    flex: 1;
    min-width: 240px;
    position: relative;
}

.fm-perf-gridlines {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 240px;
    pointer-events: none;
}

.fm-perf-gridline {
    position: absolute;
    width: 100%;
    border-top: 1px dashed #e5e7eb;
}

.fm-perf-columns {
    display: flex;
    gap: 18px;
    padding: 0 18px;
    justify-content: space-around;
    position: relative;
}

.fm-perf-column {
    flex: 1;
    min-width: 85px;
    text-align: center;
}

.fm-perf-bar-area {
    height: 240px;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    border-bottom: 1px solid #d1d5db;
}

.fm-perf-bar {
    width: 52px;
    position: relative;
    background: linear-gradient(
        180deg,
        #ef233c,
        #b9000b
    );
    border-radius: 6px 6px 0 0;
    transition: height .3s ease;
}

.fm-perf-value {
    position: absolute;
    top: -23px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 14px;
    font-weight: 800;
    color: #171717;
}

.fm-perf-name {
    font-size: 12px;
    font-weight: 700;
    padding: 12px 4px;
    max-width: 120px;
    margin: auto;
    overflow-wrap: anywhere;
}

.fm-perf-footer {
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid #e5e7eb;
    font-size: 13px;
    color: #64748b;
}

.fm-perf-footer a {
    color: #b9000b;
    font-weight: 700;
    text-decoration: none;
}

.fm-performance [hidden] {
    display: none !important;
}

@media (max-width: 650px) {
    .fm-performance {
        padding: 14px;
    }

    .fm-perf-filters {
        grid-template-columns: 1fr;
    }

    .fm-perf-stats {
        gap: 7px;
    }

    .fm-perf-stat {
        padding: 10px;
    }

    .fm-perf-stat strong {
        font-size: 22px;
    }

    .fm-perf-stat span {
        font-size: 10px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .fm-perf-bar {
        transition: none;
    }
}
</style>

<section class="fm-performance">

    <div class="fm-perf-heading">

        <div class="fm-perf-icon">
            <svg width="25" height="25"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2">
                <path d="M3 3v18h18"/>
                <path d="M8 17v-5M13 17V8M18 17V4"/>
            </svg>
        </div>

        <div>
            <h2>Mechanic Performance</h2>
            <p>Completed jobs per mechanic.</p>
        </div>

    </div>

    <div class="fm-perf-filters">

        <div class="fm-perf-field">

            <label for="fm-perf-service">
                Filter by Service
            </label>

            <select id="fm-perf-service">

                <option value="-1">
                    All Services
                </option>

                @foreach($performance['services'] as $service)

                    <option value="{{ $service['id'] }}">
                        {{ $service['name'] }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="fm-perf-field">

            <label for="fm-perf-type">
                Transaction Type
            </label>

            <select id="fm-perf-type">

                <option value="all">
                    All Transactions
                </option>

                <option value="request">
                    Request Help
                </option>

                <option value="appointment">
                    Appointment
                </option>

            </select>

        </div>

    </div>

    <div class="fm-perf-stats">

        <div class="fm-perf-stat">
            <span>Total Completed Jobs</span>
            <strong id="fm-perf-total">0</strong>
        </div>

        <div class="fm-perf-stat">
            <span>Total Mechanics</span>
            <strong id="fm-perf-count">0</strong>
        </div>

        <div class="fm-perf-stat">
            <span>Mechanics with Jobs</span>
            <strong id="fm-perf-working">0</strong>
        </div>

    </div>

    <p id="fm-perf-empty" hidden>
        No mechanics registered yet.
    </p>

    <div class="fm-perf-scroll" id="fm-perf-scroll">

        <div class="fm-perf-layout">

            <div class="fm-perf-axis"
                 id="fm-perf-axis"></div>

            <div class="fm-perf-plot">

                <div class="fm-perf-gridlines"
                     id="fm-perf-grid"></div>

                <div class="fm-perf-columns"
                     id="fm-perf-columns"></div>

            </div>

        </div>

    </div>

    <div class="fm-perf-footer">

        <p id="fm-perf-summary"
           aria-live="polite"></p>

        <a href="{{ route('mechanic.reports', [], false) }}">
            View Detailed Reports
        </a>

    </div>

</section>

<script>
(() => {

    const data =
        {{ \Illuminate\Support\Js::from($performance) }};

    const el = id => document.getElementById(id);

    const serviceFilter = el('fm-perf-service');
    const typeFilter = el('fm-perf-type');

    function create(tag, className, text) {

        const node = document.createElement(tag);

        node.className = className;

        if (text !== undefined) {
            node.textContent = text;
        }

        return node;
    }

    function count(member, type, service) {

        const group = member[type];

        if (!group) return 0;

        return service === -1
            ? Number(group.total || 0)
            : Number(group.services[service] || 0);
    }

    function render() {

        const service = Number(serviceFilter.value);
        const type = typeFilter.value;

        const rows = data.mechanics.map(member => {

            let jobs = 0;

            if (type === 'all' || type === 'request') {
                jobs += count(member, 'request', service);
            }

            if (type === 'all' || type === 'appointment') {
                jobs += count(member, 'appointment', service);
            }

            return {
                name: member.name,
                active: member.active,
                jobs: jobs
            };
        });

        rows.sort((a, b) =>
            b.jobs - a.jobs ||
            a.name.localeCompare(b.name)
        );

        const total = rows.reduce(
            (sum, row) => sum + row.jobs,
            0
        );

        el('fm-perf-total').textContent = total;

        el('fm-perf-count').textContent = rows.length;

        el('fm-perf-working').textContent =
            rows.filter(row => row.jobs > 0).length;

        const axis = el('fm-perf-axis');
        const grid = el('fm-perf-grid');
        const columns = el('fm-perf-columns');

        axis.replaceChildren();
        grid.replaceChildren();
        columns.replaceChildren();

        el('fm-perf-empty').hidden = rows.length !== 0;
        el('fm-perf-scroll').hidden = rows.length === 0;

        const highest = Math.max(
            0,
            ...rows.map(row => row.jobs)
        );

        const step = Math.max(
            1,
            Math.ceil(highest / 4)
        );

        const scale = step * 5;

        for (let i = 0; i <= 5; i++) {

            const position = (i / 5) * 100 + '%';

            const tick = create(
                'span',
                'fm-perf-tick',
                i * step
            );

            tick.style.bottom = position;

            axis.appendChild(tick);

            const line = create(
                'div',
                'fm-perf-gridline'
            );

            line.style.bottom = position;

            grid.appendChild(line);
        }

        rows.forEach(member => {

            const column = create(
                'div',
                'fm-perf-column'
            );

            const area = create(
                'div',
                'fm-perf-bar-area'
            );

            const bar = create(
                'div',
                'fm-perf-bar'
            );

            bar.style.height =
                (member.jobs / scale * 240) + 'px';

            bar.title =
                member.name + ': ' +
                member.jobs + ' completed jobs';

            bar.appendChild(
                create(
                    'span',
                    'fm-perf-value',
                    member.jobs
                )
            );

            area.appendChild(bar);

            const name = create(
                'div',
                'fm-perf-name',
                member.name +
                (member.active ? '' : ' (Inactive)')
            );

            column.append(area, name);

            columns.appendChild(column);
        });

        const serviceName =
            serviceFilter.options[
                serviceFilter.selectedIndex
            ].text.trim();

        const typeName =
            typeFilter.options[
                typeFilter.selectedIndex
            ].text.trim();

        el('fm-perf-summary').textContent =
            total + ' completed job(s) | ' +
            serviceName + ' | ' + typeName;
    }

    serviceFilter.addEventListener('change', render);
    typeFilter.addEventListener('change', render);

    render();

})();
</script>