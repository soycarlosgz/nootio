<template>

	<div :class="strClass"
		:style="strStyle"
		>

		<loading v-if="isloading"></loading>

		<div class="youtube"
			v-if="card.link_type == 1"
			draggable="false"
		>
			<div v-if="!isPlaying" class="video-wrapper"
				@pointerdown="handleClickDown"
				@click="(e) => handleClickUp(e, toggleVideo)">
				<img :src="'/u/m/l/' + card.image" :alt="card.title"
					draggable="false"
					@error="retryLoad"
					@load="imageLoaded">
				<i class="fa-solid fa-play"></i>
			</div>
			<iframe v-else width="100%" height="100%" :src="card.url.replace('watch?v=', 'embed/') + '?autoplay=1'"
				title="YouTube video player"
				frameborder="0"
				allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
		</div>

		<div class="page-link"
			v-else-if="card.link_type == 0 && card.url"
		>
			<div class="image" v-show="card.showImage">
				<img :src="'/u/m/l/' + card.image" :alt="card.title"
					draggable="false"
					@dragstart.prevent
					@error="retryLoad"
					@load="imageLoaded">
			</div>
			<a :href="card.url" target="_BLANK" class="content"
				draggable="false"
				@pointerdown="handleClickDown"
				@click="handleClickUp"
				>

				<div class="title">{{ card.title }}</div>
				<div class="desc" v-if="card.showDescription">{{ card.description }}</div>
			</a>
		</div>
		<div class="no-link"
			v-else
			:class="{ error : !isUrlValid }">
			<i class="fa-solid fa-link"></i>
			<input
				type="text"
				class="link-input"
				@keydown="onKeypress"
				@pointerdown.stop
				@paste="onPaste"
				v-model="link"
				ref="link-input">
			<div class="link-wrong" v-if="!isUrlValid">
				Invalid link
			</div>
		</div>


	</div>

</template>

<script setup>
	import { defineProps, ref, useTemplateRef, onMounted, computed, watch, provide, inject } from 'vue';

	import Loading from '../loading.vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	const link = ref(card.url);
	const isUrlValid = ref(true);

	const isloading = ref(false);

	/* ==================
	*	 INIT FUNCTIONS
	*  ================== */

	watch(() => link.value,(val) => {

		if (link.value == '') {
			isUrlValid.value = true;
			return;
		}

		try {
			new URL(link.value);
			isUrlValid.value = true;
			fetchLink();
		} catch {
			isUrlValid.value = false;
		}
	})

	const strClass = computed(() => ({
		'link-wrapper': true,
		'no-link': (card.link_type == '0' && card.url == ''),
		'page': (card.link_type == '0' && card.url != ''),
		'youtube': (card.link_type == '1')
	}));

	const strStyle = computed(() => ({
		...(card.color && { backgroundColor: card.color })
	}));

	function updateColor(color) {
		updateCard(card.ID, 'color', color );
	}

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

		// Prevents propagation to parent
		e.stopPropagation();

		// e.clipboardData contains plain text, use text/html if html is wanted
		var pastedText = e.clipboardData.getData('text/plain');

		e.preventDefault(); // prevents auto paste
		link.value = pastedText;

		console.log('Ctrl + V pasted:', pastedText);
	}

	/* ====================
	*	   SAVE CONTENT
	*  ==================== */
	const element = useTemplateRef('link-input');
	const updateCard = inject('updateCard');
	const updateContent = debounce(() => doUpdateContent(), 300);
	const baseUrl = import.meta.env.VITE_API_URL;
	function fetchLink() {

		isloading.value = true;

		// Fetch Url
		fetch(baseUrl + "/links/parse", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify(
				{
					url: link.value,
				}
			),
		}).then(response => { return response.json();
		}).then(data => {

			let parsedInfo = data.data;

			updateCard(card.ID, 'description', parsedInfo.description, { save: false });
			updateCard(card.ID, 'url', parsedInfo.url, { save: false });
			updateCard(card.ID, 'image', parsedInfo.image, { save: false });
			updateCard(card.ID, 'title', parsedInfo.title, { save: false });
			updateCard(card.ID, 'showImage', true, { save: false });
			updateCard(card.ID, 'showDescription', true, { save: false });
			updateCard(card.ID, 'link_type', parsedInfo.link_type );

			console.log(card);
			isloading.value = false;

		});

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

	// Links overlay behaviour
	const isPlaying = ref(false);
	defineExpose({toggleVideo});
	function toggleVideo() {
		isPlaying.value = !isPlaying.value;
	}

	// Operations to detect if it was drag, to prevent click
	const didDrag = ref(false);
	const dragX = ref(0);
	const dragY = ref(0);
	const threshold = 2;
	function handleClickDown(e){
		dragX.value = e.clientX;
		dragY.value = e.clientY;
	}
	function handleClickUp(e, onClick) {

		const dx = Math.abs(e.clientX - dragX.value);
		const dy = Math.abs(e.clientY - dragY.value);

		didDrag.value = (dx > threshold || dy > threshold);

		console.log('click up : ' + didDrag.value);
		console.log(e);

		// If dragged, cancel and return.
		if (didDrag.value) {
			e.preventDefault();
			e.stopPropagation();
			return;
		}

		// If indicated, do this
		if (onClick) {
			console.log('onclick:');
			console.log(onClick);
			onClick(e)
		}
	}

	// Image retry on loading to give time on paste initial load
	const retries = ref(0);
	const maxRetries = 4;
	function retryLoad(e) {
		if (retries.value >= maxRetries) return;

		updateCard(card.ID, 'showImage', false, { save: false });

		setTimeout(() => {
			retries.value++;
			e.target.src = `/u/m/l/${card.image}?t=${Date.now()}`;
		}, 200);
	}

	function imageLoaded() {
		updateCard(card.ID, 'showImage', true, { save: false });
	}


</script>
