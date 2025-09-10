<template>

	<div class="card"
		:class="strClass"
		:style="style"
		:id="'card-' + card.ID"
	>
		<component
	      :key="card.ID"
	      :is="getComponent(card.type)"
	      :card="card"
	    />
	</div>

</template>

<script setup>
	import { defineProps, ref, computed } from 'vue';

	import NoteCard from './noteCard.vue';
	import ChecklistCard from './checklistCard.vue';
	import ColorCard from './colorCard.vue';

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	const style = computed(() => {

		var strStyle = 'top: ' + card.position_top + 'px;'
			+ 'left: ' + card.position_left + 'px;';

		return strStyle;

	});

	const strClass = computed(() => {

		var strClass = card.class.join(' ');
		return strClass;

	});

	const componentMap = {
      1: NoteCard,
      2: ChecklistCard,
      3: ColorCard
      //9999: HeaderCard,
      //9999: LinkCard,
      //9999: ImageCard,
      //9999: CHecklistCard,
    }

	function getComponent(type) {
		return componentMap[type] || "div" // fallback a <div>
	}

	// Helper Function
	function capitalize(s) {
		return String(s[0]).toUpperCase() + String(s).slice(1);
	}

</script>
