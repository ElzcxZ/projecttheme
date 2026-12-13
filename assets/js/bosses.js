document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('.bosses-images').forEach((component) => {
		const buttons = Array.from(component.querySelectorAll('.bosses-images__button'));
		const detail = component.querySelector('.bosses-detail');

		if (!detail || buttons.length === 0) {
			return;
		}

		const image = detail.querySelector('.bosses-detail__image');
		const name = detail.querySelector('.bosses-detail__name');
		const description = detail.querySelector('.bosses-detail__description');

		buttons.forEach((button) => {
			button.addEventListener('click', () => {
				buttons.forEach((item) => item.setAttribute('aria-pressed', 'false'));
				button.setAttribute('aria-pressed', 'true');

				if (name) {
					name.textContent = button.dataset.bossName || '';
				}
				if (description) {
					description.textContent = button.dataset.bossDescription || '';
				}
				if (image) {
					image.src = button.dataset.bossImage || '';
					image.alt = button.dataset.bossAlt || '';
				}

				detail.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
			});
		});
	});
});
