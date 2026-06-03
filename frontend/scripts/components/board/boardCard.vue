<template>

	<div class="board-wrapper">

		<div class="board-icon" :style="'background-color:' + card.color"
			@dblclick="goToBoard">

			<NoteIcon v-if="card.icon.filename"
				class="icon_area"
				:key="card.icon.ID"
				:icon="card.icon">
			</NoteIcon>

			<div class="board-tab" :style="'background-color:' + card.color"></div>

		</div>

		<div class="board-title"
			@keydown="onKeypress"
			@paste="onPaste"
			@input="updateContent()"
			contenteditable
			ref="element">
		</div>

		<IconChangeModal
			@click-overlay="toggleIconModal"
			@click-submit="saveIcon"
			@click-cancel="toggleIconModal"
			@click-changeIcon="changeEditingIcon"
			:arrIcons="arrIcons"
			:oEditingIcon="oEditingIcon"
			:activeStatus="isIconModalOpen"></IconChangeModal>

	</div>

</template>

<script setup>
	import { defineProps, ref, useTemplateRef, computed, inject, onMounted, watch } from 'vue';
	import NoteIcon from '../noteicon.vue';
	import IconChangeModal from './modals/change-icon.vue';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		},
		engine: {
				type: Object,
				required: true
			}
	});

	const content = ref();
	onMounted(() => {
		element.value.innerHTML = card.title ?? '';
	});

	const strClass = computed(() => ({
		'isEmpty' : card.color == ''
	}));

	const handlesAmount = computed(() => {
		return 4;
	});

	function goToBoard() {
		let boardURL = document.location.origin + '/b/' + card.public_key + '/' + card.guid;
		window.location.href = boardURL;
	}

	/* ====================
	*	 WRITING FUNCTIONS
	*  ==================== */
	function onKeypress(e) {
		if (e.key === 'Enter') {
			e.preventDefault(); // prevents addition of original div/p
		}
	}

	function onPaste(e) {
		console.log('Ctrl + V detected! on CardBoard!');

		// Prevents propagation to parent
		e.stopPropagation();

		// e.clipboardData contains plain text, use text/html if html is wanted
		var pastedText = e.clipboardData.getData('text/plain');

		// Replace &nbsp; for space
  		pastedText = pastedText.replace(/\u00a0/g, ' ');

		e.preventDefault(); // prevents auto paste
		document.execCommand('insertText', false, pastedText);
		console.log('pasted:', pastedText);
	}

	/* =======================
	*	  EDIT ICONS
	*  ======================= */

	const arrIcons = inject('arrIcons');
	const searchIcons = inject('searchIcons');
	const isIconModalOpen = ref(false);
	const oEditingIcon = ref({ ...card.icon });
	defineExpose({toggleIconModal});
	function toggleIconModal() {
		performSearch('');
		if(isIconModalOpen.value == false ){
			oEditingIcon.value = { ...card.icon };
		}
		isIconModalOpen.value = !isIconModalOpen.value;
	}

	function changeEditingIcon(icon) {
		oEditingIcon.value = (oEditingIcon.value == icon) ?
			{ ID: 1, filename: '' } : icon;
	}

	function performSearch(strSearch) {
		searchIcons(strSearch);
	}

	function saveIcon() {

		isIconModalOpen.value = false;
		updateCard(card.ID, 'icon_ID', oEditingIcon.value.ID, { isIcon : true })

	}

	/* ====================
	*	   SAVE CONTENT
	*  ==================== */
	const updateCard = inject('updateCard');
	const element = useTemplateRef('element');
	const updateContent = debounce(() => doUpdateContent(), 300);
	function doUpdateContent(){

		// Prevents default behaviour of empty = <br>;

		console.log('saving title : ' + element.value.innerHTML);

		// Save change info to parent to save (cardID, property, newValue)
		updateCard(card.ID, 'title', element.value.innerHTML)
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
