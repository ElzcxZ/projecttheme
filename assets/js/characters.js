document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('.characters-images').forEach((component) => {
		const buttons = Array.from(component.querySelectorAll('.characters-images__button'));
		const detail = component.querySelector('.characters-detail');

		if (!detail || buttons.length === 0) {
			return;
		}

		const image = detail.querySelector('.characters-detail__image');
		const name = detail.querySelector('.characters-detail__name');
		const description = detail.querySelector('.characters-detail__description');

		buttons.forEach((button) => {
			button.addEventListener('click', () => {
				buttons.forEach((item) => item.setAttribute('aria-pressed', 'false'));
				button.setAttribute('aria-pressed', 'true');
				detail.dataset.characterSlot = button.dataset.characterSlot || '1';

				if (name) {
					name.textContent = button.dataset.characterName || '';
				}
				if (description) {
					description.textContent = button.dataset.characterDescription || '';
				}
				if (image) {
					image.src = button.dataset.characterImage || '';
					image.alt = button.dataset.characterAlt || '';
				}

				detail.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
			});
		});
	});
});
