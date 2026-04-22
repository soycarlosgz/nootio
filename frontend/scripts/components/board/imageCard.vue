<template>

	<div class="image-wrapper" v-if="card.filename">
		<img :src="'/u/m/i/' + card.filename" :alt="card.filename">
	</div>

	<div class="image-wrapper-empty" v-else>
		<div class="image-wrapper-content" @click="addImage">
			<i class="fa-solid fa-image"></i>
			<span>Select your image</span>
			<input
				type="file"
				ref="input"
				accept="image/*"
				@change="onImageSelection"
				hidden
			/>
		</div>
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

	const input = useTemplateRef('input');


	function addImage() {
		input.value.click();
	}

	const baseUrl = import.meta.env.VITE_API_URL;

	// Fires when choosing image (after prompt)
	function onImageSelection(event) {

		const image = event.target.files[0];

		// Selection validation
		if (!image) return;

		// Type validation
		if (!image.type.startsWith("image/")) {
			return;
		}

		// Size validation
		const maxSize = 5 * 1024 * 1024; // 5MB
		if (image.size > maxSize) {
			return;
		}

		const formData = new FormData()
		formData.append("image", image)

		fetch(baseUrl + "/images/saveImage", {
			method: "POST",
			body: formData,
		}).then(response => { return response.json();
		}).then(data => {

			//let parsedInfo = data.data;
			//updateCard(card.ID, 'filename', parsedInfo.filename );

			console.log(data);

		});

	}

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
