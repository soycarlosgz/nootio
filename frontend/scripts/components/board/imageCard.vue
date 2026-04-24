<template>

	<div class="image-wrapper" v-if="card.filename">
		<img :src="'/u/m/i/' + card.filename" :alt="card.filename">
	</div>

	<div class="image-wrapper-empty" v-else>
		<div class="image-wrapper-content"
				:class="{ isDropping }"
				@click="addImage"
				@dragenter="onDragEnter"
				@dragover="onDragOver"
				@dragleave="onDragLeave"
				@drop="onDrop"
			>
			<i class="fa-solid fa-image"></i>
			<span>Upload an image</span>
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

	const isDropping = ref(false);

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

	// Fires when choosing image (after clicked prompt)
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

		handleImageUpload(image)

	}

	function handleImageUpload(image) {

		const formData = new FormData()
		formData.append("image", image)

		fetch(baseUrl + "/images/saveImage", {
			method: "POST",
			body: formData,
		}).then(response => { return response.json();
		}).then(data => {

			//let parsedInfo = data.data;
			//updateCard(card.ID, 'filename', parsedInfo.filename );

			console.log(data.data);

		});
	}

	const updateCard = inject('updateCard');
	const updateContent = debounce(() => doUpdateContent(), 300);
	function doUpdateContent(){

		// Save change info to parent to save (cardID, property, newValue)
		updateCard(card.ID, 'filename', /* let DATA_TO_SAVE */)
	}

	/* =======================
	*	  DRAGGING FUNCTIONS
	*  ======================= */

	// Activates on drag enter
	function onDragEnter(e) {
		if (!isImageDrag(e)) return;
		isDropping.value = true;
	}

	// Activates while moving inside (needed for compatibilty)
	function onDragOver(e) {
		e.preventDefault();
	}

	// Activates on leaving
	function onDragLeave(e) {

		// Keep it working if hovering on children
		if (!e.relatedTarget || e.currentTarget.contains(e.relatedTarget)) {
			return;
		}

		isDropping.value = false;
	}

	// Activates on dropping
	function onDrop(e) {

		e.preventDefault();
		isDropping.value = false;
		if (!isImageDrag(e)) return;
		const file = e.dataTransfer.files[0];

		console.log("Dropped image on image card:", file);

		handleImageUpload(file);

	}

	function isImageDrag(e) {

		const items = e.dataTransfer?.items;
		if (!items) return false;

		const allowed = [
			"image/jpeg",
			"image/png",
			"image/webp",
			"image/gif"
		];

		if (allowed.includes(items[0].type)) {
			return true;
		}

		return false;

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
