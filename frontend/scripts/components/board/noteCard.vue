<template>

	<div :class="strClass"
		:style="strStyle"
		>

		<dropdown
			:card-id = "card.ID"
			:options = "dropdownOptions"
		></dropdown>

		<resize
			:card = "card"
			:options = "config.resize"
			:sizes = "config.sizes"
		></resize>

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
	import { defineProps, ref, useTemplateRef, computed, provide, inject, onMounted, watch } from 'vue';

	import Dropdown from './dropdown.vue';
	import Resize from './resize.vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	const config = {
		resize: {
			enabled: true,
			mode: 'free'
		},
		sizes: {
			minWidth: 200,
			baseWidth: 330,
			maxWidth: 500,
			minHeight: 64,
			baseHeight: 'auto',
			maxHeight: 700
		}
	}

	const isResized = ref(true);

	/* ============
	*	 DROPDOWN
	*  ============ */

	const dropdownOptions = [
		{
			type: 'button',
			title: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
			action: 'resetSize'
		},
		{
			type: 'list',
			title: 'Select Color',
			action: 'update',
			parameter: 'color',
			choices : BC.list
		}
	];

	const dropdownActions = { resetSize };
	provide('dropdownActions', dropdownActions);

	/* ==================
	*	 INIT FUNCTIONS
	*  ================== */

	onMounted(() => {
		element.value.innerHTML = card.content ?? '';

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

	const strClass = computed(() => {

		var strClass = card.class.join(' ') + ' ' + 'note-wrapper';
		strClass += (card.color != 'none') ? ' has-border ' : '';
		strClass += (isResized.value) ? ' resized ' : '';

		// Ignored classes
		strClass = strClass.replace(/invisible|moving|shouldDelete/g, "");

		return strClass;

	});

	const strStyle = computed(() => {

		var strStyle = (card.color != 'none') ? 'border-top-color: ' + card.color + ';' : '';

		strStyle += 'width:' + card.width + 'px;';
		strStyle += 'height:' + card.height + 'px;';

		return strStyle;

	});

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
		updateCard(card.ID, 'content', element.value.innerHTML);
	}

	function resetSize() {
		updateCard(card.ID, 'width', config.sizes.baseWidth, { clean: false });
		updateCard(card.ID, 'height', config.sizes.baseHeight, { clean: false });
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
