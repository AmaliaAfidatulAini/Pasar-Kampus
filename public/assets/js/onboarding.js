(function () {
	'use strict';

	var TOTAL_STEPS = 5;
	var DATA = JSON.parse(document.getElementById('onbData').textContent);
	var CAMPUSES = DATA.campuses;
	var WILAYAH_SRC = DATA.wilayah;
	var KOTA_MALANG = '3573';

	var card = document.getElementById('onbCard');
	var form = document.getElementById('onbForm');
	var steps = Array.prototype.slice.call(document.querySelectorAll('[data-step]'));
	var progress = document.querySelector('.progress');
	var progressFill = document.getElementById('progressFill');
	var stepNow = document.getElementById('stepNow');
	var btnPrev = document.getElementById('btnPrev');
	var btnNext = document.getElementById('btnNext');
	var btnFinish = document.getElementById('btnFinish');

	var fullName = document.getElementById('fullName');
	var phoneInput = document.getElementById('phone');
	var studentNumber = document.getElementById('studentNumber');
	var prefGrid = document.getElementById('prefGrid');

	var districtStatus = document.getElementById('districtStatus');

	var locLat = document.getElementById('locLat');
	var locLng = document.getElementById('locLng');
	var locArea = document.getElementById('locArea');
	var locHint = document.getElementById('locHint');
	var locClear = document.getElementById('locClear');

	var current = 1;
	var errors = new Map();
	var map = null;
	var marker = null;

	/* Errors */
	function clearError(control) {
		var message = errors.get(control);
		if (message) {
			message.remove();
			errors.delete(control);
		}
		control.classList.remove('is-invalid');
	}

	function showError(control, text) {
		var message = errors.get(control);
		if (!message) {
			message = document.createElement('div');
			message.className = 'invalid-feedback d-block';
			control.insertAdjacentElement('afterend', message);
			errors.set(control, message);
		}
		message.textContent = text;
		control.classList.add('is-invalid');
	}

	var createCombobox = window.pkCombobox;

	var campusInput = document.getElementById('campusInput');
	var campusBox = createCombobox(
		campusInput,
		document.getElementById('campusList'),
		document.getElementById('campusValue'),
		'Tidak ada kampus yang cocok.',
		{ onSelect: clearError }
	);
	campusBox.setItems(CAMPUSES);

	var districtInput = document.getElementById('districtInput');
	var districtBox = createCombobox(
		districtInput,
		document.getElementById('districtList'),
		document.getElementById('districtValue'),
		'Tidak ada kecamatan yang cocok.',
		{ onSelect: clearError }
	);

	var subdistrictInput = document.getElementById('subdistrictInput');
	var subdistrictBox = createCombobox(
		subdistrictInput,
		document.getElementById('subdistrictList'),
		document.getElementById('subdistrictValue'),
		'Tidak ada kelurahan yang cocok.',
		{ onSelect: clearError }
	);

	/* Domisili data: daftar-wilayah-indonesia, locked to Kota Malang, Jawa Timur. */
	var wilayahPromise = null;
	var kecamatanByNama = {};

	function loadWilayah() {
		if (!wilayahPromise) {
			wilayahPromise = import(WILAYAH_SRC);
		}
		return wilayahPromise;
	}

	function initWilayah(wilayah) {
		wilayah.kecamatan(KOTA_MALANG).forEach(function (kecamatan) {
			kecamatanByNama[kecamatan.nama] = kecamatan.kode;
		});

		districtBox.setItems(Object.keys(kecamatanByNama).sort());
		districtInput.disabled = false;
		districtInput.placeholder = 'Cari kecamatan';
	}

	districtInput.addEventListener('combobox:select', function (event) {
		var kode = kecamatanByNama[event.detail];
		var kelurahan = kode ? loadWilayah().then(function (wilayah) {
			return wilayah.desa(kode).map(function (desa) {
				return desa.nama;
			}).sort();
		}) : Promise.resolve([]);

		subdistrictBox.clear();
		subdistrictInput.disabled = true;
		subdistrictInput.placeholder = 'Memuat kelurahan';

		kelurahan.then(function (names) {
			if (districtBox.selected() !== event.detail) {
				return;
			}
			subdistrictBox.setItems(names);
			subdistrictInput.disabled = names.length === 0;
			subdistrictInput.placeholder = names.length === 0 ? 'Pilih kecamatan dulu' : 'Cari kelurahan';
		});
	});

	loadWilayah().then(initWilayah).catch(function (error) {
		console.error(error);
		districtStatus.hidden = false;
		districtStatus.textContent = 'Data wilayah gagal dimuat. Muat ulang halaman untuk mencoba lagi.';
		districtInput.placeholder = 'Wilayah tidak tersedia';
	});

	/* Step navigation */
	function scrollToCard() {
		if (!card.scrollIntoView) {
			return;
		}
		var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		card.scrollIntoView({ block: 'start', behavior: reduce ? 'auto' : 'smooth' });
	}

	function goTo(step) {
		current = Math.min(TOTAL_STEPS, Math.max(1, step));
		steps.forEach(function (section) {
			section.hidden = Number(section.dataset.step) !== current;
			section.classList.remove('pk-onb-enter');
		});

		var active = steps[current - 1];
		// Reading offsetWidth restarts the animation when the same class returns.
		void active.offsetWidth;
		active.classList.add('pk-onb-enter');
		stepNow.textContent = String(current);
		progressFill.style.width = (current / TOTAL_STEPS * 100) + '%';
		progress.setAttribute('aria-valuenow', String(current));
		btnPrev.hidden = current === 1;
		btnNext.hidden = current === TOTAL_STEPS;
		btnFinish.hidden = current !== TOTAL_STEPS;

		var heading = steps[current - 1].querySelector('h1');
		if (heading) {
			heading.focus();
		}

		if (current === TOTAL_STEPS && map) {
			map.invalidateSize();
			highlightDomisili();
		}

		scrollToCard();
	}

	function validateStep(step) {
		if (step === 1) {
			if (fullName.value.trim().length < 2) {
				showError(fullName, 'Nama minimal 2 karakter.');
				fullName.focus();
				return false;
			}
			if (!/^(\+62|62|0)8[1-9][0-9]{6,11}$/.test(phoneInput.value.trim())) {
				showError(phoneInput, 'Nomor telepon tidak valid. Contoh: 081234567890.');
				phoneInput.focus();
				return false;
			}
			return true;
		}

		if (step === 2) {
			if (campusBox.selected() === '') {
				showError(campusInput, 'Pilih kampus dari daftar.');
				campusInput.focus();
				return false;
			}
			if (!/^[0-9]{6,20}$/.test(studentNumber.value.trim())) {
				showError(studentNumber, 'NIM harus 6-20 digit angka.');
				studentNumber.focus();
				return false;
			}
			return true;
		}

		if (step === 3) {
			if (districtBox.selected() === '') {
				showError(districtInput, 'Pilih kecamatan.');
				districtInput.focus();
				return false;
			}
			if (subdistrictBox.selected() === '') {
				showError(subdistrictInput, 'Pilih kelurahan.');
				subdistrictInput.focus();
				return false;
			}
			return true;
		}

		if (step === 4) {
			if (document.querySelectorAll('input[name="preferences[]"]:checked').length === 0) {
				showError(prefGrid, 'Pilih minimal satu kategori.');
				prefGrid.querySelector('input').focus();
				return false;
			}
			return true;
		}

		return true;
	}

	function finish() {
		form.submit();
	}

	/* Error clearing */
	function clearFor(target) {
		if (target && target.name === 'preferences[]') {
			clearError(prefGrid);
			return;
		}
		if (target && target.classList) {
			clearError(target);
		}
	}

	form.addEventListener('input', function (event) { clearFor(event.target); });
	form.addEventListener('change', function (event) { clearFor(event.target); });

	/* Navigation */
	btnNext.addEventListener('click', function () {
		if (validateStep(current)) {
			goTo(current + 1);
		}
	});

	btnPrev.addEventListener('click', function () {
		goTo(current - 1);
	});

	btnFinish.addEventListener('click', function () {
		if (validateStep(TOTAL_STEPS)) {
			finish();
		}
	});

	/* Drop the class when the fade ends: a finished animation still leaves the
	   section with an identity transform, and a transform is a containing
	   block for anything fixed inside it. */
	document.addEventListener('animationend', function (event) {
		if (event.target.classList && event.target.classList.contains('pk-onb-enter')) {
			event.target.classList.remove('pk-onb-enter');
		}
	});

	/* Leaflet map. Same shape as the meeting-point map on /riwayat/detail:
	   the area polygon comes from Nominatim (polygon_geojson), drawn amber,
	   and the view is fitted to it. */
	var AREA_STYLE = { color: '#f59e0b', weight: 2, fillColor: '#f59e0b', fillOpacity: 0.15 };
	var areaLayer = null;
	var areaData = null;
	var areaLabel = '';
	var areaQuery = '';
	var areaRequest = null;
	var confirming = false;
	var swal = window.Swal ? window.Swal.mixin({
		heightAuto: false,
		confirmButtonColor: '#1D356D',
		cancelButtonColor: '#64748B',
		cancelButtonText: 'Batal',
		reverseButtons: true,
		focusCancel: true
	}) : null;

	function inRing(lng, lat, ring) {
		var inside = false;
		for (var i = 0, j = ring.length - 1; i < ring.length; j = i++) {
			var xi = ring[i][0];
			var yi = ring[i][1];
			var xj = ring[j][0];
			var yj = ring[j][1];
			if ((yi > lat) !== (yj > lat) && lng < ((xj - xi) * (lat - yi)) / (yj - yi) + xi) {
				inside = !inside;
			}
		}
		return inside;
	}

	function inPolygon(lng, lat, rings) {
		if (!Array.isArray(rings) || rings.length === 0 || !inRing(lng, lat, rings[0])) {
			return false;
		}
		return !rings.slice(1).some(function (hole) {
			return inRing(lng, lat, hole);
		});
	}

	function isInsideArea(lat, lng) {
		if (!areaData) {
			return true;
		}
		if (areaData.geojson) {
			var polygons = areaData.geojson.type === 'Polygon'
				? [areaData.geojson.coordinates]
				: areaData.geojson.coordinates;
			return polygons.some(function (rings) {
				return inPolygon(lng, lat, rings);
			});
		}
		if (Array.isArray(areaData.bounds) && areaData.bounds.length === 2) {
			return lat >= areaData.bounds[0][0] && lat <= areaData.bounds[1][0]
				&& lng >= areaData.bounds[0][1] && lng <= areaData.bounds[1][1];
		}
		return true;
	}

	function confirmOutside() {
		var text = 'Titik yang kamu set berada di luar area daerah kamu. Yakin untuk melanjutkan?';
		if (!swal) {
			return Promise.resolve(window.confirm(text));
		}
		return swal.fire({
			icon: 'warning',
			title: 'Titik di luar area',
			text: text,
			showCancelButton: true,
			confirmButtonText: 'Ya, lanjutkan',
			cancelButtonText: 'Batal'
		}).then(function (result) {
			return result.isConfirmed;
		});
	}

	/* The server proxy passes polygon_threshold=0.0005 and returns the payload
	   in the shape drawArea() consumes: {lat, lng, label, bounds, geojson}. */
	function loadArea() {
		return fetch(DATA.geocode + '?area=1&q=' + encodeURIComponent(areaQuery), {
			headers: { 'Accept': 'application/json' }
		}).then(function (response) {
			if (!response.ok) {
				throw new Error('HTTP ' + response.status);
			}
			return response.json();
		}).then(function (data) {
			if (!data || data.lat === undefined || data.lng === undefined) {
				throw new Error('empty');
			}
			return data;
		});
	}

	function drawArea(data) {
		areaData = { geojson: data.geojson || null, bounds: data.bounds || null };
		areaLabel = data.label || '';

		if (areaLayer) {
			map.removeLayer(areaLayer);
			areaLayer = null;
		}

		if (data.geojson) {
			areaLayer = L.geoJSON(data.geojson, { style: AREA_STYLE, interactive: false }).addTo(map);
		} else if (Array.isArray(data.bounds) && data.bounds.length === 2) {
			areaLayer = L.rectangle(data.bounds, Object.assign({ interactive: false }, AREA_STYLE)).addTo(map);
		}

		if (areaLayer) {
			map.fitBounds(areaLayer.getBounds(), { padding: [16, 16], maxZoom: 16 });
		} else {
			map.setView([data.lat, data.lng], 14);
		}

		locArea.hidden = areaLabel === '';
		locArea.textContent = areaLabel === '' ? '' : 'Area: ' + areaLabel;
	}

	function areaHint() {
		return areaLabel === ''
			? 'Belum ada titik. Klik peta untuk menandai.'
			: 'Klik peta untuk menandai titik di dalam area.';
	}

	function highlightDomisili() {
		if (!map) {
			return;
		}

		var kecamatan = districtBox.selected();
		var kelurahan = subdistrictBox.selected();
		var parts = [];

		if (kelurahan !== '') {
			parts.push(kelurahan);
		}
		if (kecamatan !== '') {
			parts.push(kecamatan);
		}

		if (parts.length === 0) {
			return;
		}

		parts.push('Malang', 'Jawa Timur', 'Indonesia');
		areaQuery = parts.join(', ');

		locHint.textContent = 'Memuat area...';
		areaRequest = loadArea().then(function (data) {
			drawArea(data);
			if (marker) {
				locHint.textContent = 'Titik: ' + Number(locLat.value).toFixed(5) + ', ' + Number(locLng.value).toFixed(5);
			} else {
				locHint.textContent = areaHint();
			}
		}).catch(function (error) {
			console.error(error);
			areaLabel = '';
			areaData = null;
			locArea.hidden = true;
			locHint.textContent = 'Area tidak ditemukan. Langkah ini boleh dilewati.';
		});
	}

	function applyPoint(lat, lng) {
		if (!marker) {
			marker = L.marker([lat, lng], { draggable: true }).addTo(map);
			marker.on('dragend', function () {
				var position = marker.getLatLng();
				setPoint(position.lat, position.lng);
			});
		} else {
			marker.setLatLng([lat, lng]);
		}
		locLat.value = String(lat);
		locLng.value = String(lng);
		locHint.textContent = 'Titik: ' + lat.toFixed(5) + ', ' + lng.toFixed(5);
		locClear.hidden = false;
	}

	function clearPoint() {
		if (marker) {
			map.removeLayer(marker);
			marker = null;
		}
		locLat.value = '';
		locLng.value = '';
		locClear.hidden = true;
		if (areaLayer) {
			map.fitBounds(areaLayer.getBounds(), { padding: [16, 16], maxZoom: 16 });
		}
		locHint.textContent = areaHint();
	}

	/* A click outside the domisili area asks first, exactly like the meeting
	   point map on /riwayat/detail. Cancelling drops the point. */
	async function setPoint(lat, lng) {
		if (!map || confirming) {
			return;
		}
		if (areaRequest) {
			try {
				await areaRequest;
			} catch (error) {
				// No area to compare against; the point is accepted.
			}
		}
		if (!isInsideArea(lat, lng)) {
			confirming = true;
			var proceed = await confirmOutside();
			confirming = false;
			if (!proceed) {
				clearPoint();
				return;
			}
		}
		applyPoint(lat, lng);
	}

	locClear.addEventListener('click', function () {
		clearPoint();
	});

	document.addEventListener('DOMContentLoaded', function () {
		if (window.lucide) {
			window.lucide.createIcons();
		}

		if (!window.L) {
			locHint.textContent = 'Peta tidak dapat dimuat. Langkah ini boleh dilewati.';
			return;
		}

		map = L.map('locMap', { scrollWheelZoom: false }).setView([-7.9666, 112.6326], 13);
		// Scroll-zoom arms on interaction and disarms on any click outside the map,
		// so a wheel gesture aimed at the page still scrolls the page. Capture
		// phase is required: Leaflet stops propagation for clicks on markers and
		// controls, which would otherwise never reach the container. Focus
		// listeners also arm it, so a keyboard user gets it by tabbing in.
		var mapBox = map.getContainer();
		var armZoom = function () { map.scrollWheelZoom.enable(); };
		var disarmZoom = function () { map.scrollWheelZoom.disable(); };
		document.addEventListener('mousedown', function (event) {
			if (mapBox.contains(event.target)) {
				armZoom();
			} else {
				disarmZoom();
			}
		}, true);
		mapBox.addEventListener('focusin', armZoom);
		mapBox.addEventListener('focusout', function (event) {
			if (!mapBox.contains(event.relatedTarget)) {
				disarmZoom();
			}
		});
		L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
			maxZoom: 19,
			attribution: '&copy; OpenStreetMap'
		}).addTo(map);
		map.on('click', function (event) {
			setPoint(event.latlng.lat, event.latlng.lng);
		});
	});
})();
