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
					<div class="options_title">Operations</div>
					<div class="options">
						<div class="option"
							@click="addRow(), toggleDrowpdown('main')">
								<i class="fa-solid fa-plus"></i> Nuevo elemento
						</div>
					</div>
				</div>
			</div>
		</div>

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
	import { defineProps, ref, useTemplateRef, computed, inject, onMounted, nextTick } from 'vue';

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

	onMounted(() => {

		if(card.checklist == ''){
			checklist.value.push(generateItem());
		}else{
			checklist.value = JSON.parse(card.checklist);
		}

	});

	const strClass = computed(() => {

		var strClass = card.class.join(' ') + ' ' + 'checklist-wrapper ';
		strClass += (isDropdownMainOpen.value) ? 'isConfigOpen' : '';

		// Ignored classes
		strClass = strClass.replace(/invisible|moving|shouldDelete/g, "");

		return strClass;

	});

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

</script>
