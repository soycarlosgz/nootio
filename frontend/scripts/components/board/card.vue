<template>

	<div class="card"
		:class="wrapperClasses"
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
	import LinkCard from './linkCard.vue';

	const componentMap = {
      2: NoteCard,
      3: ChecklistCard,
      4: ColorCard,
      5: LinkCard
    }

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

	const wrapperClasses = computed(() => ({
		moving: card.state.moving,
		invisible: card.state.invisible,
		shouldDelete: card.state.shouldDelete,
		isDeleting: card.state.isDeleting,

		isConfigOpen : card.state.isConfigOpen,

		isResizing: card.state.isResizing,
		isRotating: card.state.isRotating,
	}))

	function getComponent(type) {
		return componentMap[type] || "div" // fallback a <div>
	}

	// Helper Function
	function capitalize(s) {
		return String(s[0]).toUpperCase() + String(s).slice(1);
	}

</script>
