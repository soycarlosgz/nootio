<template>

	<div
		class="rotate-handle"
		@mousedown.stop="startRotate"
	>
		<i class="fa-solid fa-rotate"></i>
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
	});

	/*
		HOW TO IMPLEMENT

		Options format on nodeRegistry:

			rotatable: true,

	*/

	/* ====================
	*	 ROTATE
	*  ==================== */

	const updateCard = inject('updateCard');
	function startRotate(e) {

		updateCard(card.ID, 'isRotating', true, { clean: false, save: false, isState: true } );

		// Left click only
		if (e.button !== 0) return;

		e.stopPropagation();
		e.preventDefault();

		const el = document.getElementById('card-' + card.ID);
		const rect = el.getBoundingClientRect();

		// Find card center
		const centerX = rect.left + rect.width / 2;
		const centerY = rect.top + rect.height / 2;

		// Rotación inicial de la card
		const startRotation = Number(card.rotation) || 0;

		// Starter mouse angle
		const startAngle = Math.atan2(
			e.clientY - centerY,
			e.clientX - centerX
		) * (180 / Math.PI);

		let newRotation = startRotation;

		const onMove = ev => {
			// Current mouse angle
			const currentAngle = Math.atan2(
				ev.clientY - centerY,
				ev.clientX - centerX
			) * (180 / Math.PI);

			// Angle difference
			newRotation = startRotation + (currentAngle - startAngle);

			// Normalize to 0-359
			newRotation = Math.floor(newRotation);
			newRotation = ((newRotation % 360) + 360) % 360;

			// Snapping
			if(ev.ctrlKey){
				newRotation = Math.round(newRotation / 15) * 15;
			}

			// Update state
			updateCard(card.ID, 'rotation', newRotation, { clean: false, save: false } );
		}

		const onUp = () => {
			window.removeEventListener('mousemove', onMove)
			window.removeEventListener('mouseup', onUp)

			// Update state
			updateCard(card.ID, 'isRotating', false, { clean: false, save: false, isState: true } );

			// Final save here
			updateCard(card.ID, 'rotation', newRotation, { clean: false } );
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
