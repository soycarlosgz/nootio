<template>

	<div class="card"
		:class="strClass"
		:style="strStyle"
		:id="'card-' + card.ID"
	>

		<dropdown
			v-if="cardConfig.dropdown"
			:card = "card"
			:options = "cardConfig.dropdown"
		></dropdown>

		<div class="card-wrapper"
			ref="cardWrapper"
			:style="strInnerStyle"
		>
			<rotate
				v-if="cardConfig.rotatable"
				:card = "card"
			></rotate>

			<resize
				v-if="cardConfig.resizable"
				:card = "card"
				:options = "cardConfig"
			></resize>

			<component
				ref="cardRef"
				:key="card.ID"
				:is="cardConfig.component"
				:card="card"
				:engine="engine"
			/>
		</div>

	</div>

</template>

<script setup>
	import { defineProps, ref, inject, computed, watch, onMounted, onUnmounted } from 'vue';

	import { nodeRegistry } from "./nodeRegistry"

	import Rotate from './components/rotate.vue';
	import Dropdown from './components/dropdown.vue';
	import Resize from './components/resize.vue';

	// Props
	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	// Loads card config (parameters)
	const cardConfig = computed(() => {

		let entry = nodeRegistry[card.type] ?? {}
		const resolved = {}

		// If entry is a function, execute it first
		if (typeof entry === "function") {
			entry = entry(card, engine)
		}

		// Turns functions into values if applicable
		for (const key in entry) {

			const value = entry[key]
			resolved[key] = typeof value === "function" ? value(card, engine) : value
		}

		return resolved
	});

	// Generates inner style (rotation)
	const strInnerStyle = computed(() => {
		return {
			transform: `rotate(${card.rotation}deg)`,
		};
	});

	// Generates style (position, size, depth)
	const cardWrapper = ref();
	const strStyle = computed(() => {

		let newWidth = resolveSize(card.width, cardConfig.value.baseWidth),
			newHeight = resolveSize(card.height, cardConfig.value.baseHeight),
			newTop = card.top,
			newLeft = card.left;

		console.log('newHeight ' + newHeight);

		// Normalization for 'auto' and null cases
		newWidth += (!isNaN(newWidth) && newWidth != 0) ? 'px' : '';
		newHeight += (!isNaN(newHeight) && newHeight != 0) ? 'px' : '';
		newTop += (!isNaN(newTop) && newTop != 0) ?'px' : '';
		newLeft += (!isNaN(newLeft) && newLeft != 0) ? 'px' : '';

		console.log('newHeight ' + newHeight);

		return {
			width: newWidth,
			height: newHeight,
			top: newTop,
			left: newLeft
		};

	});

	// Generates class refering to the current card state
	const strClass = computed(() => ({

		resized: isResized.value,

	    moving: card.state.moving,
	    invisible: card.state.invisible,
	    shouldDelete: card.state.shouldDelete,
		isDeleting: card.state.isDeleting,

		isConfigOpen: card.state.isConfigOpen,

	    isResizing: card.state.isResizing,
		isRotating: card.state.isRotating,
  	}))


	/* =======================
	*	  DROPDOWN
	*  ======================= */

	const cardRef = ref();
	const updateCard = inject('updateCard');
	const engine = {
		resetSize(card) {

			let newWidth = cardConfig.value.baseWidth,
			 	newHeight = cardConfig.value.baseHeight;

			// Images case, base on width, and height will always be ratioed
			if(card.meta?.ratio){ newHeight = newWidth / card.meta.ratio; }

			updateCard(card.ID, 'width', newWidth, { clean: false });
			updateCard(card.ID, 'height', newHeight, { clean: false });
			isResized.value = false;
		},

		resetRotation(card) {
			updateCard(card.ID, 'rotation', 0, { clean: false });
		},

		update(card, key, value) {
			updateCard(card.ID, key, value, { clean: false });
		},

		toggle(card, key) {
			updateCard(card.ID, key, !card[key], { clean: false });
		},

		changeIcon(card) {
			cardRef.value.toggleIconModal(card);
		},

		// Card Specific functions for dropdown (uses component function)
		checklist: {
			addRow(card) {
				cardRef.value.addRow(card);
			}
		},
		links: {
			toggleVideo(card) {
				cardRef.value.toggleVideo(card);
			}
		}
	}

	/* =======================
	*	  RESIZE
	*  ======================= */

	const isResized = ref(false);
	watch(() => [card.width, card.height], ([newW, newH]) => {
		if (!card.state.isResizing) return;
		isResized.value = !(newW == cardConfig.baseWidth && newH == cardConfig.baseHeight)
	});

	onMounted(() => {

		// Set initial default sizes
		if (!Number(card.width)) { card.width = cardConfig.value.baseWidth }
		if (!Number(card.height)) { card.height = cardConfig.value.baseHeight }

		// Images case, base on width, and height will always be ratioed
		if(card.meta?.ratio){
			card.height = card.width / card.meta.ratio;
		}

		// Set resized status
		if (card.width != cardConfig.value.baseWidth || card.height != cardConfig.value.baseHeight) {
			isResized.value = true;
		}

	});

	function resolveSize(value, fallback) {

		if (value == null || value === 0) {
			value = fallback;
		}

		return value;
	}

</script>
