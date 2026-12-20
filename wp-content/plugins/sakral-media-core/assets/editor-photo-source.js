(function (wp) {
	'use strict';

	wp.domReady(function () {
		function syncPhotoSource(event) {
			if (!event.target || event.target.id !== 'sakral_media_photo_source') {
				return;
			}

			var editor = wp.data.select('core/editor');
			var actions = wp.data.dispatch('core/editor');
			if (!editor || !actions || !actions.editPost) {
				return;
			}

			var meta = editor.getEditedPostAttribute('meta') || {};
			if (meta._sakral_media_photo_source === event.target.value) {
				return;
			}

			actions.editPost({
				meta: Object.assign({}, meta, { _sakral_media_photo_source: event.target.value })
			});
		}

		// Kotak meta klasik pada editor blok berada di luar kanvas editor.
		document.addEventListener('input', syncPhotoSource, true);
		document.addEventListener('change', syncPhotoSource, true);
	});
})(window.wp);
