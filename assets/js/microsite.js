/* ── Stride & Glide microsite JS ── */
(function(){
	'use strict';

	// Number tickers (stats dashboard)
	const tickers = document.querySelectorAll('.sg-stat__number[data-target]');
	tickers.forEach(function(el){
		var target = +el.getAttribute('data-target');
		var current = 0;
		var duration = 1400;
		var start = performance.now();
		function tick(now){
			var elapsed = now - start;
			var p = Math.min(elapsed / duration, 1);
			// ease out quad
			var ease = 1 - (1 - p) * (1 - p);
			el.textContent = Math.round(ease * target);
			if (p < 1) requestAnimationFrame(tick);
		}
		requestAnimationFrame(tick);
	});

	// Card spotlight follows mouse (magicui magic-card)
	document.querySelectorAll('.sg-card').forEach(function(card){
		card.addEventListener('mousemove', function(e){
			var rect = card.getBoundingClientRect();
			card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
			card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
		});
	});

	// Navbar mobile toggle
	var toggle = document.querySelector('.sg-navbar__toggle');
	var menu = document.querySelector('.sg-navbar__menu');
	if (toggle && menu){
		toggle.addEventListener('click', function(){
			var open = menu.classList.toggle('sg-hidden');
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			menu.style.display = open ? 'none' : 'flex';
		});
	}

	// Interactive skating & running route map (Leaflet)
	var mapEl = document.getElementById('sg-map');
	if (mapEl && window.L) {
		var config = window['stride-glide'] || {};
		var tiles = config.mapTiles || 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
		var map = L.map('sg-map', { scrollWheelZoom: false }).setView([51.455, 0.09], 12);
		L.tileLayer(tiles, {
			attribution: '&copy; OpenStreetMap contributors',
			maxZoom: 19
		}).addTo(map);
		var routes = [
			[51.448, 0.042, 'Bexleyheath Park Loop', '3.2 km • Skating • Easy'],
			[51.462, 0.071, 'Danson Park', '2.1 km • Running • Easy'],
			[51.445, 0.219, 'Dartford Riverside Trail', '4.6 km • Running • Moderate']
		];
		routes.forEach(function (r) {
			L.marker([r[0], r[1]]).addTo(map).bindPopup('<b>' + r[2] + '</b><br>' + r[3]);
		});
	}
})();
