<template>

	<HeaderNav></HeaderNav>

	<div class="dashboard-area wrapper">
		<div class="dashboard-nav">
			<div class="add button" @click="toggleCreateModal()"><i class="fa-solid fa-plus"></i></div>

			<span class="sepparator"></span>

			<div class="button" :class="{'selected' : currentActiveFilter == ''}" @click="filterBoards('')"><i class="fa-solid fa-list-ul"></i></div>
			<div class="button" :class="{'selected' : currentActiveFilter == 'a-z'}" @click="filterBoards('a-z')"><i class="fa-solid fa-arrow-up-z-a"></i></div>
			<div class="search" :class="{'selected' : currentActiveFilter == 'search'}">
				<i class="fa-solid fa-magnifying-glass"></i>
				<input type="text" class="filter" v-model="currentFilterSearch" placeholder="Search Boards ..." @click="filterBoards('search')"/>
			</div>
		</div>
		<div class="boards-area">
			<TransitionGroup name="boards-list-animation">
				<Notebook v-for="board in arrFilteredBoards"
					:key="board.ID"
					:board="board"
					@delete-click="toggleDeleteModal(board)"
					@edit-click="toggleEditModal(board)"
				></Notebook>
			</TransitionGroup>
			<div v-if="!arrCurrentBoards.length" class="no_boards_block">
				<span>There are no boards yet on your dashboard!</span>
				<div class="btn" @click="toggleCreateModal()" >Start Here!</div>
			</div>
		</div>
	</div>

	<DeleteModal
		@click-overlay="toggleDeleteModal"
		@click-submit="deleteBoard"
		@click-cancel="toggleDeleteModal"
		:data="currentDeleteBoard"
		:activeStatus="isDeleteModalOpen"></DeleteModal>

	<NewModal
		@click-overlay="toggleCreateModal"
		@click-submit="createBoard"
		@click-cancel="toggleCreateModal"
		@click-changeColor="changeEditingBoardColor"
		@click-changeIcon="changeEditingBoardIcon"
		@click-changeTitle="changeEditingBoardTitle"
		:arrIcons="arrIcons"
		:oNewBoard="oEditingBoard"
		:activeStatus="isAddModalOpen"></NewModal>

	<EditModal
		@click-overlay="toggleEditModal"
		@click-submit="saveEditBoard"
		@click-cancel="toggleEditModal"
		@click-changeColor="changeEditingBoardColor"
		@click-changeIcon="changeEditingBoardIcon"
		@click-changeTitle="changeEditingBoardTitle"
		:arrIcons="arrIcons"
		:oEditingBoard="oEditingBoard"
		:activeStatus="isEditModalOpen"></EditModal>

</template>

<script setup>
	import { ref, watch, computed, provide } from 'vue';

	import HeaderNav from './header.vue';
	import Notebook from './components/home/notebook.vue';
	import NoteIcon from './components/noteicon.vue';

	import DeleteModal from './components/home/delete-board-modal.vue';
	import NewModal from './components/home/new-board-modal.vue';
	import EditModal from './components/home/edit-board-modal.vue';


	// Startup
	const initialBoards = BD;
	const arrIcons = ref([]);
	const arrCurrentBoards = ref(initialBoards);
	const oEditingBoard = ref({});
	const dummyboard = {
		"ID" : 0,
		"content" : '',
		'guid' : '',
		"color": BC.default,
		"icon": {ID : null, filename: null}
	};
	const baseUrl = import.meta.env.VITE_API_URL;


	// Init templateobject for Edit/Create boards
	resetEditingBoard();
	function resetEditingBoard(){
		setTimeout(() => {
			oEditingBoard.value = dummyboard;
		}, "200");
	}

	function initIcons(){
		if (!arrIcons.legth) {
			fetch(baseUrl + "/getIconsList", {
			  method: "GET",
			  headers: {"Content-Type": "application/json",},
			}).then(response => { return response.json();
			}).then(data => {
				arrIcons.value = data.data;
			});
		}
	}

	// Delete board
	const isDeleteModalOpen = ref(false);
	const currentDeleteBoard = ref(dummyboard);

	function toggleDeleteModal(board) {

		if (board) {
			currentDeleteBoard.value = board;
		}
		isDeleteModalOpen.value = !isDeleteModalOpen.value;
	}
	function deleteBoard(){

		toggleDeleteModal();

		fetch(baseUrl + "/deleteCard", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify( { ID: currentDeleteBoard.value.ID }),
		}).then(response => { return response.json();
		}).then(data => {

			setTimeout(() => {
				arrCurrentBoards.value = arrCurrentBoards.value.filter(b => b.ID != currentDeleteBoard.value.ID);
			}, "200");

		});
	}

	// Edit board
	const isEditModalOpen = ref(false);
	function toggleEditModal(board){
		initIcons();
		if(isEditModalOpen.value == false ){
			oEditingBoard.value = board;
		}else{
		  	resetEditingBoard();
		}

		isEditModalOpen.value = !isEditModalOpen.value;
	}

	function saveEditBoard(){

		isEditModalOpen.value = false;

		fetch(baseUrl + "/updateCardData", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify(
				{ ID: oEditingBoard.value.ID,
				content: oEditingBoard.value.content,
				color: oEditingBoard.value.color,
				icon_ID : oEditingBoard.value.icon.ID,
				type: 0,
				position_top: 0,
				position_left: 0}
			),
		}).then(response => { return response.json();
		}).then(data => {

			let response = data.data;
			console.log(data);
			if (response.response == 'OK') {
				oEditingBoard.value.guid = response.guid;
			}
			resetEditingBoard();

		});

	}

	// Create board
	const isAddModalOpen = ref(false);
	function toggleCreateModal() {
		initIcons();
		isAddModalOpen.value = !isAddModalOpen.value;
	}

	function changeEditingBoardIcon(icon) {
		oEditingBoard.value.icon = (oEditingBoard.value.icon == icon) ?
			{ ID: null, filename: null } : icon;
	}

	function changeEditingBoardColor(color) {
		oEditingBoard.value.color = color;
	}

	function changeEditingBoardTitle(text){
		oEditingBoard.value.content = text;
	}

	function createBoard() {

		/* // Fake
		arrCurrentBoards.value.push(
		{
			"ID": Math.floor(Math.random() * 99999),
			"content" : oEditingBoard.value,
			"color": oEditingBoard.value.color,
			"guid" : oEditingBoard.value,
			"icon": oEditingBoard.value.icon
		});
		isAddModalOpen.value = false;
		console.log(arrCurrentBoards.value);*/

		fetch(baseUrl + "/createCard", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify(
				{ content: oEditingBoard.value.content,
				color: oEditingBoard.value.color,
				icon_id : oEditingBoard.value.icon.ID,
				parent_ID : 0,
				type: 0 }
			),
		}).then(response => { return response.json();
		}).then(data => {

			let oSavedBoard = data.data;
			arrCurrentBoards.value.push(
				{
					"ID": oSavedBoard.id,
					"content" : oEditingBoard.value.content,
					"color": oEditingBoard.value.color,
					"guid" : oSavedBoard.guid,
					"icon": oEditingBoard.value.icon
				});
			isAddModalOpen.value = false;
			resetEditingBoard();

		});

	}

	// Filtering dashboard
	const currentFilterSearch = ref('');
	const currentActiveFilter = ref('');
	function filterBoards(filterBy) {

		if (filterBy != 'search') {
			currentActiveFilter.value = (currentActiveFilter.value == filterBy) ? '' : filterBy;
		} else {
			currentActiveFilter.value = (currentFilterSearch.value == '' && currentFilterSearch.value.trim() !== '') ? '' : filterBy;
		}

	}

	const arrFilteredBoards = computed(() => {
		let filtered = arrCurrentBoards.value,
			search = currentFilterSearch.value.toLowerCase();

		if (currentActiveFilter.value == 'search' && currentFilterSearch.value.trim() !== '') {
			filtered = filtered.filter(board =>
				board.content.toLowerCase().includes(search)
			)
		}

		if (currentActiveFilter.value == 'a-z') {
			filtered = [...filtered].sort((a, b) => a.content.localeCompare(b.content))
		}

		return filtered;
	});

	watch(currentFilterSearch, async (newString, oldString) => {
		filterBoards('search');
	})

</script>
