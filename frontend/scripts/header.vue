<template>
	<header>
		<div class="nav-header">
			<div class="wrapper">
				<a class="logo"><i class="fa-solid fa-note-sticky"></i>Nootio</a>
				<div class="user-area">Hi {{ username }}</div>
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

    function editCurrentBoard(){
        if (currentBoardData.value.ID != 0) {
            alert('Editing title of ' + currentBoardData.value.ID + '!!');
        }
    }

</script>
