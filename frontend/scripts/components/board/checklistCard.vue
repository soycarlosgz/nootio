<template>

	<div :class="strClass"
		:style="strStyle"
		>

		<dropdown
			:card = "card"
			:options = "dropdownOptions"
		></dropdown>

		<resize
			:card = "card"
			:options = "config.resize"
			:sizes = "config.sizes"
		></resize>

		<div class="check-text"
			ref="element">
			<div v-for="(item, index) in checklist"
				:data-id="item.ID"
				class="check-item"
				@mousedown.stop
				:key="item.ID"
				:class="{'checked' : item.status}">
					<div class="status"
					@click="toggleStatus(index)">
						<i class="fa-regular fa-square-check" v-if="item.status == true"></i>
						<i class="fa-regular fa-square" v-else></i>
					</div>
					<div class="text"
						@change="updateContent()"
						@paste="onPaste"
						@keydown="onKeypress($event, index)"
						@input="updateContent()"
						contenteditable
					>
						{{ item.value }}
					</div>
					<span @click="deleteRow(index)" class="remove">
						<i class="fa-solid fa-xmark"></i>
					</span>
			</div>
		</div>
	</div>

</template>

<script setup>
	import { defineProps, ref, useTemplateRef, computed, provide, inject, onMounted, nextTick } from 'vue';

	import Dropdown from './components/dropdown.vue';
	import Resize from './components/resize.vue';
	import { useCardResizeInit } from '../../composables/useCardResize';

	/* ==========
	*	 SETUP
	*  ========== */

	const { card } = defineProps({
		card: {
			type: Object,
			required: true
		}
	});

	const checklist = ref([]);

	const config = {
		resize: {
			enabled: true,
			mode: 'free'
		},
		sizes: {
			minWidth: 200,
			baseWidth: 330,
			maxWidth: 500,
			minHeight: 64,
			baseHeight: 'auto',
			maxHeight: 700
		}
	}

	/* ==================
	*	 INIT FUNCTIONS
	*  ================== */

	onMounted(() => {

		if(!card.checklist){
			checklist.value.push(generateItem());
		}else{
			checklist.value = JSON.parse(card.checklist);
		}

	});

	const strClass = computed(() => ({
		'checklist-wrapper': true,
		'resized': isResized.value
	}));

	const strStyle = computed(() => ({
		width: resolveSize(card.width, config.sizes.baseWidth),
		height: resolveSize(card.height, config.sizes.baseHeight),
	}));

	/* ========================
	*	 CHECKLIST FUNCTIONS
	*  ======================== */

	function toggleStatus(index){
		checklist.value[index].status = !checklist.value[index].status;
		updateContent();
	}

	function addRow(){
		checklist.value.push(generateItem());
		updateContent()
	}

	function deleteRow(index){

		checklist.value.splice(index, 1);

		// If it ended up empty, add an item
		if (checklist.value.length == 0) {
			checklist.value.push(generateItem());
	 	}

		updateContent();
	}

	function generateItem(){
		var newID = checklist.value.length
			? Math.max(...checklist.value.map(item => item.ID)) + 1
			: 0;

		return { ID: newID, status: false, value:'' };
	}

	/* ====================
	*	 WRITING FUNCTIONS
	*  ==================== */
	function onKeypress(e, index) {

		// This block is to control arrow movement witouth
		// affecting the internal cursor index movement
		// If we are inside a checkbox (has 'text' class)
		if (window.getSelection().anchorNode.parentElement.classList  == 'text') {

			let currentCursorPosition = window.getSelection().anchorOffset,
				currentAnchorText = window.getSelection().anchorNode,
				rowSize = 33,
				isMoveUp = ((currentCursorPosition - rowSize) <= 0) ? true : false,
				isMoveDown = ((currentCursorPosition + rowSize) >= currentAnchorText.length) ? true : false;

			// Move up with arrow
			if (e.key == "ArrowUp" && index > 0 && isMoveUp) {
				document.querySelectorAll('#card-' + card.ID + ' .check-item .text')[index - 1].focus();
				return;
			}

			if(e.key == "ArrowDown" && index <= (checklist.value.length - 2) && isMoveDown){
	            document.querySelectorAll('#card-' + card.ID + ' .check-item .text')[index + 1].focus();
	            return;
	        }

        }

        // Press enter
		if (e.key === 'Enter') {
			e.preventDefault(); // prevents addition of original div/p

			// Ads new item
			checklist.value.splice(index + 1, 0, generateItem());

			// Focus on new imput
			nextTick(() => {
		    	document.querySelectorAll('#card-' + card.ID + ' .check-item .text')[index + 1].focus();
	    	});

		}

	}

	function onPaste(e) {
		console.log('Ctrl + V detected!');

		// Prevents propagation to parent
		e.stopPropagation();

		// e.clipboardData contains plain text, use text/html if html is wanted
		var pastedText = e.clipboardData.getData('text/plain');

		// Cleaning
		pastedText = pastedText
			.replace(/\u00a0/g, ' ')   // &nbsp; to spaces
			.replace(/\r?\n|\r/g, ' ') // removes breaklines
			.replace(/\t/g, ' ');      // removes tabs

		e.preventDefault(); // prevents auto paste
		document.execCommand('insertText', false, pastedText);
	}

	/* ====================
	*	   SAVE CONTENT
	*  ==================== */
	const updateCard = inject('updateCard');
	const element = useTemplateRef('element');
	const updateContent = debounce(() => doUpdateContent(), 300);
	function doUpdateContent(){

		// We re-create the current checklist into an array,
		// to prevent redrawing and mouse moving
		let finalChecklist = [];
		element.value.querySelectorAll('.check-item').forEach(item => {
			finalChecklist.push({
			 	ID: item.dataset.id,
				status: item.classList.contains('checked'),
			 	value: item.querySelector('.text').innerHTML
			});
		});

		// Save change info to parent to save (cardID, property, newValue)
		updateCard(card.ID, 'checklist', JSON.stringify(finalChecklist))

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
			title: '<i class="fa-solid fa-toggle-off"></i>Reset Size',
			action: 'resetSize'
		},
		{
			type: 'button',
			title: '<i class="fa-solid fa-plus"></i>Nuevo elemento',
			action: 'addRow',
		},
	];

	provide('dropdownContext', {
		actions: { addRow, resetSize }
	});

</script>
