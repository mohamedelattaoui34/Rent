const menuButton = document.querySelector('[data-menu-button]');
const mobileMenu = document.querySelector('[data-mobile-menu]');

if (menuButton instanceof HTMLButtonElement && mobileMenu instanceof HTMLElement) {
    menuButton.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isExpanded));
        menuButton.setAttribute('aria-label', isExpanded ? 'Ouvrir le menu' : 'Fermer le menu');
        mobileMenu.classList.toggle('hidden', isExpanded);
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Ouvrir le menu');
            mobileMenu.classList.add('hidden');
        });
    });
}

const pickupDate = document.querySelector('#pickup-date');
const returnDate = document.querySelector('#return-date');

if (pickupDate instanceof HTMLInputElement && returnDate instanceof HTMLInputElement) {
    const today = new Date();
    const localDate = [
        today.getFullYear(),
        String(today.getMonth() + 1).padStart(2, '0'),
        String(today.getDate()).padStart(2, '0'),
    ].join('-');

    pickupDate.min = localDate;
    returnDate.min = localDate;

    pickupDate.addEventListener('change', () => {
        returnDate.min = pickupDate.value || localDate;

        if (returnDate.value && returnDate.value < returnDate.min) {
            returnDate.value = returnDate.min;
        }
    });
}

const availabilityForm = document.querySelector('[data-availability-form]');

if (availabilityForm instanceof HTMLFormElement) {
    const vehicleField = availabilityForm.querySelector('[data-availability-vehicle]');
    const startField = availabilityForm.querySelector('[data-availability-start]');
    const endField = availabilityForm.querySelector('[data-availability-end]');
    const statusField = availabilityForm.querySelector('[data-availability-status]');
    const message = availabilityForm.querySelector('[data-availability-message]');
    const submitButton = availabilityForm.querySelector('button[type="submit"]');

    if (
        vehicleField instanceof HTMLSelectElement &&
        startField instanceof HTMLInputElement &&
        endField instanceof HTMLInputElement &&
        statusField instanceof HTMLSelectElement &&
        message instanceof HTMLElement &&
        submitButton instanceof HTMLButtonElement
    ) {
        const formatDate = (date) => [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0'),
        ].join('-');
        const today = new Date();
        const todayValue = formatDate(today);
        let availabilityRequest;

        startField.min = todayValue;

        const showMessage = (text, available) => {
            message.textContent = text;
            message.classList.toggle('text-emerald-700', available === true);
            message.classList.toggle('text-red-600', available === false);
            message.classList.toggle('text-slate-500', available === null);
        };

        const checkAvailability = async () => {
            if (availabilityRequest) {
                availabilityRequest.abort();
            }

            const startDate = startField.value;
            const endDate = endField.value;
            const reservationStatus = statusField.value;

            if (startDate) {
                const nextDay = new Date(`${startDate}T12:00:00`);
                nextDay.setDate(nextDay.getDate() + 1);
                endField.min = formatDate(nextDay);
            } else {
                endField.min = todayValue;
            }

            const hasDates = startDate && endDate && endDate > startDate;
            const canCheck = vehicleField.value && hasDates;

            if (!canCheck) {
                showMessage('Choisissez une voiture et une période valide.', null);
                submitButton.disabled = reservationStatus === 'accepted';
                return;
            }

            availabilityRequest = new AbortController();
            submitButton.disabled = reservationStatus === 'accepted';
            showMessage('Vérification de la disponibilité…', null);

            const url = new URL(availabilityForm.dataset.availabilityUrl, window.location.origin);
            url.search = new URLSearchParams({
                vehicle_id: vehicleField.value,
                start_date: startDate,
                end_date: endDate,
            }).toString();

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                    signal: availabilityRequest.signal,
                });
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'La disponibilité n’a pas pu être vérifiée.');
                }

                showMessage(result.message, result.available);
                submitButton.disabled = reservationStatus === 'accepted' && !result.available;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                showMessage(error.message || 'Erreur pendant la vérification. Réessayez.', false);
                submitButton.disabled = reservationStatus === 'accepted';
            }
        };

        [vehicleField, startField, endField, statusField].forEach((field) => {
            field.addEventListener('change', checkAvailability);
        });

        if (startField.value && endField.value < startField.value) {
            endField.value = '';
        }

        checkAvailability();
    }
}

const revealItems = document.querySelectorAll('main h1, main h2, main h3, main p');

if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealItems.forEach((item, index) => {
        item.classList.add('scroll-reveal');
        item.style.transitionDelay = `${(index % 3) * 70}ms`;
        revealObserver.observe(item);
    });
}
