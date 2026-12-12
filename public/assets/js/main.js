/* Bootstrap tooltips are opt-in, so initialize every [data-bs-toggle="tooltip"]
   once Bootstrap has loaded. */
const initTooltips = () => {
	if (!window.bootstrap?.Tooltip) return;
	document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
		window.bootstrap.Tooltip.getOrCreateInstance(el);
	});
};

document.addEventListener('DOMContentLoaded', () => {
	lucide.createIcons()
	initTooltips();
});

/* Navbar search: show the clear button only while the field has text. */
const searchClearSync = (input) => {
	const button = document.querySelector(`[data-pk-search-clear="#${input.id}"]`);
	if (!button) return;
	button.classList.toggle('d-none', input.value === '');
};

/* Confirmation dialogs. SweetAlert2 is loaded in user/footer.php; the native
   confirm() is the fallback for pages that render without that footer. */
const confirmAction = async (message, title = 'Konfirmasi') => {
	if (!window.Swal) return window.confirm(message);
	const result = await window.Swal.fire({
		title,
		text: message,
		icon: 'question',
		showCancelButton: true,
		confirmButtonText: 'Ya',
		cancelButtonText: 'Batal',
		confirmButtonColor: '#1D356D',
		cancelButtonColor: '#64748B',
		reverseButtons: true,
		focusCancel: true,
	});
	return result.isConfirmed;
};

document.addEventListener('input', (event) => {
	if (event.target.matches('#pkHeaderSearch')) searchClearSync(event.target);
});

document.addEventListener('DOMContentLoaded', () => {
	const input = document.getElementById('pkHeaderSearch');
	if (input) searchClearSync(input);
});

document.addEventListener('click', (event) => {
	const scrollBtn = event.target.closest('[data-pk-scroll]');
	if (scrollBtn) {
		const strip = document.querySelector(scrollBtn.dataset.pkTarget);
		if (!strip) return;
		const card = strip.firstElementChild;
		const step = card ? card.getBoundingClientRect().width + 20 : 280;
		strip.scrollBy({ left: Number(scrollBtn.dataset.pkScroll) * step, behavior: 'smooth' });
		return;
	}
	const alertLink = event.target.closest('[data-pk-alert]');
	if (alertLink) {
		event.preventDefault();
		alert(alertLink.dataset.pkAlert);
		return;
	}
	const confirmLink = event.target.closest('[data-pk-confirm]');
	if (confirmLink) {
		event.preventDefault();
		confirmAction(confirmLink.dataset.pkConfirm, confirmLink.dataset.pkConfirmTitle || 'Konfirmasi').then((confirmed) => {
			if (confirmed) window.location.href = confirmLink.href;
		});
		return;
	}
	/* Cards carry data-card-href instead of an inline onclick so user pages can
	   run under a strict script-src CSP. */
	const card = event.target.closest('[data-card-href]');
	if (card && !event.target.closest('a, button, input, label')) {
		window.location.href = card.dataset.cardHref;
		return;
	}
});

document.addEventListener('click', (event) => {
	const clearBtn = event.target.closest('[data-pk-search-clear]');
	if (!clearBtn) return;
	const input = document.querySelector(clearBtn.dataset.pkSearchClear);
	if (!input) return;
	input.value = '';
	input.focus();
	clearBtn.classList.add('d-none');
});

/* Back to top: user/footer.php renders the button hidden in CSS; reveal it
   once the page is scrolled past one viewport, matching the CSS threshold. */
const topButton = document.querySelector('[data-pk-to-top]');
if (topButton) {
	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	const syncTopButton = () => {
		topButton.classList.toggle('is-visible', window.scrollY > window.innerHeight);
	};
	window.addEventListener('scroll', syncTopButton, { passive: true });
	window.addEventListener('resize', syncTopButton);
	syncTopButton();
	topButton.addEventListener('click', () => {
		window.scrollTo({ top: 0, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
	});
}
