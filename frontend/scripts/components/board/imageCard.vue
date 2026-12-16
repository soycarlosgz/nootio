<template>

	<div class="image-wrapper" v-if="card.filename">
		<img class="card-img" :src="'/u/m/i/' + card.filename" :alt="card.filename">
		<span class="fullscreen-btn"
			@mousedown.stop
			@click="toogleFullscreen">
			<i class="fa-solid fa-up-right-and-down-left-from-center"></i>
		</span>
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

	<Teleport to="body">
		<div class="fullscreen-overlay"
			v-if="isFullscreen"
			@click.self="toogleFullscreen"
			@wheel.prevent="onWheel">
			<div class="fullscreen-toolbox">
				<div class="fullscreen-toolbox-btn"
			 		:class="{ disabled: !canZoomOut }"
					@click="zoom(false)" title="Zoom out">
					<i class="fa-solid fa-magnifying-glass-minus"></i>
				</div>
				<div class="fullscreen-toolbox-btn"
					:class="{ disabled: !canZoomIn }"
					@click="zoom(true)" title="Zoom in">
					<i class="fa-solid fa-magnifying-glass-plus"></i>
				</div>
				<div class="fullscreen-toolbox-btn"
					:class="{ disabled: isAtDefaultView }"
					@click="resetView" title="Reset View">
					<i class="fa-solid fa-arrows-rotate"></i>
				</div>
				<div class="fullscreen-toolbox-btn" @click="download" title="Download">
					<i class="fa-solid fa-download"></i>
				</div>
				<div class="fullscreen-toolbox-btn" @click="toogleFullscreen" title="Close Gallery">
					<i class="fa-solid fa-xmark"></i>
				</div>
			</div>

			<img
				@dragstart.prevent
				@mousedown.stop="startDrag"
				:style="fullScreenImgStyle"
				:src="'/u/m/i/' + card.filename"
				:alt="card.filename">
		</div>
	</Teleport>

</template>

<script setup>
	import { defineProps, ref, useTemplateRef, computed, inject } from 'vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card, engine } = defineProps({
		card: {
			type: Object,
			required: true
		},
		engine: {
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
		formData.append("cardID", card.ID)

		fetch(baseUrl + "/images/saveImage", {
			method: "POST",
			body: formData,
		}).then(response => { return response.json();
		}).then(data => {

			if (data.status == 200 && data.message == 'ok') {
				updateCard(card.ID, 'meta', data.data.meta, { save: false, clean: false });
				updateCard(card.ID, 'filename', data.data.filename, { save: false, clean: false });
				engine.resetSize(card);
			}

			console.log(data.data);

		});
	}

	const updateCard = inject('updateCard');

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
	*	  GALLERY FUNCTIONS
	*  ======================= */

	const fullScreenImgStyle = computed(() => ({
		transform: `translate(${pos.value.x}px, ${pos.value.y}px) scale(${scale.value})`
	}));

	const canZoomIn = computed(() => scale.value < MAX_ZOOM);
	const canZoomOut = computed(() => scale.value > MIN_ZOOM);

	const isAtDefaultView = computed(() =>
		scale.value === 1 &&
		pos.value.x === 0 &&
		pos.value.y === 0
	);

	const isFullscreen = ref(false);
	function toogleFullscreen(){
		isFullscreen.value = !isFullscreen.value;
		document.body.classList.toggle('modal-open', isFullscreen.value);
		resetView();
	}

	// Reset scale and position
	function resetView(){
		scale.value = 1;
		pos.value = { x: 0, y: 0 };
	}

	// Download image
	function download(){
		const link = document.createElement('a');
		link.href = '/u/m/i/' + card.filename;
		link.download = card.filename;
		link.click();
	}

	/* =======================
	*	  GALLERY SCALE
	*  ======================= */

	const scale = ref(1);

	const MIN_ZOOM = 0.5;
	const MAX_ZOOM = 2;
	const STEP = 0.2;

	function zoom(zoomIn){
		const step = 0.2;

		scale.value += zoomIn ? STEP : -STEP;

		// límits
		scale.value = Math.min(Math.max(scale.value, MIN_ZOOM), MAX_ZOOM);

		// reset posición si vuelve a 1
		if (scale.value === 1) {
			pos.value = { x: 0, y: 0 };
		}
	}

	function onWheel(e){
		let next = scale.value + (e.deltaY < 0 ? STEP : -STEP);
			scale.value = Math.min(Math.max(next, MIN_ZOOM), MAX_ZOOM);

		if (scale.value <= 1) {
			pos.value = { x: 0, y: 0 };
		}
	}


	/* =======================
	*	  GALLERY DRAG
	*  ======================= */

	const pos = ref({ x: 0, y: 0 });
	let isDragging = false;
	let start = { x: 0, y: 0 };

	function startDrag(e){

		isDragging = true;

		start = {
			x: e.clientX - pos.value.x,
			y: e.clientY - pos.value.y
		};

		document.addEventListener('mousemove', onDrag);
		document.addEventListener('mouseup', stopDrag);
	}

	function onDrag(e){
		if (!isDragging) return;

		pos.value.x = e.clientX - start.x;
		pos.value.y = e.clientY - start.y;
	}

	function stopDrag(){
		isDragging = false;

		document.removeEventListener('mousemove', onDrag);
		document.removeEventListener('mouseup', stopDrag);
	}

</script>
