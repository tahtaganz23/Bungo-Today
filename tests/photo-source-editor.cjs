// Uji sinkronisasi input editor tanpa menjalankan WordPress.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const listeners = {};
let meta = { other_field: 'tetap ada' };
let updates = 0;
const wp = {
	domReady: callback => callback(),
	data: {
		select: () => ({ getEditedPostAttribute: () => meta }),
		dispatch: () => ({ editPost: update => { meta = update.meta; updates++; } })
	}
};
const document = { addEventListener: (name, callback) => { listeners[name] = callback; } };
const script = fs.readFileSync(path.join(__dirname, '../wp-content/plugins/sakral-media-core/assets/editor-photo-source.js'), 'utf8');
vm.runInNewContext(script, { window: { wp }, document });
listeners.input({ target: { id: 'sakral_media_photo_source', value: 'Dokumentasi Redaksi' } });
assert.equal(meta._sakral_media_photo_source, 'Dokumentasi Redaksi');
assert.equal(meta.other_field, 'tetap ada');
listeners.change({ target: { id: 'sakral_media_photo_source', value: 'Dokumentasi Redaksi' } });
assert.equal(updates, 1);
listeners.input({ target: { id: 'sakral_media_photo_source', value: '' } });
assert.equal(meta._sakral_media_photo_source, '');
console.log('Uji sinkronisasi editor lolos.');
