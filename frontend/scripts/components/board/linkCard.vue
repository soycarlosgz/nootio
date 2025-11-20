<template>

	<div :class="strClass"
		:style="strStyle"
		>
		<div class="card_config"
			ref="dropdown"
			@mousedown.stop>
			<div class="toggle_buton" @click="toggleDrowpdown('main')"><i class="fa-solid fa-gear"></i></div>
			<div class="options_dropdown" v-show="isDropdownMainOpen">
				<div class="options_block">
					<div class="options_title" @click="toggleImage()">Toggle Image</div>
				</div>
				<div class="options_block">
					<div class="options_title">Change Color</div>
					<div class="options">
						<div class="colorPick"
							v-for="(color, index) in linkColors" :key="index"
							:style="'background-color:' + color + ';'"
							@click="updateColor(color)"></div>
					</div>
				</div>
			</div>
		</div>

		<div class="youtube"
			v-if="card.link_type == 1"
		>
			<iframe width="100%" height="100%" :src="card.url.replace('watch?v=', 'embed/')"
				title="YouTube video player"
				frameborder="0"
				allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
		</div>
		<div
			class="page-link"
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
	import { defineProps, ref, useTemplateRef, computed, watch, inject } from 'vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	console.log(card);

	const link = ref(card.url);
	const isUrlValid = ref(true);

	watch(() => link.value,(val) => {
		try {
			new URL(link.value);
			isUrlValid.value = true;
			console.log('all good')
			fetchLink();
		} catch {
			isUrlValid.value = false;
		}
	})

	const strClass = computed(() => {

		var strClass = card.class.join(' ') + ' ' + 'link-wrapper';
		strClass += (isDropdownMainOpen.value) ? ' isConfigOpen' : '';

		strClass += (card.link_type == '0' && card.url == '') ? ' no-link' : '';
		strClass += (card.link_type == '0'  && card.url != '') ? ' page' : '';
		strClass += (card.link_type == '1') ? ' youtube' : '';

		// Ignored classes
		strClass = strClass.replace(/invisible|moving|shouldDelete/g, "");

		return strClass;

	});

	const strStyle = computed(() => {

		var strStyle = (card.color != 'none') ? 'background-color: ' + card.color + ';' : '';
		return strStyle;

	});

	const linkColors = BC.links;

	function updateColor(color) {
		updateCard(card.ID, 'color', color );
	}

	function toggleImage() {
		updateCard(card.ID, 'showImage', !card.showImage, { clean: false } );
	}

	/* ====================
	*	   DROPDOWNS
	*  ==================== */
	const isDropdownMainOpen = ref(false);
	const dropdownElement = useTemplateRef('dropdown')
	function toggleDrowpdown(dropdown) {

		if (dropdown == 'main') {
			isDropdownMainOpen.value = !isDropdownMainOpen.value;
		}

		// Attach listener to close dropdown on clickoutside
		if (isDropdownMainOpen.value === true) {
			document.addEventListener('click', handleClickOutside);
		}

	}

	// Handles click outside the dropdowns
	function handleClickOutside(e) {
		if (dropdownElement.value && !dropdownElement.value.contains(e.target)) {
			isDropdownMainOpen.value = false;
			document.removeEventListener('click', handleClickOutside);
		}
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
		console.log(link.value);
		link.value = pastedText;
		console.log(link.value);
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
		//https://www.youtube.com/watch?v=FdL2GorGdKc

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


</script>
