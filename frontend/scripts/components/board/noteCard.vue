<template>

	<div :class="strClass"
		:style="strStyle"
		>

		<dropdown
			:card-id = "card.ID"
			:options = "dropdownOptions"
		></dropdown>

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

	import Dropdown from './dropdown.vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	/* ============
	*	 DROPDOWN
	*  ============ */

	const dropdownOptions = [
		{
			type: 'list',
			title: 'Select Color',
			action: 'update',
			parameter: 'color',
			choices : BC.list
		}
	];

	/* ==================
	*	 INIT FUNCTIONS
	*  ================== */

	onMounted(() => {
		element.value.innerHTML = card.content ?? '';
	});

	const strClass = computed(() => {

		var strClass = card.class.join(' ') + ' ' + 'note-wrapper';
		strClass += (card.color != 'none') ? ' has-border ' : '';

		// Ignored classes
		strClass = strClass.replace(/invisible|moving|shouldDelete/g, "");

		return strClass;

	});

	const strStyle = computed(() => {

		var strStyle = (card.color != 'none') ? 'border-top-color: ' + card.color + ';' : '';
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
