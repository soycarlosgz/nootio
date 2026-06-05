<template>
	<Teleport to="#board">
		<transition name="modal-animation">

			<div v-if="activeStatus" class="modal_area"
				@mousedown.stop>
			    <div class="overlay_popup" @click="cancelForm('overlay')"></div>
				<div class="modal_popup new_modal" @click="isCategoryDropdownOpen = false">
					<div class="popup_header">
						Choose new Icon
						<span class="close_button" @click="cancelForm('cancel')">
					    	<i class="fa-solid fa-xmark" ></i>
						</span>
					</div>

					<div class="popup_content">
						<div class="search_icon_area">
							<i class="fa-solid fa-magnifying-glass"></i>
							<input type="text" v-model="currentSearch">
							<div class="clear-search" @click="doSearch('')">
								<i class="fa-solid fa-arrow-rotate-left"></i>
							</div>
							<div class="icon-dropdown-btn" @click.stop="isCategoryDropdownOpen = !isCategoryDropdownOpen"> Category search <i class="fa-solid fa-caret-down"></i>
								<div class="icon-dropdown" v-if="isCategoryDropdownOpen">
									<div class="icon-dropdown-element" @click="doSearch(cat.text)" v-for="cat in categorySearch">
										{{cat.text}}
									</div>
								</div>
							</div>
						</div>

	                    <div class="icon_select_area">
	                        <NoteIcon v-for="icon in arrIcons"
								:key="icon.ID"
	                            @click="$emit('click-changeIcon', icon)"
	                            :class="['icon_item ', {'selected' : (oEditingIcon.ID == icon.ID)}]"
	                            :icon="icon">
	                        </NoteIcon>
	                    </div>
					</div>

					<div class="popup_footer">
						<div class="popup_submit" @click="submitForm" :disabled="isFormValid">Save</div>
					</div>
				</div>
			</div>

		</transition>
	</Teleport>
</template>

<script setup>
	import { ref, watch, inject } from 'vue';

	import NoteIcon from '../../noteicon.vue';

	const { arrIcons, activeStatus, oEditingIcon } = defineProps({
		arrIcons: {
			type: Array,
			required: true
		},
		oEditingIcon :{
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
		'click-changeIcon',
	]);
	const initialData = ref({
		icon: '',
	});

	const searchIcons = inject('searchIcons');
	const lastSearch = inject('lastSearch');
	const currentSearch = ref(lastSearch.value);

	let searchTimeout = null;
	watch(() => currentSearch.value, (newString, oldString) => {
		clearTimeout(searchTimeout);
		searchTimeout = setTimeout(() => {
			searchIcons(newString);
		}, 300);
	});

	const isCategoryDropdownOpen = ref(false);
	const categorySearch = [
		{ text: 'Letters'},
		{ text: 'Numbers'},
		{ text: 'Symbols'},
		{ text: 'Gaming'},
		{ text: 'Nature'}
	]

	function doSearch(searchStr) {
		const isCategoryDropdownOpen = ref(false);
		currentSearch.value = searchStr;
	}

	function cancelForm(cancelFrom) {

			emit('click-changeIcon', initialData.value.icon);
			isCategoryDropdownOpen.value = false;

			if (cancelFrom == 'overlay') {
				emit('click-overlay');
			} else {
				emit('click-cancel');
			}
		}

	function submitForm() {

		isCategoryDropdownOpen.value = false;

		if(oEditingIcon){
			emit('click-submit');
		}

	}

</script>
