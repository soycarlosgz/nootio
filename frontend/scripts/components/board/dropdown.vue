<template>

	<div class="card_config"
		ref="dropdown"
		@mousedown.stop>

		<div class="toggle_buton" @click="toggleDrowpdown('main')"><i class="fa-solid fa-gear"></i></div>

		<div class="options_dropdown" v-show="isDropdownOpen">

			<div v-for="(option, index) in options" class="options_block">
				<div class="options_title">{{ option.title }}</div>


				<div v-if="option.type =='list'" class="options">
					<div class="colorPick"
						v-for="(choice, cindex) in option.choices" :key="cindex"
						:style="'background-color:' + choice + ';'"
						@click="doChoice(choice, option.parameter)"></div>
				</div>
			</div>

		</div>

	</div>

</template>

<script setup>

	import { defineProps, ref, useTemplateRef, inject } from 'vue';

	const { cardId } = defineProps({
		cardId: {
			type: Number,
			required: true
		},
		options: {
			type: Array,
			required: true
		}
	});

	const noteColors = BC.list;

	const toggleCardClass = inject('toggleCardClass');

	const isDropdownOpen = ref(false);
	const dropdownElement = useTemplateRef('dropdown')
	function toggleDrowpdown(dropdown) {

		// For the future if I want different types of dropdowns
		isDropdownOpen.value = !isDropdownOpen.value;

		// If open Attach listener to close dropdown on clickoutside
		if (isDropdownOpen.value === true) {
			document.addEventListener('click', handleClickOutside);
		}

		// ToggleClass
		toggleCardClass(cardId, 'isConfigOpen');
	}

	// Handles click outside the dropdowns to close
	function handleClickOutside(e) {
		if (dropdownElement.value && !dropdownElement.value.contains(e.target)) {
			isDropdownOpen.value = false;
			document.removeEventListener('click', handleClickOutside);
		}
	}

	const updateCard = inject('updateCard');
	function doChoice(choice, parameter) {

		updateCard(cardId, parameter, choice);
		isDropdownOpen.value = false;
	}

</script>
