<template>

	<div class="card_config"
		ref="dropdown"
		@mousedown.stop>

		<div class="toggle_buton" @click="toggleDrowpdown()"><i class="fa-solid fa-gear"></i></div>

		<div class="options_dropdown" v-show="card.state.isConfigOpen">

			<div v-for="(option, index) in options"
			class="options_block">

				<div v-if="option.type =='button'" class="options_button"
					@click="doChoice(option)" v-html="option.text">
				</div>

				<div v-else-if="option.type =='list'" class="options">
					<div class="colorPick"
						v-for="(choice, cindex) in option.choices" :key="cindex"
						:style="{ backgroundColor: choice }"
						@click="doChoice(option, choice)"></div>
				</div>

				<div v-else-if="option.type =='title'" class="options_title"
					v-html="option.text">
				</div>

				<div v-else-if="option.type =='spacer'" class="options_spacer"></div>

			</div>

		</div>

	</div>

</template>

<script setup>

	import { defineProps, ref, useTemplateRef, inject } from 'vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card, options } = defineProps({
		card: {
			type: Object,
			required: true
		},
		options: {
			type: Array,
			required: true
		}
	});

	/*
		HOW TO IMPLEMENT
		Add at the start of the card div:

		Options format on nodeRegistry:

		dropdown: (card, engine) => [
			{
				type: 'button',
				title: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
				action: () => engine.resetSize(card) (use one of the available functions on card.vue, or create new))
			},
			{
				type: 'list',
				title: 'Select Color',
				action: (value) => engine.update(card, 'color', value),
				parameter: 'color',
				choices : BC.list
			}
		]

	*/

	/* ===========
	*	 TOGGLES
	*  =========== */

	const updateCard = inject('updateCard');

	const dropdownElement = useTemplateRef('dropdown')
	function toggleDrowpdown() {

		var newState = !card.state.isConfigOpen;

		// If open Attach listener to close dropdown on clickoutside
		if (newState === true) {
			document.addEventListener('pointerdown', handleClickOutside);
		}

		// ToggleClass
		updateCard(card.ID, 'isConfigOpen', newState, { clean: false, save: false, isState: true } );
	}

	// Handles click outside the dropdowns to close
	function handleClickOutside(e) {
		if (dropdownElement.value && !dropdownElement.value.contains(e.target)) {
			updateCard(card.ID, 'isConfigOpen', false, { clean: false, save: false, isState: true } );
			document.removeEventListener('pointerdown', handleClickOutside);
		}
	}

	/* ====================
	*	 ACTION FUNCTIONS
	*  ==================== */

	// Triggers the action related
	function doChoice(option, choice) {

		option.action(choice);
		updateCard(card.ID, 'isConfigOpen', false, { clean: false, save: false, isState: true } );

	}

</script>
