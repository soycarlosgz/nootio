<template>

	<div class="wrapper">
		<div class="headline">
			<NoteIcon
				:icon-background-color="userBase.icon.bg_color"
				:icon-color="userBase.icon.color"
				:class="['user icon']"
				:icon="userBase.icon">
			</NoteIcon>
			<h2>{{ userBase.displaytitle }} <span>{{ userBase.username }}</span></h2>

			<div class="header_links">
				<a :href="'/u/' + userBase.public_key" title="Return to dashboard" class="tab">
					<i class="fa-solid fa-house"></i> My Dashboard
				</a>
			</div>
		</div>


		<div class="content">

			<loading v-if="isLoading"></loading>

			<div class="sidebar">
				<div @click="currentPage = 0" class="item"
					:class="{ 'active': currentPage == 0 }">General</div>
				<div @click="currentPage = 1" class="item"
					:class="{ 'active': currentPage == 1 }">My icon</div>
				<div @click="currentPage = 2" class="item"
					:class="{ 'active': currentPage == 2 }">Subscription</div>
			</div>
			<div class="page icons" v-if="currentPage == 1">
				<div class="icon_list">
					<fieldset class="fieldset">
						<label>Colors:</label>
						<div class="color_area">
							<div class="color_item" :class="{'active' : color == currentSelectedColor}"
								v-for="color in iconColors"
								:style="{'background-color' : color}"
							></div>
						</div>
					</fieldset>
					<fieldset class="fieldset">
						<label>Background:</label>
						<div class="bg_area">
							<div class="color_item" :class="{'active' : color == currentSelectedBackground}"
								v-for="color in iconBackgrounds"
								:style="{'background-color' : color}"
							></div>
						</div>
					</fieldset>
					<fieldset class="fieldset">
						<label>Icons:</label>
						<div class="icons_area">
							<NoteIcon v-for="icon in icons"
								:class="['user icon', {'active' : icon.ID == userBase.icon.ID}]"
								icon-color="#333"
								:icon="icon">
							</NoteIcon>
						</div>
					</fieldset>
				</div>
				<div class="footer_area">
					<div class="btn submit" @click="submit('icon')">Submit</div>
					<div class="btn reset" @click="reset">Reset</div>
				</div>
			</div>
			<div class="page sub" v-else-if="currentPage == 2">
				Subscription
			</div>
			<div class="page general" v-else>
				<fieldset class="fieldset">
					<label>Username:</label>
					<input type="text" v-model="userOriginal.username" disabled>
				</fieldset>
				<fieldset :class="['fieldset', {'invalid' : !isDisplayTitleValid}]">
					<label>Display Title:</label>
					<input type="text" v-model="userEdit.displaytitle">
				</fieldset>
				<fieldset :class="['fieldset', {'invalid' : !isEmailValid}]">
					<label>Email:</label>
					<input type="text" v-model="userEdit.email">
				</fieldset>
				<fieldset class="fieldset google" v-if="userOriginal.google_id">
					<i class="fa-brands fa-google"></i>
					<i class="fa-solid fa-check"></i>
				</fieldset>
				<div class="footer_area">
					<i class="fa-solid fa-check saved" v-if="isSaved"></i>
					<div
						:class="['btn submit', {'invalid' : !(isDisplayTitleValid && isEmailValid)}]"
						@click="submit('general')">Submit</div>
					<div
						:class="['btn reset']"
						@click="reset">Reset</div>
				</div>
			</div>
		</div>
	</div>

</template>

<script setup>

	import { ref, watch } from 'vue';

	import NoteIcon from './components/noteicon.vue';
	import Loading from './components/loading.vue';

	// Init Variables
	const icons = IC;
	const iconColors = ICC;
	const iconBackgrounds = ICB;
	const userOriginal = {
		ID: USR.ID,
		username: USR.username,
		displaytitle: USR.displaytitle,
		level: USR.level,
		email: USR.email,
		google_id: USR.google_id,
		public_key: USR.public_key,
		icon: USR.icon
	};

	const userBase = ref({ ...userOriginal });
	const userEdit = ref({ ...userOriginal });
	const currentPage = ref(0);

	// Validating Display Title
	const isDisplayTitleValid = ref(true);
	watch( () => userEdit.value.displaytitle, (newVal, oldVal) => {

		isDisplayTitleValid.value = false;
		if(newVal.length > 6){
			isDisplayTitleValid.value = true;
		}

	});

	// Validating email
	const isEmailValid = ref(true);
	watch( () => userEdit.value.email, (newVal, oldVal) => {

		isEmailValid.value = false;
		const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
		if( emailRegex.test(newVal) ){
			isEmailValid.value = true;
		}

	});

	// Reset form
	function reset() {
		Object.assign(userEdit.value, userBase.value);
	}

	// Submit form
	const isLoading = ref(false);
	const isSaved = ref(false);
	const baseUrl = import.meta.env.VITE_API_URL;
	function submit(area = 'general') {

		// Dont do anyuthing if form is not valid
		if(!isDisplayTitleValid.value || !isEmailValid.value ){ return; }

		isLoading.value = false;
		isSaved.value = true;

		fetch(baseUrl + "/updateProfileData", {
			method: "POST",
			headers: {"Content-Type": "application/json",},
			body: JSON.stringify(userEdit.value),
		}).then(response => { return response.json();
		}).then(data => {
			let response = data.data;
			console.log(data);
			isSaved.value = false;
			Object.assign(userBase.value, userEdit.value);
		});

	}

	const currentSelectedColor = ref(USR.icon.color);
	const currentSelectedBackground = ref(USR.icon.bg_color);
	const currentSelectedIcon = ref(USR.icon.ID);

</script>
