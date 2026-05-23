<template>
	<transition name="modal-animation">
		<div v-show="activeStatus" class="modal_area" @mousedown.stop>
		    <div class="overlay_popup" @click="cancelForm('overlay')"></div>
			<div class="modal_popup new_modal" :style="{ 'border-color' : oEditingBoard.color }">
				<div class="popup_header">
					Editing "<span class="encore" :style="'color:' + oEditingBoard.color">{{ initialData.title }}</span>"
					<span class="close_button" @click="cancelForm('cancel')">
				    	<i class="fa-solid fa-xmark" ></i>
					</span>
				</div>

				<div class="popup_content">
					<div class="fieldset">
	                    <div class="label">Board Colors:</div>
	                    <div class="selectable_options">
	                        <div v-for="color in boardColors" class="color_select"
	                            :style="'background-color:' + color" @click="$emit('click-changeColor', color)"
	                            :class="{'selected' : color == oEditingBoard.color}"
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
	                            :class="['icon_item ', {'selected' : (oEditingBoard.icon.ID == icon.ID)}]"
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
					<div class="popup_submit" @click="submitForm" :disabled="isFormValid">Save</div>
				</div>
			</div>
		</div>
	</transition>
</template>

<script setup>
	import { ref, watch } from 'vue';

	import NoteIcon from '../noteicon.vue';

	const { activeStatus, oEditingBoard } = defineProps({
		arrIcons: {
			type: Array,
			required: true
		},
		oEditingBoard :{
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
	const initialData = ref({
		title: '',
		icon: '',
		color: ''
	});

	const currentTitle = ref('');
	const isTitleValid = ref(false);

	watch(() => activeStatus, (newString, oldString) => {
		if (newString == true) {
			initialData.value = {
				title: oEditingBoard.title,
				color: oEditingBoard.color,
				icon: JSON.parse(JSON.stringify(oEditingBoard.icon))
			};
			currentTitle.value = oEditingBoard.title;
		}
	});

	watch(currentTitle, (newString, oldString) => {
		let isValid = true;

		isValid = (/^[A-Za-z0-9 ]+$/.test(newString)); // Characters test
		isValid = (newString.trim().length >= 2) ? isValid : false; // Length Test

		isTitleValid.value = isValid;

		if(isTitleValid.value){
			emit('click-changeTitle', newString.trim());
		}

	})

	function cancelForm(cancelFrom) {
		emit('click-changeColor', initialData.value.color);
		emit('click-changeIcon', initialData.value.icon);
		emit('click-changeTitle', initialData.value.title);

		if (cancelFrom == 'overlay') {
			emit('click-overlay');
		} else {
			emit('click-cancel');
		}
	}

	function submitForm(){

		if(isTitleValid.value){
			emit('click-submit');
		}

	}

</script>
