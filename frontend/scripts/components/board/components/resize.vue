<template>

	<div
		class="resize-handle"
		@mousedown.stop="startResize"
	>
		<i class="fa-solid fa-grip-lines-vertical"></i>
	</div>

</template>

<script setup>

	import { defineProps, ref, useTemplateRef, inject } from 'vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card, options, sizes } = defineProps({
		card: {
			type: Object,
			required: true
		},
		options: {
			type: Object,
			required: true
		},
	});

	/*
		HOW TO IMPLEMENT

		Options format on nodeRegistry:

			enabled: true,
			mode: 'free'|'ratio',
			ratio: '16/9'  --> only for ratio case

			minWidth: 200,
			baseWidth: 330, --> the starting one if not abled
			maxWidth: 500,

			minHeight: 64,
			baseHeight: 64, --> the starting one if not abled, suports 'auto'
			maxHeight: 700

	*/

	/* ====================
	*	 RESIZE
	*  ==================== */

	const updateCard = inject('updateCard');
	function startResize(e) {

		updateCard(card.ID, 'isResizing', true, { clean: false, save: false, isState: true } );

		// Left click only
		if (e.button !== 0) return;

		e.stopPropagation();
		e.preventDefault();

		const startX = e.clientX
		const startY = e.clientY
		const startW = document.getElementById('card-' + card.ID).clientWidth
		const startH = document.getElementById('card-' + card.ID).clientHeight

		let newW = startW
		let newH = startH

		const onMove = ev => {
			newW = startW + (ev.clientX - startX)
			newH = startH + (ev.clientY - startY)

			// Set width
			newW = clamp(newW, options.minWidth, options.maxWidth)

			// Set height
			if (options.resizeMode === 'ratio') {
				newH = Math.round(newW / options.ratio);
			} else {
				newH = clamp(newH, options.minHeight, options.maxHeight)
			}

			// Snapping
			if(ev.ctrlKey){
				newW = Math.round(newW / 10) * 10;

				if (options.resizeMode === 'ratio') {
					newH = Math.round(newW / options.ratio);
				} else {
					newH = Math.round(newH / 10) * 10;
				}
			}

			updateCard(card.ID, 'width', newW, { clean: false, save: false } );
			updateCard(card.ID, 'height', newH, { clean: false, save: false } );
		}

		const onUp = () => {
			window.removeEventListener('mousemove', onMove)
			window.removeEventListener('mouseup', onUp)

			updateCard(card.ID, 'isResizing', false, { clean: false, save: false, isState: true } );

			// Final save here
			updateCard(card.ID, 'width', newW, { clean: false } );
			updateCard(card.ID, 'height', newH, { clean: false } );
		}

		window.addEventListener('mousemove', onMove)
		window.addEventListener('mouseup', onUp)

	}

	/* ====================
	*	 HELPERS
	*  ==================== */

	function clamp(value, min, max) {
		if (min != null && value < min) return min
		if (max != null && value > max) return max
		return value
	}

</script>
