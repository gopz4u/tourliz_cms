(() => {
    'use strict';

    const root = document.querySelector('#travel-desk');
    const content = root.querySelector('#desk-content');
    const dialog = root.querySelector('#desk-dialog');
    const panel = root.querySelector('#desk-dialog-body');
    const notice = root.querySelector('#desk-notice');
    const currencies = ['INR', 'MYR', 'SGD'];
    const statuses = ['Lead', 'Follow-up', 'Confirmed'];
    const templates = {
        'Private tour': { itinerary: 'Day 1 · Arrival and private transfer\nDay 2 · Privately guided sightseeing\nFinal day · Hotel checkout and departure transfer', inclusions: 'Private transfers\nHotel with breakfast', exclusions: 'Flights\nPersonal expenses' },
        'Group tour': { itinerary: 'Day 1 · Arrival and group pickup\nDay 2 · Group sightseeing by coach\nFinal day · Group departure transfer', inclusions: 'Shared coach and sightseeing\nHotel with breakfast', exclusions: 'Flights\nOptional activities\nSingle-room supplement' },
        'Honeymoon': { itinerary: 'Day 1 · Arrival and hotel check-in\nDay 2 · Private couple sightseeing\nFinal day · Leisure and departure transfer', inclusions: 'Private transfers\nDouble room with breakfast', exclusions: 'Flights\nOptional experiences' },
    };
    const fields = {
        title: 'Package name', destination: 'Destination', type: 'Tour type', duration: 'Duration',
        start: 'Start date', end: 'End date', currency: 'Currency',
        adult: 'Adult base cost per person', child: 'Child base cost per person',
        childPolicy: 'Child age / pricing policy', margin: 'Gross margin (%)',
        hotels: 'Hotel options (one per line)', itinerary: 'Day-by-day itinerary',
        inclusions: 'Inclusions', exclusions: 'Exclusions',
    };

    let data, revision, cmsDestinations, fixedItineraries, noticeTimer;
    let page = 'packages';
    let filter = '';
    let destinationFilter = '';
    let saving = false;

    const escape = value => String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[char]);
    const id = () => crypto.randomUUID();
    const stamp = () => new Date().toISOString();
    const latest = record => record.versions[record.versions.length - 1];
    const options = (values, selected) => values.map(value =>
        `<option ${value === selected ? 'selected' : ''}>${escape(value)}</option>`).join('');
    const lines = value => String(value ?? '').split(/\r?\n/).map(line => line.trim()).filter(Boolean);
    const destinationNames = () => [...new Set([...data.destinations, ...cmsDestinations])].sort();
    const button = (label, action, key = '', style = '') =>
        `<button type="button" class="desk-btn ${style}" data-action="${action}" data-key="${escape(key)}">${escape(label)}</button>`;

    function input(name, label, value = '', attributes = '') {
        return `<label>${escape(label)}<input name="${name}" value="${escape(value)}" ${attributes}></label>`;
    }

    function select(name, label, values, selected, placeholder = '') {
        return `<label>${escape(label)}<select name="${name}" required>${placeholder ? `<option value="">${escape(placeholder)}</option>` : ''}${options(values, selected)}</select></label>`;
    }

    function textarea(name, label, value) {
        return `<label class="wide">${escape(label)}<textarea name="${name}" maxlength="9000">${escape(value)}</textarea></label>`;
    }

    function flash(message) {
        clearTimeout(noticeTimer);
        notice.textContent = message;
        notice.hidden = false;
        noticeTimer = setTimeout(() => { notice.hidden = true; }, 4500);
    }

    async function request(url, config = {}) {
        const response = await fetch(url, {
            ...config,
            headers: { Accept: 'application/json', ...config.headers },
        });
        if (!response.ok) {
            const error = await response.json().catch(() => ({}));
            throw new Error(response.status === 419 ? 'Your session expired. Reload the WebCMS page to sign in again.' :
                (error.message && response.status < 500 ? error.message : 'WebCMS could not complete this request.'));
        }
        return response.json();
    }

    async function save(next) {
        const result = await request(root.dataset.api, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': root.dataset.token },
            body: JSON.stringify({ revision, data: next }),
        });
        revision = result.revision;
        data = next;
    }

    function hero(title, description, action) {
        return `<div class="hero"><div><h1>${escape(title)}</h1><p>${escape(description)}</p></div>${action}</div>`;
    }

    function packageCards() {
        const query = filter.toLowerCase();
        const records = data.packages.filter(record => {
            const pack = latest(record);
            return (!destinationFilter || pack.destination === destinationFilter) &&
                `${pack.title} ${pack.destination} ${pack.type}`.toLowerCase().includes(query);
        });
        return records.length ? `<div class="desk-grid">${records.map(record => {
            const pack = latest(record);
            return `<article class="desk-card"><span class="desk-chip">${escape(pack.destination)}</span>
                <h2>${escape(pack.title)}</h2><p class="desk-muted">${escape(pack.type)} · ${escape(pack.duration)} · v${record.versions.length}</p>
                <div class="desk-actions">${button('Quote', 'quote-new', record.id, 'primary')}
                ${button('Edit', 'package-edit', record.id)}${button('Versions', 'compare', record.id)}</div></article>`;
        }).join('')}</div>` : '<p class="desk-empty">No matching packages. Create a package or start from a tour template.</p>';
    }

    function quoteCard(quote) {
        const current = latest(quote);
        return `<article class="desk-card"><span class="desk-chip">${escape(quote.status)}</span>
            <h2>${escape(current.customer)}</h2><p>${escape(current.package.title)}</p>
            <p class="desk-muted">${escape(money(current.total, current.currency))} · Rev. ${quote.versions.length}</p>
            ${quote.followup ? `<p class="desk-muted">Follow up ${escape(quote.followup)}</p>` : ''}
            <div class="desk-actions">${button('Open', 'quote-view', quote.id, 'primary')}
            ${button('Status', 'quote-status', quote.id)}</div></article>`;
    }

    function render() {
        root.querySelectorAll('[data-nav]').forEach(tab => {
            if (tab.dataset.nav === page) tab.setAttribute('aria-current', 'page');
            else tab.removeAttribute('aria-current');
        });
        if (page === 'packages') {
            content.innerHTML = hero('Holiday packages', 'Save itineraries, update costs and compare package versions.', button('New package', 'package-new', '', 'light')) +
                `<div class="desk-row desk-toolbar"><input type="search" id="desk-search" aria-label="Search packages" placeholder="Search packages" value="${escape(filter)}">
                   <select id="desk-destination-filter" aria-label="Filter by destination"><option value="">All destinations</option>${options(destinationNames(), destinationFilter)}</select></div>
                   <div id="desk-packages">${packageCards()}</div>`;
        } else if (page === 'quotes') {
            content.innerHTML = hero('Customer quotes', 'Open saved quotations or revise them with the latest package.', button('New quote', 'quote-pick', '', 'light')) +
                (data.quotes.length ? `<div class="desk-grid">${data.quotes.map(quoteCard).join('')}</div>` : '<p class="desk-empty">No quotes yet.</p>');
        } else if (page === 'pipeline') {
            content.innerHTML = hero('Customer pipeline', 'Track new leads, follow-ups and confirmed bookings.', button('New quote', 'quote-pick', '', 'light')) +
                `<div class="desk-grid">${statuses.map(status => {
                    const matching = data.quotes.filter(quote => quote.status === status)
                        .sort((a, b) => (a.followup || '9999').localeCompare(b.followup || '9999'));
                    return `<section class="desk-column"><h2>${status} · ${matching.length}</h2>${matching.map(quoteCard).join('') || '<p class="desk-muted">No records</p>'}</section>`;
                }).join('')}</div>`;
        } else if (page === 'destinations') {
            content.innerHTML = hero('Destinations', 'Choose a WebCMS destination or maintain a Travel Desk destination.', button('Add destination', 'destination-new', '', 'light')) +
                `<div class="desk-grid">${destinationNames().map(name => `<article class="desk-card"><h2>${escape(name)}</h2>
                ${data.destinations.includes(name) ? button('Rename', 'destination-edit', name) : '<p class="desk-muted">WebCMS destination</p>'}</article>`).join('')}</div>`;
        } else {
            content.innerHTML = hero('Tour templates', 'Start a reusable package with itinerary and inclusion defaults.', '') +
                `<div class="desk-grid">${Object.entries(templates).map(([name, template]) => `<article class="desk-card"><h2>${escape(name)}</h2><pre>${escape(template.itinerary)}</pre><div class="desk-actions">${button('Use template', 'template-use', name, 'primary')}</div></article>`).join('')}</div>`;
        }
    }

    function open(title, body) {
        panel.innerHTML = `<header class="desk-row desk-dialog-head"><h2 id="desk-dialog-title">${escape(title)}</h2>${button('Close', 'close')}</header>
            <div class="desk-dialog-content">${body}</div>`;
        if (!dialog.open) dialog.showModal();
    }

    function form(body, label) {
        return `<form class="desk-form">${body}<div class="wide desk-actions"><button class="desk-btn primary" type="submit">${escape(label)}</button></div>
            <p class="wide desk-error" role="alert" hidden></p></form>`;
    }

    function bindSave(handler, after) {
        const editor = panel.querySelector('form');
        const error = editor.querySelector('.desk-error');
        editor.addEventListener('submit', async event => {
            event.preventDefault();
            if (saving) return;
            saving = true;
            error.hidden = true;
            const submit = editor.querySelector('[type=submit]');
            submit.disabled = true;
            try {
                await handler(Object.fromEntries(new FormData(editor)));
                render();
                if (after) after();
                else dialog.close();
                flash('Saved in WebCMS');
            } catch (failure) {
                error.textContent = failure.message;
                error.hidden = false;
            } finally {
                saving = false;
                submit.disabled = false;
            }
        });
    }

    function destinationEditor(previous = '') {
        open(previous ? 'Rename destination' : 'Add destination', form(input('name', 'Destination name', previous, 'required maxlength="120"'), 'Save destination'));
        bindSave(async values => {
            const name = values.name.trim();
            if (!name) throw new Error('Enter a destination name.');
            if (name === previous) return;
            if (destinationNames().some(value => value.toLowerCase() === name.toLowerCase() && value !== previous)) {
                throw new Error('A destination with that name already exists.');
            }
            const next = {
                ...data,
                destinations: previous ? data.destinations.map(value => value === previous ? name : value) : [...data.destinations, name],
                packages: data.packages.map(record => previous && latest(record).destination === previous ? {
                    ...record, versions: [...record.versions, { ...latest(record), destination: name, savedAt: stamp() }],
                } : record),
            };
            await save(next);
            if (previous && destinationFilter === previous) destinationFilter = name;
        });
    }

    function packageEditor(record, type = 'Private tour', imported = {}) {
        const pack = record ? latest(record) : { type, currency: 'INR', margin: 0, ...templates[type], ...imported };
        const importControl = !record && fixedItineraries.length ? `<label class="wide">Start from a fixed itinerary
            <select id="desk-fixed"><option value="">Choose a WebCMS itinerary</option>
            ${fixedItineraries.map(item => `<option value="${escape(item.id)}">${escape(item.title)}</option>`).join('')}</select></label>` : '';
        open(record ? 'Edit package' : 'New package', form(
            importControl + input('title', fields.title, pack.title, 'required maxlength="180"') +
            select('destination', fields.destination, [...new Set([...destinationNames(), pack.destination].filter(Boolean))], pack.destination, 'Choose destination') +
            select('type', fields.type, Object.keys(templates), pack.type) + input('duration', fields.duration, pack.duration, 'required maxlength="80" placeholder="4 days / 3 nights"') +
            input('start', fields.start, pack.start, 'type="date"') + input('end', fields.end, pack.end, 'type="date"') +
            select('currency', fields.currency, currencies, pack.currency) +
            input('margin', fields.margin, pack.margin, 'type="number" required min="0" max="99" step="0.01"') +
            input('adult', fields.adult, pack.adult, 'type="number" required min="0" max="999999999" step="0.01"') +
            input('child', fields.child, pack.child, 'type="number" min="0" max="999999999" step="0.01"') +
            input('childPolicy', fields.childPolicy, pack.childPolicy, 'maxlength="180"') +
            textarea('hotels', fields.hotels, pack.hotels) + textarea('itinerary', fields.itinerary, pack.itinerary) +
            textarea('inclusions', fields.inclusions, pack.inclusions) + textarea('exclusions', fields.exclusions, pack.exclusions),
        'Save package version'));
        panel.querySelector('#desk-fixed')?.addEventListener('change', async event => {
            const control = event.currentTarget;
            if (!control.value) return;
            control.disabled = true;
            try {
                const source = await request(root.dataset.fixed.replace(/ID$/, encodeURIComponent(control.value)));
                if (control.isConnected && dialog.open) packageEditor(null, panel.querySelector('[name=type]').value, {
                    ...source, currency: source.currency || 'INR',
                });
            } catch (error) {
                flash(error.message);
            } finally {
                control.disabled = false;
            }
        });
        bindSave(async values => {
            if (values.start && values.end && values.start > values.end) throw new Error('End date must be on or after start date.');
            const version = { ...values, title: values.title.trim(), savedAt: stamp() };
            if (!version.title) throw new Error('Enter a package name.');
            const updated = record ? { ...record, versions: [...record.versions, version] } : { id: id(), versions: [version] };
            await save({ ...data, packages: record ? data.packages.map(item => item.id === record.id ? updated : item) : [updated, ...data.packages] });
        });
    }

    function compare(record) {
        const versions = record.versions.map((_, index) => `Version ${index + 1}`);
        if (versions.length === 1) {
            open('Package versions', '<p>Version 1 is saved. Save another revision to compare changes.</p>');
            return;
        }
        open('Compare package versions', `<div class="desk-form">
            ${select('left', 'Earlier version', versions, versions[versions.length - 2])}
            ${select('right', 'Compare with', versions, versions[versions.length - 1])}</div><div id="desk-comparison"></div>`);
        const comparison = panel.querySelector('#desk-comparison');
        const update = () => {
            const left = record.versions[panel.querySelector('[name=left]').selectedIndex];
            const right = record.versions[panel.querySelector('[name=right]').selectedIndex];
            comparison.innerHTML = Object.entries(fields).filter(([key]) => (left[key] ?? '') !== (right[key] ?? '')).map(([key, label]) =>
                `<div class="desk-compare"><strong class="wide">${escape(label)}</strong><pre>${escape(left[key] || '—')}</pre><pre>${escape(right[key] || '—')}</pre></div>`).join('') || '<p>No field changes in these versions.</p>';
        };
        panel.querySelectorAll('select').forEach(control => control.addEventListener('change', update));
        update();
    }

    function money(amount, currency) {
        return currency + ' ' + new Intl.NumberFormat(currency === 'INR' ? 'en-IN' : 'en', {
            minimumFractionDigits: 2, maximumFractionDigits: 2,
        }).format(amount);
    }

    function pricing(pack, values) {
        const factor = Number(values.rate) / (1 - Number(values.margin) / 100);
        const adult = Math.round(Number(pack.adult) * factor * 100);
        const child = Math.round(Number(pack.child || 0) * factor * 100);
        const total = adult * Number(values.adults) + child * Number(values.children);
        return { adultPrice: adult / 100, childPrice: child / 100, total: total / 100 };
    }

    function pickPackage() {
        open('Choose a package', data.packages.length ?
            data.packages.map(record => `<div class="desk-row desk-card"><strong>${escape(latest(record).title)}</strong>${button('Select', 'quote-new', record.id)}</div>`).join('') :
            `<p>Create a package before preparing a quote.</p>${button('New package', 'package-new', '', 'primary')}`);
    }

    function quoteEditor(record, existing) {
        const pack = latest(record);
        const prior = existing ? latest(existing) : {};
        const hotelOptions = lines(pack.hotels);
        const sameSource = prior.package?.currency === pack.currency;
        const currentCurrency = prior.currency || pack.currency;
        open(existing ? 'Revise quote from latest package' : 'New customer quote', form(
            `<p class="wide"><strong>${escape(pack.title)}</strong> · Package v${record.versions.length}</p>` +
            input('customer', 'Customer name', prior.customer, 'required maxlength="180"') +
            input('phone', 'WhatsApp with country code', prior.phone, 'type="tel" maxlength="30"') +
            input('start', 'Trip start', prior.start || pack.start, 'type="date"') +
            input('end', 'Trip end', prior.end || pack.end, 'type="date"') +
            input('adults', 'Adults', prior.adults ?? 2, 'type="number" required min="1" max="10000"') +
            input('children', 'Children', prior.children ?? 0, 'type="number" required min="0" max="10000"') +
            (hotelOptions.length ? select('hotel', 'Hotel option', hotelOptions, prior.hotel) : input('hotel', 'Hotel option', prior.hotel, 'maxlength="180"')) +
            select('currency', 'Quote currency', currencies, currentCurrency) +
            input('rate', `Exchange rate (1 ${pack.currency} in quote currency)`, currentCurrency === pack.currency ? 1 : sameSource ? prior.rate : '', 'type="number" required min="0.000001" max="1000000" step="any"') +
            input('margin', 'Gross margin (%)', pack.margin, 'type="number" required min="0" max="99" step="0.01"') +
            '<output class="wide" id="desk-live-price"></output>', 'Save quotation'));
        const editor = panel.querySelector('form');
        const rate = editor.elements.rate;
        const currency = editor.elements.currency;
        const update = () => {
            const sameCurrency = currency.value === pack.currency;
            rate.readOnly = sameCurrency;
            if (sameCurrency) rate.value = '1';
            const values = Object.fromEntries(new FormData(editor));
            const amounts = pricing(pack, values);
            panel.querySelector('#desk-live-price').textContent = rate.value && Number.isFinite(amounts.total)
                ? `Adult ${money(amounts.adultPrice, currency.value)} · Child ${money(amounts.childPrice, currency.value)} · Total ${money(amounts.total, currency.value)}`
                : 'Enter an exchange rate to calculate the quote.';
        };
        currency.addEventListener('change', () => {
            rate.value = currency.value === pack.currency ? '1' : '';
            update();
        });
        editor.addEventListener('input', update);
        update();
        let saved;
        bindSave(async values => {
            if (values.start && values.end && values.start > values.end) throw new Error('Trip end must be on or after trip start.');
            if (Number(values.children) && (pack.child ?? '') === '') throw new Error('Save a child base cost in the package first. Enter zero if children travel free.');
            const phone = values.phone.replace(/\D/g, '');
            if (values.phone && !/^[1-9]\d{6,14}$/.test(phone)) throw new Error('Enter a WhatsApp number with its country code.');
            const customer = values.customer.trim();
            if (!customer) throw new Error('Enter the customer name.');
            const amounts = pricing(pack, values);
            if (!Number.isSafeInteger(Math.round(amounts.total * 100))) throw new Error('The quotation total is too large.');
            const snapshot = { ...values, customer, phone, ...amounts, package: pack, packageVersion: record.versions.length, savedAt: stamp() };
            saved = existing ? { ...existing, versions: [...existing.versions, snapshot] }
                : { id: id(), packageId: record.id, status: 'Lead', followup: '', notes: '', versions: [snapshot] };
            await save({ ...data, quotes: existing ? data.quotes.map(item => item.id === existing.id ? saved : item) : [saved, ...data.quotes] });
        }, () => quoteView(saved));
    }

    function quotation(current, whatsapp) {
        const pack = current.package;
        const emphasized = value => whatsapp ? '*' + value + '*' : value;
        const sections = [
            whatsapp ? `Hi ${current.customer}, thank you for choosing Tourliz Holidays!\n\n${emphasized(pack.title)}` : `Tourliz Holidays · Quotation\nPrepared for ${current.customer}\n${pack.title}`,
            `${pack.destination} · ${pack.type} · ${pack.duration}`,
            `Trip dates: ${[current.start, current.end].filter(Boolean).join(' to ') || 'To be confirmed'}`,
            current.hotel ? `Hotel: ${current.hotel}` : '',
            `Adults: ${current.adults} × ${money(current.adultPrice, current.currency)}`,
            Number(current.children) ? `Children: ${current.children} × ${money(current.childPrice, current.currency)}` : '',
            Number(current.children) && pack.childPolicy ? `Child pricing: ${pack.childPolicy}` : '',
            emphasized(`Total: ${money(current.total, current.currency)}`),
            pack.itinerary ? `\n${emphasized('Itinerary')}\n${pack.itinerary}` : '',
            pack.inclusions ? `\n${emphasized('Included')}\n${lines(pack.inclusions).map(line => '• ' + line).join('\n')}` : '',
            pack.exclusions ? `\n${emphasized('Excluded')}\n${lines(pack.exclusions).map(line => '• ' + line).join('\n')}` : '',
            whatsapp ? '\nLet us know if you’d like to proceed or adjust any part of the trip.\nTourliz Holidays' : '',
        ];
        return sections.filter(Boolean).join('\n');
    }

    function quoteView(quote) {
        const record = data.packages.find(item => item.id === quote.packageId);
        const revisions = quote.versions.map((_, index) => `Revision ${index + 1}`);
        open('Customer quotation', `<div class="desk-form">${select('revision', 'Saved quotation', revisions, revisions[revisions.length - 1])}
            ${select('format', 'Format', ['Quotation summary', 'WhatsApp message'], 'Quotation summary')}</div>
            <div class="desk-actions desk-toolbar">${record ? button('Revise from latest package', 'quote-revise', quote.id) : ''}
            ${button('Copy', 'copy')}${button('Print summary', 'print')}
            <a class="desk-btn primary" id="desk-wa" target="_blank" rel="noopener noreferrer">Open WhatsApp</a></div>
            <pre id="desk-quote-text" tabindex="0"></pre>`);
        const update = () => {
            const current = quote.versions[panel.querySelector('[name=revision]').selectedIndex];
            const whatsapp = panel.querySelector('[name=format]').selectedIndex === 1;
            panel.querySelector('#desk-quote-text').textContent = quotation(current, whatsapp);
            panel.querySelector('#desk-wa').href = `https://wa.me/${current.phone}?text=${encodeURIComponent(quotation(current, true))}`;
        };
        panel.querySelectorAll('select').forEach(control => control.addEventListener('change', update));
        update();
    }

    function statusEditor(quote) {
        open('Update customer status', form(
            select('status', 'Status', statuses, quote.status) +
            input('followup', 'Follow-up date', quote.followup, 'type="date"') +
            textarea('notes', 'Internal notes', quote.notes), 'Save status'));
        bindSave(values => save({ ...data, quotes: data.quotes.map(item => item.id === quote.id ? { ...item, ...values } : item) }));
    }

    root.addEventListener('click', async event => {
        const target = event.target.closest('button[data-nav], button[data-action]');
        if (!target || !data || saving) return;
        if (target.dataset.nav) {
            page = target.dataset.nav;
            render();
            return;
        }
        const key = target.dataset.key;
        const record = data.packages.find(item => item.id === key);
        const quote = data.quotes.find(item => item.id === key);
        switch (target.dataset.action) {
            case 'close': dialog.close(); break;
            case 'package-new': packageEditor(); break;
            case 'package-edit': packageEditor(record); break;
            case 'template-use': packageEditor(null, key); break;
            case 'compare': compare(record); break;
            case 'destination-new': destinationEditor(); break;
            case 'destination-edit': destinationEditor(key); break;
            case 'quote-new': quoteEditor(record); break;
            case 'quote-pick': pickPackage(); break;
            case 'quote-revise': quoteEditor(data.packages.find(item => item.id === quote.packageId), quote); break;
            case 'quote-view': quoteView(quote); break;
            case 'quote-status': statusEditor(quote); break;
            case 'print':
                panel.querySelector('[name=format]').selectedIndex = 0;
                panel.querySelector('[name=format]').dispatchEvent(new Event('change'));
                window.print();
                break;
            case 'copy':
                try {
                    await navigator.clipboard.writeText(panel.querySelector('#desk-quote-text').textContent);
                    flash('Copied');
                } catch {
                    const range = document.createRange();
                    range.selectNodeContents(panel.querySelector('#desk-quote-text'));
                    const selection = window.getSelection();
                    selection.removeAllRanges();
                    selection.addRange(range);
                    flash('Text selected. Use your device’s Copy command.');
                }
                break;
        }
    });

    dialog.addEventListener('cancel', event => { if (saving) event.preventDefault(); });
    content.addEventListener('input', event => {
        if (event.target.id === 'desk-search') filter = event.target.value;
        else if (event.target.id === 'desk-destination-filter') destinationFilter = event.target.value;
        else return;
        content.querySelector('#desk-packages').innerHTML = packageCards();
    });

    request(root.dataset.api).then(result => {
        ({ data, revision, destinations: cmsDestinations, fixed: fixedItineraries } = result);
        render();
    }).catch(error => {
        content.textContent = error.message;
    });
})();
