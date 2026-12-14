/* Stride & Glide — editor-side block registration (dynamic blocks, server-rendered). */
(function () {
	'use strict';
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var el = wp.element.createElement;

	function placeholder(title, note) {
		return el(
			'div',
			useBlockProps({ style: { border: '1px dashed #0891b2', padding: '16px', borderRadius: '8px' } }),
			el('p', { style: { fontWeight: 700, margin: 0 } }, title),
			el('p', { style: { margin: '4px 0 0', color: '#666' } }, note)
		);
	}

	function simple(title, slug, dashicon, note) {
		registerBlockType('stride_glide/' + slug, {
			title: title,
			icon: dashicon,
			category: 'widgets',
			edit: function () { return placeholder(title, note); },
			save: function () { return null; }
		});
	}

	registerBlockType('stride_glide/hero-video', {
		title: 'Hero Video',
		icon: 'format-video',
		category: 'widgets',
		attributes: {
			videoUrl: { type: 'string', default: '' },
			title: { type: 'string', default: '' },
			subtitle: { type: 'string', default: '' }
		},
		edit: function (props) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Hero Video settings', initialOpen: true },
						el(TextControl, { label: 'Video URL (mp4)', value: a.videoUrl, onChange: function (v) { set({ videoUrl: v }); } }),
						el(TextControl, { label: 'Title', value: a.title, onChange: function (v) { set({ title: v }); } }),
						el(TextControl, { label: 'Subtitle', value: a.subtitle, onChange: function (v) { set({ subtitle: v }); } })
					)
				),
				el(
					'div',
					useBlockProps({ style: { background: '#141311', color: '#fff', padding: '32px', borderRadius: '8px' } }),
					el('h3', { style: { color: '#fff', margin: 0 } }, a.title || 'Skate. Run. Explore.'),
					el('p', { style: { margin: '8px 0 0', opacity: 0.85 } }, a.subtitle || 'Hero video settings are in the sidebar (gear icon).')
				)
			);
		},
		save: function () { return null; }
	});

	simple('Moving Marquee', 'moving-marquee', 'images', 'Infinite scrolling skater & runner photos. Preview shows on the published page.');
	simple('Stats Dashboard', 'stats-dashboard', 'chart-bar', 'Animated numbers and stats. Preview shows on the published page.');
	simple('Route Map', 'route-map', 'location', 'Interactive skating & running route map. Preview shows on the published page.');
	simple('Cartoon Illustrations', 'cartoon-illustrations', 'smiley', 'Route illustrations. Preview shows on the published page.');
	simple('Join CTA', 'join-cta', 'heart', 'Plan a route call-to-action (menu Join link target). Preview shows on the published page.');
})();
