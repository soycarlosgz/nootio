<template>
	<header>
		<div class="nav-header">
			<div class="wrapper">
				<a class="logo"><i class="fa-solid fa-note-sticky"></i>Nootio</a>
				<div class="user-area">
					<NoteIcon
						icon-background-color="transparent"
						icon-color="#f1ba2a"
						:class="['level icon']"
						:icon="level_icon">
					</NoteIcon>
					<NoteIcon
						:icon-background-color="user_icon.bg_color"
						:icon-color="user_icon.color"
						:class="['user icon']"
						:icon="user_icon">
					</NoteIcon>
					<a href="/myprofile" class="user-profile">
						Hi {{ username }}</a>
					<i @click="logout" class="logout fa-solid fa-power-off"></i>
				</div>
			</div>
		</div>
		<div class="nav-breadcrumbs">
			<div class="wrapper">
				<div class="breadcrumb" v-for="item in arrBreadcrumbs">
					<a	:href="item.guid"
						v-html="item.title"></a>
				</div>
				<div class="breadcrumb current" @click="toggleEditModal()">
					<NoteIcon
						:key="currentBoardData.icon?.ID"
						v-if="currentBoardData.icon"
						:icon-color="currentBoardData.color"
						:class="['board_icon']"
						:icon="currentBoardData.icon">
					</NoteIcon>
					<span class="board_title"
						v-html="currentBoardData.title"
						:style="'color: ' + currentBoardData.color"
						></span>
				</div>
			</div>
		</div>
  	</header>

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

	import NoteIcon from './components/noteicon.vue';
	import EditModal from './components/dashboard/edit-board-modal.vue';

	import { ref, inject } from 'vue';

	const sessionData = BX;
	const currentBoardData = ref({
		...BI,
		icon: BI.icon ? JSON.parse(BI.icon) : null
	});
	const arrBreadcrumbs = BI.Tree;

	const username = sessionData.display;
	const level = sessionData.level;

	const level_icon = sessionData.level_icon;
	const user_icon = sessionData.user_icon;

	const baseUrl = import.meta.env.VITE_BASE_URL;
	const APIUrl = import.meta.env.VITE_API_URL;

	/* =======================
	*	  EDIT CURRENT BOARD
	*  ======================= */

	const arrIcons = inject('arrIcons');
	const searchIcons = inject('searchIcons');
	const isEditModalOpen = ref(false);
	const oEditingBoard = ref({ ...currentBoardData.value });
	function toggleEditModal() {

		searchIcons('');

		if(isEditModalOpen.value == false ){
			oEditingBoard.value = { ...currentBoardData.value };
		}
		isEditModalOpen.value = !isEditModalOpen.value;
	}

	function changeEditingBoardIcon(icon) {
		oEditingBoard.value.icon = (oEditingBoard.value.icon == icon) ?
			{ ID: null, filename: null } : icon;
	}

	function changeEditingBoardColor(color) {
		oEditingBoard.value.color = color;
	}

	function changeEditingBoardTitle(text){
		oEditingBoard.value.title = text;
	}

	function saveEditBoard() {

		isEditModalOpen.value = false;

		currentBoardData.value.title = oEditingBoard.value.title;
		currentBoardData.value.color = oEditingBoard.value.color;
		currentBoardData.value.icon = {...oEditingBoard.value.icon };

		fetch(APIUrl + "/cards/update", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify(
				{
					ID: oEditingBoard.value.ID,
					title: oEditingBoard.value.title,
					color: oEditingBoard.value.color,
					icon_ID : oEditingBoard.value.icon.ID,
					type: 1,
					top: 0,
					left: 0
				}
			),
		}).then(response => { return response.json();
		}).then(data => {

			let response = data.data;

			if (response.response == 'OK') {
				oEditingBoard.value.guid = response.guid;
			}

		});

	}

	/* =======================
	*	  USERAREA
	*  ======================= */

    function logout() {
		fetch('/auth/logout')
	    .then(() => {
			window.location.href = baseUrl;
	    });
	}

</script>
