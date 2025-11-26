<template>
	<div class="board" :id="'board_' + board.ID" :key="board.ID"
		@click="goToBoard(board.guid)">

		<div class="board_handles">
			<div class="board_handle" v-for="i in 4"></div>
		</div>

		<div class="board_icon" :style="'background-color:' + board.color">
			<NoteIcon v-if="board.icon.filename"
				icon-class="icon_area"
				:key="board.icon.ID"
				:icon="board.icon">
			</NoteIcon>
		</div>

		<div class="board_content" :style="'font-size:' + fontSize ">{{ board.content}}</div>

		<div class="board_tools">
			<div class="tool board_edit" @click.stop="$emit('edit-click')">
				<i class="fa-regular fa-pen-to-square"></i>
			</div>
			<div class="tool board_delete" @click.stop="$emit('delete-click')">
				<i class="fa-solid fa-trash"></i>
			</div>
		</div>


	</div>
</template>

<script setup>
	import { defineProps, computed } from 'vue';
	import NoteIcon from '../noteicon.vue';

	const { board } = defineProps({
		board: {
			type: Object,
			required: true
		}
	})

	defineEmits(['delete-click'])

	const fontSizeBase = 23;
	const maxCharactersToBase = 29;

	const fontSize = computed(() => {
		var factor = 3, //Lowers 3 per each maxCharactersToBase amount
			size = fontSizeBase;
		if (board.content.length > maxCharactersToBase) {
			size -= Math.floor(board.content.length / maxCharactersToBase) * factor;
		}

		return size + 'px';
	});

	// Go to board
	function goToBoard(){
		window.location.href = document.location.href + '/' + board.guid;
	}
</script>
