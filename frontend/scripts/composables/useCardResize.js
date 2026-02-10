import { onMounted, ref, watch } from 'vue'
export function useCardResizeInit(card, config, updateCard) {

	// To reset to default for dropdown
	function resetSize() {
		updateCard(card.ID, 'width', config.sizes.baseWidth, { clean: false });
		updateCard(card.ID, 'height', config.sizes.baseHeight, { clean: false });
	}

	// Set initial size if resized
	const isResized = ref(false);
	onMounted(() => {

		if (card.width == null || card.width == 0) {
			updateCard(card.ID, 'width', config.sizes.baseWidth, { clean: false, save: false });
		}

		if (card.height == null || card.height == 0) {
			updateCard(card.ID, 'height', config.sizes.baseHeight, { clean: false, save: false });
		}

		if (card.width != config.sizes.baseWidth || card.height != config.sizes.baseHeight) {
			isResized.value = true;
		}

	});

	watch(() => [card.width, card.height], ([newW, newH]) => {
		isResized.value = !(newW == config.sizes.baseWidth && newH == config.sizes.baseHeight)
	});

	return {
		resetSize,
		isResized
	}
}
