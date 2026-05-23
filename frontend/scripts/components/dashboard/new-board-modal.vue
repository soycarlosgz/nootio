<template>
	<transition name="modal-animation">
		<div v-show="activeStatus" class="modal_area" @mousedown.stop>
		    <div class="overlay_popup" @click="$emit('click-overlay')"></div>
			<div class="modal_popup new_modal" :style="{ 'border-color' : oNewBoard.color }">
				<div class="popup_header">
					Create a new <span class="encore" :style="'color:' + oNewBoard.color">Board</span>
					<span class="close_button" @click="$emit('click-cancel')">
				    	<i class="fa-solid fa-xmark" ></i>
					</span>
				</div>

				<div class="popup_content">
					<div class="fieldset">
	                    <div class="label">Board Colors:</div>
	                    <div class="selectable_options">
	                        <div v-for="color in boardColors" class="color_select"
	                            :style="'background-color:' + color" @click="$emit('click-changeColor', color)"
	                            :class="{'selected' : color == oNewBoard.color}"
	                        >
	                            <i class="fa-solid fa-check"></i>

	                        </div>
	                    </div>
	                </div>
					<div class="fieldset">
	                    <div class="label">Icon:</div>
	                    <div class="icon_select_area">
	                        <NoteIcon v-for="icon in arrIcons"
								:key="icon.ID"
	                            @click="$emit('click-changeIcon', icon)"
	                            :class="['icon_item ', {'selected' : (oNewBoard.icon.ID == icon.ID)}]"
	                            :icon="icon">
	                        </NoteIcon>
	                    </div>
	                </div>
	                <div class="fieldset">
	                    <div class="label">Board title:</div>
	                    <input type="text" v-model="currentTitle">
	                    <div class="popup_error" v-if="!isTitleValid && currentTitle.length">
	                        Board name must contain only characters and be bigger than 2 characters.
	                    </div>
	                </div>
				</div>

				<div class="popup_footer">
					<div class="popup_submit" @click="submitForm" :disabled="isFormValid">Create</div>
				</div>
			</div>
		</div>
	</transition>
</template>

<script setup>
	import { ref, watch } from 'vue';

	import NoteIcon from '../noteicon.vue';

	const { activeStatus, oNewBoard } = defineProps({
		arrIcons: {
			type: Array,
			required: true
		},
		oNewBoard :{
			type: Object,
			required: true
		},
		activeStatus: {
		    type: Boolean,
		    required: true
		}
	});

	const emit = defineEmits([
		'click-overlay',
		'click-submit',
		'click-cancel',
		'click-changeColor',
		'click-changeIcon',
		'click-changeTitle'
	]);

	const boardColors = BC.boards;
	const currentTitle = ref('');
	const isTitleValid = ref(false);

	watch(currentTitle, (newString, oldString) => {
		let isValid = true;

		isValid = (/^[A-Za-z0-9 ]+$/.test(newString)); // Characters test
		isValid = (newString.trim().length >= 2) ? isValid : false; // Length Test

		isTitleValid.value = isValid;

		if(isTitleValid.value){
			emit('click-changeTitle', newString.trim());
		}

	})

	function submitForm(){

		if(isTitleValid.value){
			emit('click-submit');
		}

	}

</script>
