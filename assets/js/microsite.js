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
})();
