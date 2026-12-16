<template>

	<div class="card"
		:class="strClass"
		:style="strStyle"
		:id="'card-' + card.ID"
		@click="selectCard"
		ref="thisCard"
	>

		<dropdown
			v-if="cardConfig.dropdown"
			:card = "card"
			:options = "cardConfig.dropdown"
		></dropdown>

		<div class="card-track"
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

			<div class="card-wrapper"
				ref="cardWrapper"
			>

				<component
					ref="cardRef"
					:key="card.ID"
					:is="cardConfig.component"
					:card="card"
					:engine="engine"
				/>
			</div>

		</div>

	</div>

</template>

<script setup>
	import { defineProps, ref, inject, computed, watch, onMounted, useTemplateRef } from 'vue';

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

		// Normalization for 'auto' and null cases
		newWidth += (!isNaN(newWidth) && newWidth != 0) ? 'px' : '';
		newHeight += (!isNaN(newHeight) && newHeight != 0) ? 'px' : '';
		newTop += (!isNaN(newTop) && newTop != 0) ?'px' : '';
		newLeft += (!isNaN(newLeft) && newLeft != 0) ? 'px' : '';

		return {
			width: newWidth,
			height: newHeight,
			top: newTop,
			left: newLeft
		};

	});

	// Generates class refering to the current card state
	const strClass = computed(() => {

		const entry = nodeRegistry[card.type];
		const config = typeof entry === 'function' ? entry(card) : entry;
		const typeName = config?.name;

		return {

			...(typeName && { [typeName]: true }),

			resized: isResized.value,

		    moving: card.state.moving,
		    invisible: card.state.invisible,
		    shouldDelete: card.state.shouldDelete,
			isDeleting: card.state.isDeleting,

			isConfigOpen: card.state.isConfigOpen,

		    isResizing: card.state.isResizing,
			isRotating: card.state.isRotating,

			isSelected: card.state.isSelected,
		}

	})

	// Ads a block state to the card to block it on certain conditions
	watch(() => [card.state.moving, card.state.isResizing], ([isMoving, isResizing]) => { console.log('watcher!')

		if (isMoving || isResizing) {
			updateCard(card.ID, 'isEditBlocked', true, { clean: false, save: false, isState: true });
			return;
		}

		setTimeout(() => {
			updateCard(card.ID, 'isEditBlocked', false, { clean: false, save: false, isState: true });
		}, 100);

	});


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

	/* =======================
	*	  SELECTED STATE
	*  ======================= */

	// Handles Selected Card State
	const thisCard = useTemplateRef('thisCard')
	function selectCard() {

		if (card.state.isEditBlocked || card.state.isSelected) return;

		let newCardState = !card.state.isSelected;

		// If open Attach listener to close dropdown on clickoutside
		if (newCardState === true) {
			document.addEventListener('pointerdown', handleClickOutside);
			document.addEventListener('keydown', handleKeyDown);
		}

		updateCard(card.ID, 'isSelected', newCardState, { clean: false, save: false, isState: true } );
	}

	// Handles click outside the dropdowns to close
	function handleClickOutside(e) {
		if (thisCard.value && !thisCard.value.contains(e.target)) {
			updateCard(card.ID, 'isSelected', false, { clean: false, save: false, isState: true } );
			document.removeEventListener('pointerdown', handleClickOutside);
			document.removeEventListener('keydown', handleKeyDown);
		}
	}

	/*
	* ==============================
	*  		DELETE
	* ==============================
	*/

	// Handles Delete / Supr key press
	const deleteCard = inject('deleteCard');
	function handleKeyDown(e) {
		const isTyping = ['INPUT', 'TEXTAREA'].includes(e.target.tagName) || e.target.isContentEditable;
		if (isTyping) return;

		if (e.key === 'Delete' || e.key === 'Backspace') {
			e.preventDefault();
			document.removeEventListener('pointerdown', handleClickOutside);
			document.removeEventListener('keydown', handleKeyDown);
			deleteCard(card);
		}
	}

</script>
