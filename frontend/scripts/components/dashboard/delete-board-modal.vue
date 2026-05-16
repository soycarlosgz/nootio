<template>
	<transition name="modal-animation">
		<div v-show="activeStatus" class="modal_area" @mousedown.stop>
		    <div class="overlay_popup" @click="$emit('click-overlay')"></div>
			<div class="modal_popup delete_board">
				<div class="popup_header">
					Are you sure you want to delete this Board?
					<span class="close_button" @click="$emit('click-cancel')">
				    	<i class="fa-solid fa-xmark" ></i>
					</span>

					<span class="trash_icon">
	    				<i class="fa-solid fa-trash"></i>
					</span>
				</div>

				<div class="popup_content">
					<div class="board">

						<div class="board_handles">
							<div class="board_handle" v-for="i in 4"></div>
						</div>

						<div class="board_icon" :style="'background-color:' + data.color">
							<NoteIcon v-if="data.icon.ID"
								:key="data.icon.ID"
								class="icon_area"
								:icon="data.icon">
							</NoteIcon>
						</div>

						<div class="board_content">{{ data.title}}</div>

					</div>
				</div>

				<div class="popup_footer">
					<div class="popup_submit" @click="$emit('click-cancel')">No</div>
					<div class="popup_submit delete" @click="$emit('click-submit')">Delete</div>
				</div>
			</div>
		</div>
	</transition>
</template>

<script setup>

import NoteIcon from '../noteicon.vue';

const { data, activeStatus } = defineProps({
	data: {
	    type: Object,
	    required: true
  	},
	activeStatus: {
	    type: Boolean,
	    required: true}
  	});

defineEmits(['click-overlay', 'click-submit', 'click-cancel']);

</script>
