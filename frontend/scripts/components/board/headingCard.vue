<template>

	<div :class="strClass"
		:style="strStyle">

		<div class="heading-content"
			@keydown="onKeypress"
			@paste="onPaste"
			:style="{ fontSize: fontSize+'cqw'}"
			@input="onInput()"
			:contenteditable="card.state.isSelected"
			ref="element">
		</div>

	</div>

</template>

<script setup>
	import { defineProps, ref, useTemplateRef, computed, inject, onMounted, watch } from 'vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		},
		engine: {
				type: Object,
				required: true
			}
	});

	const content = ref();
	onMounted(() => {
		element.value.innerHTML = card.content ?? '';
	});

	const strClass = computed(() => ([
		'heading-wrapper',
		card.family,
	]));

	const strStyle = computed(() => ({
		...(card.color && { color: card.color })
	}));

	/* ====================
	*	 WRITING FUNCTIONS
	*  ==================== */

	// Default sizes per font
	const default_font_sizes = {
		f1: 23,
		f2: 19,
		f3: 17,
		f4: 16,
		f5: 15,
	};

	const baseFontSize = computed(() => {
		return default_font_sizes[card.family] || 15;
	});
	const fontSize = ref(baseFontSize);

	const onInput = () => {

		// Calculates font size
		fontSize.value = Math.max(
			10, //
			baseFontSize.value - (element.value.innerHTML.length * 0.15)
		);

		console.log('recalculating size to ' + fontSize.value);

		//Prevents the default empty broswer insertion
		const text = element.value.innerText.trim();
		if (!text.length) {
			element.value.innerHTML = '';
		}

		// Saves debounced content
		updateContent();

	};

	function onKeypress(e) {
		if (e.key === 'Enter') {
			e.preventDefault(); // prevents addition of original div/p
		}

		const allowedKeys = [
			'Backspace',
			'Delete',
			'ArrowLeft',
			'ArrowRight',
			'ArrowUp',
			'ArrowDown',
			'Tab'
		];

		// Allow control keys
		if (
			allowedKeys.includes(e.key) ||
			e.ctrlKey ||
			e.metaKey
		) {
			return;
		}

		// Max size
		if (element.value.innerHTML.length >= 32) {
			e.preventDefault();
		}
	}

	function onPaste(e) {
		console.log('Ctrl + V detected! on CardHeading!');

		// Prevents propagation to parent
		e.stopPropagation();

		// e.clipboardData contains plain text, use text/html if html is wanted
		var pastedText = e.clipboardData.getData('text/plain');

		// Replace &nbsp; for space
		pastedText = pastedText.replace(/\u00a0/g, ' ');

		const currentText = element.value.innerText;
		const remaining = 32 - currentText.length;

		pastedText = pastedText.slice(0, remaining);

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

		console.log('saving content : ' + element.value.innerHTML);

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
