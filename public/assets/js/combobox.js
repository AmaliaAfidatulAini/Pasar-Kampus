/* Searchable select used by the onboarding wizard and the profile form.
   A text field filters a list and mirrors the pick into a hidden input; the
   list is position:fixed so a card with overflow:hidden cannot clip it.
   Exposed as window.pkCombobox(input, list, hidden, emptyText, options).
   options.onSelect(input, value) fires after a pick, before combobox:select. */
(function () {
	'use strict';

	/* Combobox: a text field that filters a list and mirrors the pick into a hidden input.
	   The list is position:fixed so the card's overflow:hidden cannot clip it. */
	function createCombobox(input, list, hidden, emptyText, options) {
		var settings = options || {};
		var box = input.closest('.pk-combobox');
		// On <body> the fixed list is never clipped by the card and never
		// re-anchored by an ancestor transform.
		document.body.appendChild(list);
		var items = [];
		var filtered = [];
		var activeIndex = -1;
		var committedText = hidden.value;

		function place() {
			var rect = input.getBoundingClientRect();
			var spaceBelow = window.innerHeight - rect.bottom - 12;
			var spaceAbove = rect.top - 12;
			var up = spaceBelow < 240 && spaceAbove > spaceBelow;

			list.style.maxHeight = Math.max(96, Math.min(240, up ? spaceAbove : spaceBelow)) + 'px';
			list.style.left = rect.left + 'px';
			list.style.width = rect.width + 'px';

			if (up) {
				list.style.top = 'auto';
				list.style.bottom = (window.innerHeight - rect.top + 4) + 'px';
			} else {
				list.style.bottom = 'auto';
				list.style.top = (rect.bottom + 4) + 'px';
			}
		}

		function open() {
			if (input.disabled) {
				return;
			}
			place();
			list.hidden = false;
			input.setAttribute('aria-expanded', 'true');
		}

		function close() {
			list.hidden = true;
			input.setAttribute('aria-expanded', 'false');
			input.removeAttribute('aria-activedescendant');
			activeIndex = -1;
		}

		function render(query) {
			var tokens = query.trim().toLowerCase().split(/\s+/).filter(Boolean);
			filtered = items.filter(function (name) {
				var words = name.toLowerCase().split(/\s+/);
				return tokens.every(function (token) {
					return words.some(function (word) {
						return word.indexOf(token) === 0;
					});
				});
			});
			list.textContent = '';

			if (filtered.length === 0) {
				var empty = document.createElement('li');
				empty.className = 'px-3 py-2 text-body-secondary';
				empty.textContent = emptyText;
				list.appendChild(empty);
				activeIndex = -1;
				return;
			}

			filtered.forEach(function (name, index) {
				var option = document.createElement('li');
				option.id = list.id + '-opt-' + index;
				option.className = 'px-3 py-2';
				option.setAttribute('role', 'option');
				option.setAttribute('aria-selected', 'false');
				option.textContent = name;
				option.addEventListener('mousedown', function (event) {
					event.preventDefault();
					select(index);
				});
				list.appendChild(option);
			});
			activeIndex = -1;
		}

		function setActive(index) {
			var options = list.querySelectorAll('[role="option"]');
			Array.prototype.forEach.call(options, function (option, position) {
				option.classList.toggle('bg-body-tertiary', position === index);
				option.setAttribute('aria-selected', position === index ? 'true' : 'false');
			});
			var active = options[index];
			if (active) {
				input.setAttribute('aria-activedescendant', active.id);
				active.scrollIntoView({ block: 'nearest' });
			}
		}

		function select(index) {
			var name = filtered[index];
			if (!name) {
				return;
			}
			hidden.value = name;
			input.value = name;
			committedText = name;
			if (typeof settings.onSelect === 'function') {
				settings.onSelect(input, name);
			}
			close();
			input.dispatchEvent(new CustomEvent('combobox:select', { bubbles: true, detail: name }));
		}

		function committed() {
			return hidden.value !== '' && input.value === hidden.value;
		}

		input.addEventListener('focus', function () {
			render(committed() ? '' : input.value);
			open();
		});

		// A field that already holds a pick is focused, not clicked into: without
		// this the list never reopens after a selection. The committed text is
		// selected so typing replaces it.
		input.addEventListener('click', function () {
			if (committed()) {
				input.select();
				render('');
				open();
			}
		});

		input.addEventListener('input', function () {
			hidden.value = '';
			render(input.value);
			open();
		});

		input.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
				event.preventDefault();
				if (list.hidden) {
					render(committed() ? '' : input.value);
					open();
				}
				if (filtered.length === 0) {
					return;
				}
				if (event.key === 'ArrowDown') {
					activeIndex = (activeIndex + 1) % filtered.length;
				} else {
					activeIndex = activeIndex <= 0 ? filtered.length - 1 : activeIndex - 1;
				}
				setActive(activeIndex);
				return;
			}

			if (event.key === 'Enter') {
				if (!list.hidden && activeIndex >= 0) {
					event.preventDefault();
					select(activeIndex);
				} else if (!list.hidden && filtered.length === 1) {
					event.preventDefault();
					select(0);
				}
				return;
			}

			if (event.key === 'Escape' && !list.hidden) {
				event.preventDefault();
				close();
				return;
			}

			if (event.key === 'Tab') {
				close();
			}
		});

		// Leaving without a pick must not silently blank a saved value: an exact
		// match commits, anything else snaps back to the last committed pick.
		// Clearing the field on purpose (empty text) still clears the value.
		input.addEventListener('blur', function () {
			if (hidden.value !== '' || input.value.trim() === '') {
				return;
			}
			var typed = input.value.trim();
			var match = items.filter(function (name) {
				return name.toLowerCase() === typed.toLowerCase();
			})[0];
			if (match) {
				hidden.value = match;
				input.value = match;
				committedText = match;
				return;
			}
			input.value = committedText;
			hidden.value = committedText;
		});

		document.addEventListener('click', function (event) {
			if (!box.contains(event.target) && !list.contains(event.target)) {
				close();
			}
		});

		window.addEventListener('scroll', function (event) {
			if (list.hidden || event.target === list) {
				return;
			}
			place();
		}, true);

		window.addEventListener('resize', function () {
			if (!list.hidden) {
				place();
			}
		});

		return {
			setItems: function (next) {
				items = next.slice();
				// A saved value outside the offered list (a district from another
				// regency, say) stays selectable instead of being wiped on load.
				if (hidden.value && items.indexOf(hidden.value) === -1) {
					items.unshift(hidden.value);
				}
				close();
			},
			clear: function () {
				items = [];
				filtered = [];
				input.value = '';
				hidden.value = '';
				committedText = '';
				close();
			},
			selected: function () {
				return hidden.value;
			}
		};
	}

	window.pkCombobox = createCombobox;
})();
