<template>

	<div class="card"
		:class="strClass"
		:style="strStyle"
		:id="'card-' + card.ID"
	>

		<rotate
			v-if="cardConfig.rotatable"
			:card = "card"
		></rotate>

		<dropdown
			v-if="cardConfig.dropdown"
			:card = "card"
			:options = "cardConfig.dropdown"
		></dropdown>

		<resize
			v-if="cardConfig.resizable"
			:card = "card"
			:options = "cardConfig"
		></resize>

		<div class="card-wrapper"
			ref="cardWrapper"
		>
			<component
				ref="cardRef"
				:style="strInnerStyle"
				:key="card.ID"
				:is="cardConfig.component"
				:card="card"
				:engine="engine"
				@ready="onCardReady"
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

	const strInnerStyle = computed(() => ({
		transform: 'rotate(' + card.rotation + 'deg)',
	}));

	// Generates style (position, size, rotation, depth)
	const strStyle = computed(() => ({

		width: resolveSize(card.width, cardConfig.value.baseWidth),
		height: resolveSize(card.height, cardConfig.value.baseHeight),
		top: card.top + 'px',
		left: card.left + 'px'

	}));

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

		//console.log('before: ' + value + 'typeof = ' + typeof value +' fallback: ' +fallback)
		if (value == null || value === 0) {
			value = fallback + 'px';
		} else {
			value += !isNaN(value) ? 'px' : ''
		} //console.log('after: ' + value)

		return value;
	}

</script>
