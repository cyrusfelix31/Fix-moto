
const ringRelation = (ring, longitude, latitude) => {
    let inside = false;

    for (let index = 0, previous = ring.length - 1; index < ring.length; previous = index++) {
        const [currentLongitude, currentLatitude] = ring[index];
        const [previousLongitude, previousLatitude] = ring[previous];
        const crossProduct = (longitude - currentLongitude) * (previousLatitude - currentLatitude)
            - (latitude - currentLatitude) * (previousLongitude - currentLongitude);

        if (Math.abs(crossProduct) < 1e-10
            && longitude >= Math.min(currentLongitude, previousLongitude) - 1e-10
            && longitude <= Math.max(currentLongitude, previousLongitude) + 1e-10
            && latitude >= Math.min(currentLatitude, previousLatitude) - 1e-10
            && latitude <= Math.max(currentLatitude, previousLatitude) + 1e-10) {
            return 2;
        }

        if ((currentLatitude > latitude) !== (previousLatitude > latitude)
            && longitude < (previousLongitude - currentLongitude) * (latitude - currentLatitude)
                / (previousLatitude - currentLatitude) + currentLongitude) {
            inside = !inside;
        }
    }

    return inside ? 1 : 0;
};

const isInsideGeometry = (geometry, longitude, latitude) => {
    const polygons = geometry.type === 'Polygon'
        ? [geometry.coordinates]
        : geometry.coordinates;

    return polygons.some(rings => {
        const outerRelation = ringRelation(
            rings[0],
            longitude,
            latitude
        );

        if (outerRelation === 0) {
            return false;
        }

        if (outerRelation === 2) {
            return true;
        }

        return !rings.slice(1).some(
            hole => ringRelation(hole, longitude, latitude) === 1
        );
    });
};

window.FixMotoGeography = Object.freeze({
    isInside(geometry, latitude, longitude) {
        return isInsideGeometry(
            geometry,
            longitude,
            latitude
        );
    },
});

document.addEventListener('DOMContentLoaded', () => {
    const trackers = [
        ...document.querySelectorAll(
            '[data-progress-url][data-progress-status]'
        )
    ];

    if (!trackers.length) return;

    let reloading = false;

    const refreshProgress = async () => {
        if (document.hidden || reloading) return;

        for (const tracker of trackers) {
            try {
                const response = await fetch(
                    tracker.dataset.progressUrl,
                    {
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: {
                            Accept: 'application/json'
                        },
                    }
                );

                if (!response.ok) continue;

                const progress = await response.json();

                if (
                    progress.service_status !== tracker.dataset.progressStatus
                    || progress.dispatch_status !== tracker.dataset.progressDispatch
                ) {
                    reloading = true;
                    window.location.reload();
                    return;
                }

            } catch (error) {
                console.warn(
                    'Unable to sync service progress.',
                    error
                );
            }
        }
    };

    refreshProgress();

    window.setInterval(refreshProgress, 12000);
});


// ===================================================
// FIXMOTO RESPONSIVE SIDEBAR
// ===================================================

document.addEventListener('DOMContentLoaded', () => {

    const sidebar = document.querySelector(
        '.admin-sidebar, .admin-app-sidebar'
    );

    if (!sidebar) return;

    const toggle = document.querySelector(
        '#admin-menu-button, #menu-toggle'
    );

    if (!toggle) return;

    const mobile = window.matchMedia(
        '(max-width: 900px)'
    );

    const main = document.querySelector(
        '.admin-main, .dashboard-main'
    );

    // Create background overlay
    const backdrop = document.createElement('div');

    backdrop.className = 'admin-nav-backdrop';

    backdrop.hidden = true;

    backdrop.setAttribute('aria-hidden', 'true');

    sidebar.after(backdrop);

    // Create sidebar close button
    const closeButton = document.createElement('button');

    closeButton.type = 'button';

    closeButton.className = 'admin-nav-close';

    closeButton.setAttribute(
        'aria-label',
        'Close navigation'
    );

    closeButton.textContent = '×';

    sidebar.prepend(closeButton);

    function setOpen(open, restoreFocus = false) {

        open = mobile.matches && open;

        sidebar.classList.toggle('open', open);

        backdrop.hidden = !open;

        document.body.classList.toggle(
            'admin-nav-open',
            open
        );

        toggle.setAttribute(
            'aria-expanded',
            String(open)
        );

        sidebar.inert = mobile.matches && !open;

        if (main) {
            main.inert = open;
        }

        if (open) {

            closeButton.focus();

        } else if (restoreFocus && mobile.matches) {

            toggle.focus();

        }
    }

    // Open or close sidebar
    toggle.addEventListener('click', () => {

        setOpen(
            !sidebar.classList.contains('open'),
            true
        );

    });

    // Close button
    closeButton.addEventListener('click', () => {

        setOpen(false, true);

    });

    // Close when clicking outside
    backdrop.addEventListener('click', () => {

        setOpen(false, true);

    });

    // Close after choosing a navigation link
    sidebar.querySelectorAll('nav a').forEach(link => {

        link.addEventListener('click', () => {

            setOpen(false);

        });

    });

    // Keyboard accessibility
    document.addEventListener('keydown', event => {

        if (
            event.key === 'Escape'
            && sidebar.classList.contains('open')
        ) {
            setOpen(false, true);
        }

        if (
            event.key === 'Tab'
            && sidebar.classList.contains('open')
        ) {

            const items = [
                ...sidebar.querySelectorAll(
                    'a[href], button:not([disabled])'
                )
            ].filter(el => el.getClientRects().length);

            const first = items[0];

            const last = items[items.length - 1];

            if (
                event.shiftKey
                && document.activeElement === first
            ) {
                event.preventDefault();
                last?.focus();
            }

            else if (
                !event.shiftKey
                && document.activeElement === last
            ) {
                event.preventDefault();
                first?.focus();
            }
        }

    });

    // Reset sidebar when switching screen sizes
    mobile.addEventListener('change', () => {

        setOpen(false);

    });

    // Sidebar closed by default on mobile
    setOpen(false);

});
