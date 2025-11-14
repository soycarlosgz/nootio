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
		<div class="colors-area">
			<div class="color-bar" :style="'background-color: #' + color + ';'">
				<div class="color-text"
					@mousedown.stop>
					<span class="hash">#</span>
					<span class="text"
						ref="element"
						@blur="onBlur()"
						@keydown="onKeypress($event)"
						@paste="onPaste()"
						@input="changedInput()"
						contenteditable
						>{{color}}</span>
				</div>
			</div>
		</div>
	</div>

</template>

<script setup>
	import { defineProps, ref, useTemplateRef, computed, inject, onMounted } from 'vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	const color = ref('');

	onMounted(() => {
		color.value = card.color ?? '';
	});

	const strClass = computed(() => {

		var strClass = card.class.join(' ') + ' color-wrapper';
		strClass += (color.value == '') ? ' isEmpty' : '';
		strClass += (isDropdownMainOpen.value) ? ' isConfigOpen' : '';

		// Ignored classes
		strClass = strClass.replace(/invisible|moving|shouldDelete/g, "");

		return strClass;

	});

	const strStyle = computed(() => {

		var strStyle = (card.color != 'none') ? 'border-color: ' + card.color + ';' : '';
		return strStyle;

	});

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
	function changedInput(){

		if ([3,6].includes(element.value.textContent.length)) {
			color.value = element.value.textContent;
		}

		updateContent();

	}

	function onBlur(){
		if (element.value.textContent.length <= 3) {
			element.value.textContent = color.value;
		}
	}


	/* ====================
	*	 WRITING FUNCTIONS
	*  ==================== */

	const element = useTemplateRef('element');
	function onKeypress(e) {

		console.log(e.key);
		console.log(window.getSelection());

		const allowedCharacters = /[0-9a-fA-F]/;
		const allowedKeys = [
			"Backspace",
			"Delete",
			"ArrowLeft",
			"ArrowRight",
			"ArrowUp",
			"ArrowDown"
		];

		if(allowedKeys.includes(e.key)){
			return;
		}

		if(allowedCharacters.test(e.key) &&
			element.value.textContent.includes(window.getSelection().toString()) &&
			window.getSelection().toString().length
		) {
			return;
		}

		if(allowedCharacters.test(e.key) && element.value.textContent.length < 6) {
			return;
		}

		// Only prevents if not passed the above cases
		e.preventDefault();

	}

	function onPaste(e) {
		console.log('Ctrl + V detected!');
		// e.clipboardData contains plain text, use text/html if html is wanted
		var pastedText = e.clipboardData.getData('text/plain');

		// Replace &nbsp; for space
  		pastedText = pastedText.replace(/\u00a0/g, '');

		e.preventDefault(); // prevents auto paste
		document.execCommand('insertText', false, pastedText);
		console.log('pasted:', pastedText);
	}

	/* ====================
	*	   SAVE CONTENT
	*  ==================== */
	const updateCard = inject('updateCard');
	const updateContent = debounce(() => doUpdateContent(), 300);
	function doUpdateContent(){

		let value = color.value;

		// Save change info to parent to save (cardID, property, newValue)
		updateCard(card.ID, 'color', value)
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
