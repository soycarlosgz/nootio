<template>

	<div :class="strClass"
		:style="strStyle"
		>
			<div class="card_config"
				ref="dropdown"
				@mousedown.stop>
				<div class="toggle_buton" @click="toggleDrowpdown('main')"><i class="fa-solid fa-gear"></i></div>
				<div class="options_dropdown" v-show="isDropdownMainOpen">
					<div class="options_block">
						<div class="options_title">Change Color</div>
						<div class="options">
							<div class="colorPick"
								v-for="(color, index) in colorColors" :key="index"
								:style="'background-color:' + color + ';'"
								@click="updateColor(color)"></div>
						</div>
					</div>
				</div>
			</div>
		<div class="colors-area" v-if="colors.length">
			<template v-if="colors.length">
				<div class="color-bar"v-for="(color, index) in colors" :style="'background-color: #' + color + ';'">
					<div class="color-text"><span>#</span>{{color}}</div>
					<div class="color-button add-l-color"
						v-if="colors.length < maxColors"
						@mousedown.stop
						@click="addColor(index)"
						>
						<i class="fa-solid fa-plus"></i>
					</div>
					<div class="color-button delete-color"
						@mousedown.stop
						@click="deleteColor(index)">
						<i class="fa-solid fa-minus"></i>
					</div>
					<div class="color-button add-r-color"
						v-if="colors.length < maxColors"
						@mousedown.stop
						@click="addColor(index + 1)">
						<i class="fa-solid fa-plus"></i>
					</div>
				</div>
			</template>
			<template v-else>
				Please add a color!
			</template>
		</div>
	</div>

</template>

<script setup>
	import { defineProps, ref, useTemplateRef, computed, inject } from 'vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const maxColors = 5;

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	const colors = ref((card.content) ? JSON.parse(card.content) : []);
	console.log(colors.value);

	const strClass = computed(() => {

		var strClass = card.class.join(' ') + ' ' + 'color-wrapper';
		strClass += (isDropdownMainOpen.value) ? 'isConfigOpen' : '';

		// Ignored classes
		strClass = strClass.replace(/invisible|moving|shouldDelete/g, "");

		return strClass;

	});

	const strStyle = computed(() => {

		var strStyle = (card.color != 'none') ? 'border-color: ' + card.color + ';' : '';
		return strStyle;

	});

	const colorColors = BC.list;

	/* ====================
	*	   DROPDOWNS
	*  ==================== */
	const isDropdownMainOpen = ref(false);
	const dropdownElement = useTemplateRef('dropdown')
	function toggleDrowpdown(dropdown) {

		if (dropdown == 'main') {
			isDropdownMainOpen.value = !isDropdownMainOpen.value;
		}

		// Attach listener to close dropdown on clickoutside
		if (isDropdownMainOpen.value === true) {
			document.addEventListener('click', handleClickOutside);
		}

	}

	// Handles click outside the dropdowns
	function handleClickOutside(e) {
		if (dropdownElement.value && !dropdownElement.value.contains(e.target)) {
			isDropdownMainOpen.value = false;
			document.removeEventListener('click', handleClickOutside);
		}
	}

	/* ====================
	*	   FUNCTIONS
	*  ==================== */

	function addColor(index){
		console.log('adding on ' + index);
		colors.value.splice(index, 0, 'ddd');
		updateContent();
	}

	function deleteColor(index){
		colors.value.splice(index, 1);
		updateContent();
	}

	/* ====================
	*	   SAVE CONTENT
	*  ==================== */
	const updateCard = inject('updateCard');
	const element = useTemplateRef('element');
	const updateContent = debounce(() => doUpdateContent(), 300);
	function doUpdateContent(){

		// Prevents default behaviour of empty = <br>;

		let value = JSON.stringify(colors.value);

		// Save change info to parent to save (cardID, property, newValue)
		updateCard(card.ID, 'content', value)
	}

	/* =======================
	*	  HELPER FUNCTIONS
	*  ======================= */
	function debounce(func, timeout){
		let timer;
		return (...args) => {
			clearTimeout(timer);
			timer = setTimeout(() => { func.apply(this, args); }, timeout);
		};
	}


</script>
