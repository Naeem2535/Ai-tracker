(function () {
    var STORAGE_KEY = 'ai_track_visitor_id';
    var pageEnterTime = Date.now();

    function getConfig() {
        if (window.TRACKING_CONFIG) return window.TRACKING_CONFIG;
        var script = document.currentScript || (function () {
            var scripts = document.getElementsByTagName('script');
            for (var i = scripts.length - 1; i >= 0; i--) {
                if (scripts[i].src && scripts[i].src.indexOf('tracker') !== -1) return scripts[i];
            }
            return null;
        })();
        if (!script || !script.src) return {};
        var url = new URL(script.src);
        var key = url.searchParams.get('key');
        var origin = url.origin;
        return {
            track_url: origin + '/api/track',
            api_key: key,
            visitor_id: null
        };
    }

    function getVisitorId() {
        var config = getConfig();
        if (config.visitor_id) return config.visitor_id;
        try {
            var id = localStorage.getItem(STORAGE_KEY);
            if (!id) {
                id = 'v_' + Math.random().toString(36).slice(2) + '_' + Date.now().toString(36);
                localStorage.setItem(STORAGE_KEY, id);
            }
            return id;
        } catch (e) {
            return 'v_anon_' + Date.now();
        }
    }

    function getUtmParams() {
        var params = {};
        var q = (window.location.search || '').replace(/^\?/, '').split('&');
        ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(function (key) {
            q.forEach(function (pair) {
                var p = pair.split('=');
                if (p[0] === key && p[1]) params[key] = decodeURIComponent(p[1].replace(/\+/g, ' '));
            });
        });
        return params;
    }

    function send(data) {
        var config = getConfig();
        var url = config.track_url || '/api/track';
        var body = {
            visitor_uuid: getVisitorId(),
            type: data.type,
            value: data.value,
            url: data.url || window.location.href,
            page_title: data.page_title || document.title,
            referrer: data.referrer !== undefined ? data.referrer : document.referrer,
            time_spent_seconds: data.time_spent_seconds
        };
        if (data.lead_name) body.lead_name = data.lead_name;
        if (data.lead_email) body.lead_email = data.lead_email;
        if (data.lead_phone) body.lead_phone = data.lead_phone;
        if (config.api_key) body.api_key = config.api_key;
        var utm = getUtmParams();
        if (data.utm_source !== undefined) body.utm_source = data.utm_source;
        else if (utm.utm_source) body.utm_source = utm.utm_source;
        if (data.utm_medium !== undefined) body.utm_medium = data.utm_medium;
        else if (utm.utm_medium) body.utm_medium = utm.utm_medium;
        if (data.utm_campaign !== undefined) body.utm_campaign = data.utm_campaign;
        else if (utm.utm_campaign) body.utm_campaign = utm.utm_campaign;
        if (data.utm_term !== undefined) body.utm_term = data.utm_term;
        else if (utm.utm_term) body.utm_term = utm.utm_term;
        if (data.utm_content !== undefined) body.utm_content = data.utm_content;
        else if (utm.utm_content) body.utm_content = utm.utm_content;

        var opts = {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        };
        var token = document.querySelector('meta[name="csrf-token"]');
        if (token && !config.api_key) opts.headers['X-CSRF-TOKEN'] = token.content;

        if (navigator.sendBeacon && (data.type === 'page_leave' || data.type === 'page_view')) {
            try {
                navigator.sendBeacon(url, new Blob([JSON.stringify(body)], { type: 'application/json' }));
                return;
            } catch (e) {}
        }
        fetch(url, opts).catch(function () {});
    }

    // Page view
    send({
        type: 'page_view',
        url: window.location.href,
        page_title: document.title,
        referrer: document.referrer
    });

    // Page leave + time on page
    function recordLeave() {
        var spent = Math.round((Date.now() - pageEnterTime) / 1000);
        send({
            type: 'page_leave',
            url: window.location.href,
            page_title: document.title,
            time_spent_seconds: spent
        });
    }
    window.addEventListener('beforeunload', recordLeave);
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'hidden') recordLeave();
    });

    // Clicks (interest)
    document.addEventListener('click', function (e) {
        var el = e.target.closest('a, button, [data-track-click]');
        if (!el) return;
        var value = el.getAttribute('data-track-click') || el.getAttribute('data-value') || el.textContent.trim().slice(0, 200) || el.href || 'click';
        send({ type: 'click', value: value });
    }, true);

    // Search (any search input or .track-search)
    function trackSearchInput(input) {
        var last = '';
        input.addEventListener('blur', function () {
            var v = (this.value || '').trim();
            if (v.length > 1 && v !== last) {
                last = v;
                send({ type: 'search', value: v });
            }
        });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && this.value.trim().length > 1) {
                last = this.value.trim();
                send({ type: 'search', value: last });
            }
        });
    }
    document.querySelectorAll('input[type="search"], input[name="q"], input[name="search"], .track-search').forEach(trackSearchInput);

    // Form submit: email/name/phone auto lead fill (kisi bhi form par)
    function getField(form, keys) {
        for (var i = 0; i < keys.length; i++) {
            var el = form.querySelector('[name="' + keys[i] + '"], [id="' + keys[i] + '"], [data-track-field="' + keys[i] + '"]');
            if (el && el.value && el.value.trim()) return el.value.trim();
        }
        return '';
    }
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || form.tagName !== 'FORM') return;
        var name = getField(form, ['name', 'fullname', 'full_name', 'your_name', 'contact_name']);
        var email = getField(form, ['email', 'e-mail', 'email_address', 'your_email', 'contact_email']);
        var phone = getField(form, ['phone', 'tel', 'mobile', 'contact_phone', 'phone_number']);
        if (name || email || phone) {
            send({
                type: 'form_submit',
                url: window.location.href,
                page_title: document.title,
                lead_name: name || undefined,
                lead_email: email || undefined,
                lead_phone: phone || undefined
            });
        }
    }, true);
})();
