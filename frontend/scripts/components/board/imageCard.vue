<template>

	<div class="image-wrapper">
		<img :src="'/u/m/i/' + card.filename" :alt="card.filename">
	</div>

</template>

<script setup>
	import { defineProps, ref, useTemplateRef, computed, inject } from 'vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	const content = ref();

	const strClass = computed(() => ({
		'isEmpty' : content.value == ''
	}));

	const strStyle = computed(() => ({
		//...(card.color && { borderColor: card.color })
	}));

	/* ====================
	*	   SAVE CONTENT
	*  ==================== */
	const updateCard = inject('updateCard');
	const updateContent = debounce(() => doUpdateContent(), 300);
	function doUpdateContent(){

		// Save change info to parent to save (cardID, property, newValue)
		updateCard(card.ID, 'filename', /* let DATA_TO_SAVE */)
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
