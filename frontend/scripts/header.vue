<template>
	<header>
		<div class="nav-header">
			<div class="wrapper">
				<a class="logo"><i class="fa-solid fa-note-sticky"></i>Nootio</a>
				<a href="/myprofile" class="user-area">Hi {{ username }}</a>
				<i @click="logout" class="logout fa-solid fa-power-off"></i>
			</div>
		</div>
		<div class="nav-breadcrumbs">
			<div class="wrapper">
				<div class="breadcrumb" v-for="item in arrBreadcrumbs">
					<a	:href="item.guid"
						v-html="item.title"></a>
				</div>
				<div class="breadcrumb current">
					<span v-html="currentBoardData.title" @click="editCurrentBoard()"></span>
				</div>
			</div>
		</div>
  	</header>
</template>

<script setup>
	import { ref } from 'vue';

	const sessionData = BX;
	const currentBoardData = ref(BI);
	const arrBreadcrumbs = BI.Tree;

	const username = sessionData.display;

	const baseUrl = import.meta.env.VITE_BASE_URL;

    function editCurrentBoard(){
        if (currentBoardData.value.ID != 0) {
            alert('Editing title of ' + currentBoardData.value.ID + '!!');
        }
    }

    function logout() {
		fetch('/auth/logout')
	    .then(() => {
			window.location.href = baseUrl;
	    });
	}

</script>
