<template>

	<div :class="strClass"
		:style="strStyle"
		>

		<loading v-if="isloading"></loading>

		<dropdown
			:card = "card"
			:options = "dropdownOptions"
		></dropdown>

		<resize
			:card = "card"
			:options = "config.resize"
			:sizes = "config.sizes"
		></resize>

		<div class="youtube"
			v-if="card.link_type == 1"
		>
			<iframe width="100%" height="100%" :src="card.url.replace('watch?v=', 'embed/')"
				title="YouTube video player"
				frameborder="0"
				allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
		</div>

		<div class="page-link"
			v-else-if="card.link_type == 0 && card.url != ''"
		>
			<div class="image" v-if="card.showImage">
				<img :src="card.image" :alt="card.title">
			</div>
			<a :href="card.url" target="_BLANK" class="content">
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
				@mousedown.stop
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

	import Dropdown from './components/dropdown.vue';

	import Resize from './components/resize.vue';
	import { useCardResizeInit } from '../../composables/useCardResize';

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

	// For youtube
	const configEmpty = {
		resize: {
			enabled: true,
			mode: 'free',
		},
		sizes: {
			minWidth: 410,
			baseWidth: 410,
			maxWidth: 800,
			minHeight: 93,
			baseHeight: 93,
			maxHeight: 93
		}
	}

	// For youtube
	const configYT = {
		resize: {
			enabled: true,
			mode: 'ratio',
			ratio: (16/9)
		},
		sizes: {
			minWidth: 200,
			baseWidth: 410,
			maxWidth: 500,
		}
	}

	// For general cases
	const configBase = {
		resize: {
			enabled: true,
			mode: 'free',
		},
		sizes: {
			minWidth: 200,
			baseWidth: 410,
			maxWidth: 500,
			minHeight: 64,
			baseHeight: 'auto',
			maxHeight: 700
		}
	}

	const config = resolveConfig();

	function resolveConfig() {
		var cardConfig = configBase;

		if (card.link_type == 1) { cardConfig = configYT };
		if (card.link_type == 0 && card.url === '') { cardConfig = configEmpty };

		return cardConfig;
	}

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
		'youtube': (card.link_type == '1'),
		'resized': isResized.value
	}));

	const strStyle = computed(() => ({
		width: resolveSize(card.width, config.sizes.baseWidth),
		height: (config.resize.mode !== 'ratio') ? resolveSize(card.height, config.sizes.baseHeight) : '',

		...(card.color && { backgroundColor: card.color })
	}));

	function updateColor(color) {
		updateCard(card.ID, 'color', color );
	}

	function toggleImage() {
		updateCard(card.ID, 'showImage', !card.showImage, { clean: false } );
	}

	function toggleDescription() {
		updateCard(card.ID, 'showDescription', !card.showDescription, { clean: false } );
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
		fetch(baseUrl + "/urlParse", {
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

	function resolveSize(value, fallback) {

		console.log('before: ' + value + 'typeof = ' + typeof value +' fallback: ' +fallback)
		if (value == null || value === 0) {
			value = fallback + 'px';
		} else {
			value += !isNaN(value) ? 'px' : ''
		} console.log('after: ' + value)

		return value;
	}

	/* =======================
	*	  RESIZE
	*  ======================= */

	const { isResized, resetSize } = useCardResizeInit(card, config, updateCard)

	/* ============
	*	 DROPDOWN
	*  ============ */

	const dropdownOptions = [
		{
			type: 'button',
			title: '<i class="fa-solid fa-toggle-off"></i>Toggle Image',
			action: 'toggleImage'
		},
		{
			type: 'button',
			title: '<i class="fa-solid fa-toggle-off"></i>Toggle Description',
			action: 'toggleDescription'
		},
		{
			type: 'button',
			title: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
			action: 'resetSize'
		},
		{
			type: 'list',
			title: 'Select Color',
			action: 'update',
			parameter: 'color',
			choices : BC.links
		}
	];

	provide('dropdownContext', {
		actions: { toggleImage, toggleDescription, resetSize }
	});


</script>
