(function () {
	'use strict';
	var d = document, de = d.documentElement;
	de.classList.add('js');
	var $ = function (s, c) { return (c || d).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); };

	/* Mobile menu */
	var burger = $('#fc-burger'), nav = $('#fc-nav');
	if (burger && nav) {
		burger.addEventListener('click', function () {
			var o = nav.classList.toggle('is-open');
			burger.setAttribute('aria-expanded', o);
		});
	}
	/* Submenu toggles */
	$$('.fc-sub-toggle').forEach(function (b) {
		b.addEventListener('click', function () {
			var li = b.closest('li'), o = li.classList.toggle('is-open');
			b.setAttribute('aria-expanded', o);
		});
	});
	/* Search popover */
	var st = $('#fc-search-toggle'), sp = $('#fc-search-pop');
	if (st && sp) {
		st.addEventListener('click', function () {
			var o = sp.classList.toggle('is-open');
			st.setAttribute('aria-expanded', o);
			if (o) { $('input', sp).focus(); }
		});
	}
	d.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		if (sp && sp.classList.contains('is-open')) { sp.classList.remove('is-open'); st.setAttribute('aria-expanded', 'false'); st.focus(); }
		$$('.fc-menu li.is-open').forEach(function (li) { li.classList.remove('is-open'); $('.fc-sub-toggle', li).setAttribute('aria-expanded', 'false'); });
	});
	d.addEventListener('click', function (e) {
		if (!e.target.closest('.fc-menu li.menu-item-has-children')) {
			$$('.fc-menu li.is-open').forEach(function (li) { li.classList.remove('is-open'); });
		}
	});
	/* Auto-submit filters */
	$$('select[data-autosubmit]').forEach(function (s) { s.addEventListener('change', function () { s.form.submit(); }); });

	/* Scroll reveal */
	var rv = $$('.fc-reveal');
	if ('IntersectionObserver' in window && rv.length) {
		var io = new IntersectionObserver(function (en) {
			en.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('is-in'); io.unobserve(x.target); } });
		}, { threshold: 0.12 });
		rv.forEach(function (el, i) { el.style.setProperty('--d', ((i % 3) * 0.08) + 's'); io.observe(el); });
	} else { rv.forEach(function (el) { el.classList.add('is-in'); }); }

	/* Tabs scrollspy */
	var tabs = $$('.fc-tabs a');
	if (tabs.length && 'IntersectionObserver' in window) {
		var map = {};
		tabs.forEach(function (a) { var s = $(a.getAttribute('href')); if (s) { map[s.id] = a; } });
		var spy = new IntersectionObserver(function (en) {
			en.forEach(function (x) {
				if (x.isIntersecting && map[x.target.id]) {
					tabs.forEach(function (a) { a.classList.remove('is-active'); a.removeAttribute('aria-current'); });
					map[x.target.id].classList.add('is-active'); map[x.target.id].setAttribute('aria-current', 'true');
				}
			});
		}, { rootMargin: '-30% 0px -60% 0px' });
		Object.keys(map).forEach(function (id) { spy.observe(d.getElementById(id)); });
		tabs[0].classList.add('is-active');
	}

	/* Forms */
	var T = (window.FC && FC.i18n) || { required: 'Required', email: 'Invalid email', failed: 'Failed' };
	function setErr(input, msg) {
		var f = input.closest('.fc-field'), p = f && $('.fc-err', f);
		if (!f) { return; }
		f.classList.toggle('has-error', !!msg);
		input.setAttribute('aria-invalid', msg ? 'true' : 'false');
		if (p) { p.textContent = msg || ''; }
	}
	function check(input) {
		var v = input.value.trim(), m = '';
		if (input.hasAttribute('data-required') && !v) { m = T.required; }
		else if (v && input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { m = T.email; }
		setErr(input, m);
		return !m;
	}
	function validate(scope) {
		var ok = true, first = null;
		$$('input,textarea', scope).forEach(function (i) {
			if (i.name === 'website' || i.type === 'hidden') { return; }
			if (!check(i)) { ok = false; first = first || i; }
		});
		if (first) { first.focus(); }
		return ok;
	}
	$$('[data-fc-form]').forEach(function (form) {
		var status = $('.fc-status', form), submit = $('button[type=submit]', form);
		var steps = $$('.fc-step', form), cur = 0;
		form.addEventListener('blur', function (e) { if (e.target.matches && e.target.matches('input,textarea') && e.target.name !== 'website') { check(e.target); } }, true);
		function show(n) {
			cur = n;
			steps.forEach(function (s, i) { s.classList.toggle('is-active', i === n); });
			$$('.fc-progress span', form).forEach(function (b, i) { b.classList.toggle('is-done', i <= n); });
			var l = $('[data-step-label]', form), nm = $('[data-step-name]', form);
			if (l) { l.textContent = 'Langkah ' + (n + 1) + ' dari ' + steps.length; }
			if (nm) { nm.textContent = steps[n].getAttribute('data-name'); }
			$('[data-prev]', form).hidden = n === 0;
			$('[data-next]', form).hidden = n === steps.length - 1;
			$('[data-submit]', form).hidden = n !== steps.length - 1;
		}
		if (steps.length) {
			show(0);
			$('[data-next]', form).addEventListener('click', function () { if (validate(steps[cur])) { show(cur + 1); } });
			$('[data-prev]', form).addEventListener('click', function () { show(cur - 1); });
		}
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (steps.length) {
				for (var i = 0; i < steps.length; i++) { if (!validate(steps[i])) { show(i); return; } }
			} else if (!validate(form)) { return; }
			status.className = 'fc-status'; status.textContent = '';
			submit.disabled = true; submit.classList.add('is-loading');
			var body = new FormData(form); body.append('nonce', FC.nonce);
			fetch(FC.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (j) {
					if (j && j.success) {
						status.className = 'fc-status is-ok'; status.textContent = j.data.message;
						form.reset(); if (steps.length) { show(0); }
					} else {
						var data = (j && j.data) || {};
						status.className = 'fc-status is-bad'; status.textContent = data.message || T.failed;
						if (data.errors) {
							Object.keys(data.errors).forEach(function (k) {
								var i = form.elements[k]; if (i) { setErr(i, data.errors[k]); }
							});
						}
					}
				})
				.catch(function () { status.className = 'fc-status is-bad'; status.textContent = T.failed; })
				.then(function () { submit.disabled = false; submit.classList.remove('is-loading'); });
		});
	});
})();
