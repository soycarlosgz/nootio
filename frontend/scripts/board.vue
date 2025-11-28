<template>

	<HeaderNav></HeaderNav>

	<div id="notebook">

		<div id="toolbox">
			<div class="tools-area">

				<div class="tools-controls">
					<div class="prevTool" @click="previousCategory()">
						<i class="fa-solid fa-caret-left"></i>
					</div>
					<div class="toolslistBtn"
						@click="toogleToolboxDropdown()"
						ref="dropdown"
						>
						<i class="fa-solid fa-bars"></i>
						<div class="toolsDrowpdown" v-if="isToolDropdownShowing">
							<h2>Select Toolbox Category</h2>
							<div class="catsList">
								<span v-for="(toolCat, index) in toolBox" @click="changeToolboxCategory(index)">
									{{ index }}
								</span>
							</div>
						</div>
					</div>
					<div class="nextTool" @click="nextCategory()">
						<i class="fa-solid fa-caret-right"></i>
					</div>
				</div>

				<div class=toolbox-display>
					<div class="tool-category" v-for="(toolCat, index) in toolBox">
						<h2 class="toolCatTitle">{{ index }}</h2>
						<span v-for="tool in toolCat"
							class="item"
						 	:alt="tool.name"
							@mousedown="(e) => createCard(e, { type : tool.ID })">
								<i :class="tool.icon"></i>
						</span>
					</div>
				</div>
			</div>
			<div class="trash trashcan" :class="{ 'deleting' : isDeleting }">
				<i class="fa-solid fa-trash-can"></i>
			</div>
		</div>

		<div class="writable-area"
			@dragover.prevent
			@drop="handleDrop">

			<Card v-for="card in cards"
				:card
				:key="card.ID"
				@mousedown="(e) => onDragStart(e, card)"
				></Card>

		</div>
	</div>

</template>

<script setup>
	import { ref, provide, useTemplateRef, onMounted } from 'vue';

	import HeaderNav from './header.vue';
	import NoteIcon from './components/noteicon.vue';

	import Card from './components/board/card.vue';

	const baseUrl = import.meta.env.VITE_API_URL;


	/*
	* ==============================
	*  		TOOLBOX
	* ==============================
	*/

	const toolBox = TB;
	const categories = Object.keys(toolBox)
	const isToolDropdownShowing = ref(false);
	const currentToolIndex = ref(0)
	const dropdownElement = useTemplateRef('dropdown');

	function toogleToolboxDropdown(){
		isToolDropdownShowing.value = !isToolDropdownShowing.value;
		toolboxScroll();

		// Attach listener to close dropdown on clickoutside
		if (isToolDropdownShowing.value === true) {
			document.addEventListener('click', handleClickOutside);
		}

	}

	// Handles click outside the dropdowns
	function handleClickOutside(e) {
		if (dropdownElement.value && !dropdownElement.value.contains(e.target)) {
			isToolDropdownShowing.value = false;
			document.removeEventListener('click', handleClickOutside);
		}
	}


	function changeToolboxCategory(category){
		currentToolIndex.value = categories.indexOf(category);
		toolboxScroll();
	}

	function previousCategory(){
		currentToolIndex.value = (currentToolIndex.value - 1 + categories.length) % categories.length;
		toolboxScroll();

	}

	function nextCategory(){
		currentToolIndex.value = (currentToolIndex.value + 1) % categories.length;
		toolboxScroll();
	}

	function toolboxScroll(){

		let offset = currentToolIndex.value * 36;
		document.querySelector('.toolbox-display').scrollTo({
			left: offset, behavior: 'smooth'
		})
	}


	/*
	* ==============================
	*  		CARD CREATION
	* ==============================
	*/

	const cards = ref(CL);

	function createCard(e, params = {}) {

		if (!params.type) { console.log('type missing'); return; }

		var newCard = {
			ID : 'new',
			position_top: (e.top)?? -1000,
			position_left: (e.left)?? -1000,
			class: [],
			parent_ID : BI.ID,
			...params
		}

		cards.value.push(newCard);

		// If created via mousedown
		if (e.type == 'mousedown') {
			onDragStart(e, newCard);
		}

		fetch(baseUrl +  "/createCard", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify( newCard ),
		}).then(response => { return response.json();
		}).then(data => {

			let ocreatedCard = data.data;

			// update card id after retrieving it
			cards.value.forEach(card => {
				if(card.ID == 'new') {
					card.ID = ocreatedCard.ID;
					saveCardData(card);
				}
			})

		});

	}

	/*
	* ==============================
	*  		CARD MOVEMENT
	* ==============================
	*/
	const currentMovingCard = ref(null);
	const dragStartInfo = ref()
	function onDragStart(e, card) {

		// If clicked with other than left mouse btn
		if (e.button != 0) {
			return;
		}

		// For deleting
		currentMovingCard.value = card;

		// Set variables
		var headerElement = document.getElementsByTagName('header')[0];
		var writableArea = document.querySelector('.writable-area');
		var cardElement = document.getElementById('card-' + card.ID);

		// Get card starting position
		let currentCardTop = (cardElement) ? cardElement.getBoundingClientRect().top : e.clientY;
		let currentCardLeft = (cardElement) ? cardElement.getBoundingClientRect().left : e.clientX;

		// Add class
		currentMovingCard.value.class.push('moving');

		dragStartInfo.value = {
			initialTop : card.position_top,
			initialLeft : card.position_left,
			insideTop: e.clientY - currentCardTop,
			insideLeft: e.clientX - currentCardLeft,
			headerHeight : headerElement.offsetHeight,
			writableAreaWidth: writableArea.offsetWidth,
			writableAreaHeight: writableArea.offsetHeight
		}

		// Prevents accidential selection on drag
		document.body.style.userSelect = 'none';

		// Register events
		document.addEventListener("mousemove", onDragMove)
		document.addEventListener("keyup", onDragKeyPress)
		document.addEventListener("mouseup", onDragEnd)

	}

	function onDragMove(e){

		// Detect elementos colindantes
		var elements = document.elementsFromPoint(e.clientX, e.clientY);

		// Detect Trascan
		if (elements.find(el => el.classList.contains('trashcan'))) {
			isDeleting.value = true;

			if(!currentMovingCard.value.class.includes('shouldDelete')){
				currentMovingCard.value.class.push('shouldDelete');
			}

		} else {
			isDeleting.value = false;
			currentMovingCard.value.class = currentMovingCard.value.class.filter(c => c != 'shouldDelete');
		}

		// Mouse position within document
		var mouseY = e.pageY;
    	var mouseX = e.pageX;

		// Mouse position - the clicked position inside the card - the header height
		var newTop  = mouseY - dragStartInfo.value.insideTop - dragStartInfo.value.headerHeight,
			newLeft = mouseX - dragStartInfo.value.insideLeft,
			areaMargins = { top: 10, left : 20 };

		// Limit positionable Area
		newTop = clamp(newTop, 0 + areaMargins.top, dragStartInfo.value.writableAreaHeight - areaMargins.top)
		newLeft = clamp(newLeft, 0 + areaMargins.left, dragStartInfo.value.writableAreaWidth - areaMargins.left)

		// Snapping
		if(e.ctrlKey){
			newTop = Math.round(newTop / 10) * 10;
			newLeft = Math.round(newLeft / 10) * 10;
		}

		// Set values
		currentMovingCard.value.position_top  = newTop;
	  	currentMovingCard.value.position_left = newLeft;

	}

	function onDragEnd() {

		// Remove classes
		currentMovingCard.value.class = currentMovingCard.value.class.filter(c => c != 'moving');
		currentMovingCard.value.class = currentMovingCard.value.class.filter(c => c != 'shouldDelete');

		// Deregister events
		document.removeEventListener("mousemove", onDragMove);
		document.removeEventListener("keyup", onDragKeyPress)
		document.removeEventListener("mouseup", onDragEnd);

		// Perform Actions

		// If droped on trashcan
		if (isDeleting.value) {
			currentMovingCard.value.class.push('isDeleting');
			deleteCard(currentMovingCard.value);
			isDeleting.value = false;
			currentMovingCard.value = null;

			return;
		}

		saveCardData(currentMovingCard.value);

		// Clear Variables
		currentMovingCard.value = null;

	}

	/* Handles special keypresses while moving cards */
	function onDragKeyPress(e) {
		// Cancel movement if press Esc
		if(e.key === "Escape" || e.key === "Esc") {
			currentMovingCard.value.position_top  = dragStartInfo.value.initialTop;
		  	currentMovingCard.value.position_left  = dragStartInfo.value.initialLeft;
			onDragEnd();
	    }
	}

	/*
	* ==============================
	*  		    CARD TRASH
	* ==============================
	*/
	const isDeleting = ref(false);

	function deleteCard(card){

		setTimeout(() => {
			cards.value = cards.value.filter(c => c.ID != card.ID);
		}, "200");

		fetch(baseUrl + "/deleteCard", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify( { ID: card.ID }),
		}).then(response => { return response.json();
		}).then(data => {


		});
	}

	/*
	* ==============================
	*  		COPY PASTE
	* ==============================
	*/

	// Registering events
	onMounted(() => {
		window.addEventListener('paste', handleGlobalPaste);
		window.addEventListener('drop', handleGlobalDrop);
	});

	// For dropping events of files from PC desktop
	function handleGlobalDrop(e) {
		const active = document.activeElement;
		console.log('Dragged file detected on dash!');
		console.log(e.target.classList);
		e.preventDefault();

		// If dropped in a card or anywhere that is not the dash
		if (!e.target.classList.contains('writable-area')) {
			 return;
		}

		// Proceed as in normal paste
		handleGlobalPaste(e);
	}

	// For pasting stuff cases:
	// - directly from Ctrl + V
	// - dropped trough handleGlobalDrop()
	function handleGlobalPaste(e) {

		let clipboard = e.clipboardData || e.dataTransfer;
		e.preventDefault(); // prevents auto paste
		console.log('\nCtrl + V detected on dash!');

		// Plain Text
		let type;
		const text = clipboard.getData('text/plain');
		if (text) {
			console.log("Pasted text:\n" + text);

			handleTextPaste(e, text);
			return;
		}

		// Files (images & others)
		if (clipboard.files && clipboard.files.length > 0) {
			console.log('Pasted files:', clipboard.files);
			for (let i = 0; i < clipboard.files.length; i++) {
				const file = clipboard.files[i];
				console.log('File type:', file.type, 'Name:', file.name);

				if (['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
					console.log('Image case');
				} else if (['application/pdf'].includes(file.type)) {
					console.log('PDF type');
				} else {
					console.log('Unsupported file type: ' + file.type);
				}
			}
			e.preventDefault(); // opcional, si quieres controlar manualmente el paste
			return;
		}

	}

	async function handleTextPaste(e, text) {

		let newCard = {
			position_left: 310,
			position_top: 125
		},
			type;

		try {

			new URL(text);

			const response = await fetch(baseUrl + "/urlParse", {
				method: "POST",
				headers: { "Content-Type": "application/json" },
				body: JSON.stringify({ url: text }),
			});

			const data = await response.json();

			newCard = {
				... newCard,
				url : text,
				type : 5 ,
				... data.data
			}

		} catch {
			newCard.content = text;
			newCard.type = 2; // 2 == 'note'
		}

		console.log('created on text paste:')
		console.log(newCard);

		createCard(e, newCard);

	}

	/*
	* ==============================
	*  		    API CALLS
	* ==============================
	*/
	function saveCardData(card) {

		fetch(baseUrl + "/updateCardData", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify(card),
		}).then(response => { return response.json();
		}).then(data => {
			let response = data.data;
			console.log(data);
		});
	}

	// HELPER FUNCTIONS
	function clamp(value, min, max) {
		return Math.min(Math.max(value, min), max)
	}

	/*
	* ==============================
	*  		 CHILDREN TOOLS
	* ==============================
	*/
	// Changing data (and saving)
	provide('updateCard', updateCard);
	function updateCard(cardID, property, newValue, options = {}) {

		const { save = true, clean = true } = options;
		console.log('updating ' + cardID + ' ' + property + ' to: ' + newValue);

		// clean
		if (typeof newValue != 'boolean' && clean) {
			newValue = newValue
				.replace(/<div>/gi, '\n')
				.replace(/<\/div>/gi, '')
				.replace(/<br\s*\/?>/gi, '\n')
				.replace(/\u00a0/g, ' ');

			console.log('Cleaned ' + property + ' to: ' + newValue);

		}

		cards.value.forEach(card => {
			if(card.ID == cardID) {

				card[property] = newValue;
				if (save) { saveCardData(card); }
			}
		})

	}

	// Class handling
	provide('toggleCardClass', toggleCardClass);
	function toggleCardClass(cardID, strClass, options = {}) {

		cards.value.forEach(card => {
			if(card.ID == cardID) {

				const index = card.class.indexOf(strClass);
				if (index === -1) {
					card.class.push(strClass);
				} else{
					card.class.splice(index, 1);
				}
			}
		})

	}

</script>
