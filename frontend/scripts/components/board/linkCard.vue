<template>

	<div :class="strClass"
		:style="strStyle"
		>

		<loading v-if="isloading"></loading>

		<dropdown
			:card-id = "card.ID"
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
				<div class="desc">{{ card.description }}</div>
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

	import Dropdown from './dropdown.vue';
	import Resize from './resize.vue';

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

	const config = (card.link_type == 1) ? configYT : configBase;

	const isResized = ref(true);

	const link = ref(card.url);
	const isUrlValid = ref(true);

	const isloading = ref(false);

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

	const dropdownActions = { toggleImage, resetSize };
	provide('dropdownActions', dropdownActions);

	/* ==================
	*	 INIT FUNCTIONS
	*  ================== */

	onMounted(() => {

		if (card.width == null || card.width == 0) {
			updateCard(card.ID, 'width', config.sizes.baseWidth, { clean: false, save: false });
		}

		if (card.height == null || card.height == 0) {
			updateCard(card.ID, 'height', config.sizes.baseHeight, { clean: false, save: false });
		}

		if (card.width != config.sizes.baseWidth || card.height != config.sizes.baseHeight) {
			isResized.value = true;
		}

	});

	watch(() => [card.width, card.height], ([newW, newH]) => {
		isResized.value = !(newW == config.sizes.baseWidth && newH == config.sizes.baseHeight)
	});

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

	const strClass = computed(() => {

		var strClass = card.class.join(' ') + ' ' + 'link-wrapper';

		strClass += (card.link_type == '0' && card.url == '') ? ' no-link' : '';
		strClass += (card.link_type == '0'  && card.url != '') ? ' page' : '';
		strClass += (card.link_type == '1') ? ' youtube' : '';

		// Ignored classes
		strClass = strClass.replace(/invisible|moving|shouldDelete/g, "");

		return strClass;

	});

	const strStyle = computed(() => {

		var strStyle = (card.color != 'none') ? 'background-color: ' + card.color + ';' : '';

		strStyle += 'width:' + card.width + 'px;';

		if (config.resize.mode !== 'ratio') {
			strStyle += 'height:' + card.height + 'px;';
		}

		return strStyle;

	});

	function updateColor(color) {
		updateCard(card.ID, 'color', color );
	}

	function toggleImage() {
		updateCard(card.ID, 'showImage', !card.showImage, { clean: false } );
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
			updateCard(card.ID, 'link_type', parsedInfo.link_type );

			console.log(card);
			isloading.value = false;

		});

	}

	function resetSize() {
		updateCard(card.ID, 'width', config.sizes.baseWidth, { clean: false });
		updateCard(card.ID, 'height', config.sizes.baseHeight, { clean: false });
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
