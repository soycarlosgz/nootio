<template>

	<div class="card_config"
		ref="dropdown"
		@mousedown.stop>

		<div class="toggle_buton" @click="toggleDrowpdown()"><i class="fa-solid fa-gear"></i></div>

		<div class="options_dropdown" v-show="card.state.isConfigOpen">

			<div v-for="(option, index) in options"
			:class="['options_block', option.title.toLowerCase().replace(/\s+/g,'') ]">

				<div v-if="['list'].includes(option.type)"
				class="options_title">{{ option.title }}</div>

				<div v-if="option.type =='list'" class="options">
					<div class="colorPick"
						v-for="(choice, cindex) in option.choices" :key="cindex"
						:style="'background-color:' + choice + ';'"
						@click="doChoice(option, choice)"></div>
				</div>

				<div v-if="option.type =='button'" class="options_button"
					@click="doChoice(option)" v-html="option.title">
				</div>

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
			document.addEventListener('click', handleClickOutside);
		}

		// ToggleClass
		updateCard(card.ID, 'isConfigOpen', newState, { clean: false, save: false, isState: true } );
	}

	// Handles click outside the dropdowns to close
	function handleClickOutside(e) {
		if (dropdownElement.value && !dropdownElement.value.contains(e.target)) {
			updateCard(card.ID, 'isConfigOpen', false, { clean: false, save: false, isState: true } );
			document.removeEventListener('click', handleClickOutside);
		}
	}

	/* ====================
	*	 ACTION FUNCTIONS
	*  ==================== */

function doChoice(option, choice) {
	console.log(option.action)

	option.action(choice);

		// Triggers board.vue common updateCard function
		if (option.action == 'update' && option.parameter) {
			updateCard(cardId, option.parameter, choice);
			isDropdownOpen.value = false;

		// Triggers an action defined on a cardType
		} else {
			//actions[option.action]();
		}

	}

</script>
