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
								v-for="(color, index) in noteColors" :key="index"
								:style="'background-color:' + color + ';'"
								@click="updateColor(color)"></div>
						</div>
					</div>
				</div>
			</div>
		<div class="note-text"
			@mousedown.stop
			@keydown="onKeypress"
			@paste="onPaste"
			@input="updateContent()"
			ref="element"
			contenteditable>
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

	const noteColors = BC.list;
	const color = ref(BC.default);

	onMounted(() => {
		element.value.innerHTML = card.content ?? '';
	});

	const strClass = computed(() => {

		var strClass = card.class.join(' ') + ' ' + 'note-wrapper';
		strClass += (color.value != 'none') ? ' has-border ' : '';
		strClass += (isDropdownMainOpen.value) ? 'isConfigOpen' : '';

		// Ignored classes
		strClass = strClass.replace(/invisible|moving|shouldDelete/g, "");

		return strClass;

	});

	const strStyle = computed(() => {

		var strStyle = (color.value != 'none') ? 'border-top-color: ' + color.value + ';' : '';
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

	function updateColor(newColor) {
		console.log(newColor); console.log(color.value);
		color.value = newColor;
		updateCard(card.ID, 'color', color.value);
		isDropdownMainOpen.value = false;
	}

	/* ====================
	*	 WRITING FUNCTIONS
	*  ==================== */
	function onKeypress(e) {
		if (e.key === 'Enter') {
			e.preventDefault(); // prevents addition of original div/p
			document.execCommand('insertLineBreak'); // inserts a <br> instead
		}
	}

	function onPaste(e) {
		console.log('Ctrl + V detected!');

		// Prevents propagation to parent
		e.stopPropagation();

		// e.clipboardData contains plain text, use text/html if html is wanted
		var pastedText = e.clipboardData.getData('text/plain');

		// Replace &nbsp; for space
  		pastedText = pastedText.replace(/\u00a0/g, ' ');

		e.preventDefault(); // prevents auto paste
		document.execCommand('insertText', false, pastedText);
		console.log('pasted:', pastedText);
	}

	/* ====================
	*	   SAVE CONTENT
	*  ==================== */
	const updateCard = inject('updateCard');
	const element = useTemplateRef('element');
	const updateContent = debounce(() => doUpdateContent(), 300);
	function doUpdateContent(){

		// Prevents default behaviour of empty = <br>;
		if (element.value.innerHTML === '<br>') {
			element.value.innerHTML = '';
		}

		// Save change info to parent to save (cardID, property, newValue)
		updateCard(card.ID, 'content', element.value.innerHTML)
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
