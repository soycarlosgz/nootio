<template>

	<HeaderNav></HeaderNav>

	<div id="notebook">
		<div id="toolbox">
			<div class="tools-area">
				<span v-for="tool in toolBox"
					class="item"
				 	:alt="tool.title"
					@mousedown="(e) => createCard(e, tool.ID)">
						<i :class="tool.icon"></i>
				</span>
			</div>
			<div class="trash trashcan" :class="{ 'deleting' : isDeleting }">
				<i class="fa-solid fa-trash-can"></i>
			</div>
		</div>
		<div class="writable-area">

			<Card v-for="card in cards"
				:card
				:key="card.ID"
				@mousedown="(e) => onDragStart(e, card)"
				></Card>

		</div>
	</div>

</template>

<script setup>
	import { ref, provide } from 'vue';

	import HeaderNav from './header.vue';
	import NoteIcon from './components/noteicon.vue';

	import Card from './components/board/card.vue';

	const baseUrl = import.meta.env.VITE_API_URL;

	const toolBox = [
		{
			ID: '1',
			title: 'Note',
			icon: 'fa-regular fa-note-sticky',
		},
		{
			ID: 'header',
			title: 'Header',
			icon: 'fa-solid fa-heading',
			codetype: 9999
		},
		{
			ID: 'link',
			title: 'Link',
			icon: 'fa-solid fa-link',
			codetype: 99999
		},
		{
			ID: 'image',
			title: 'Image',
			icon: 'fa-solid fa-image',
			codetype: 99999
		},
		{
			ID: 'checklist',
			title: 'Checklist',
			icon: 'fa-solid fa-list-ul',
			codetype: 9999
		},
	];

	const cards = ref(CL);

	/*
	* ==============================
	*  		CARD CREATION
	* ==============================
	*/

	function createCard(e, type) {
		var newCard = {
			ID : 'new',
			type : type,
			content: '',
			position_top: -1000,
			position_left: -1000,
			class: [],
			parent_ID : BI.ID,
			color: BC.default
		}

		cards.value.push(newCard);
		onDragStart(e, newCard);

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

		// Add class
		currentMovingCard.value.class.push('moving');

		dragStartInfo.value = {
			initialTop : card.position_top,
			initialLeft : card.position_left,
			insideTop : e.offsetY, // Click position inside element
			insideLeft : e.offsetX, // Click position inside element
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

		// Mouse position on doc - the clicked position inside the card - the header height
		var newTop = e.clientY - dragStartInfo.value.insideTop - dragStartInfo.value.headerHeight,
			newLeft = e.clientX - dragStartInfo.value.insideLeft,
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
	  	currentMovingCard.value.position_left  = newLeft;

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
	provide('updateCard', updateCard);
	function updateCard(cardID, property, newValue) {
		console.log('updating ' + cardID + ' ' + property + ' ' + newValue);

		// clean
		const clean = newValue
		    .replace(/<div>/gi, '\n')
		    .replace(/<\/div>/gi, '')
		    .replace(/<br\s*\/?>/gi, '\n')
		    .replace(/\u00a0/g, ' ');

		console.log(clean);

		cards.value.forEach(card => {
			if(card.ID == cardID) {

				card[property] = clean;
				saveCardData(card);
			}
		})

	}

</script>
