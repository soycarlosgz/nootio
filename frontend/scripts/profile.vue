<template>

	<div class="wrapper">
		<div class="headline">
			<i class="fa-solid fa-note-sticky logo"></i>
			<h2>My profile: <span>{{ userOriginal.username }}</span></h2>

			<div class="header_links">
				<a :href="'/u/' + userOriginal.public_key" title="Return to dashboard" class="tab">
					<i class="fa-solid fa-house"></i> Return to Dashboard
				</a>
			</div>
		</div>


		<div class="content">

			<loading v-if="isLoading"></loading>

			<div class="sidebar">
				<p @click="currentPage = 0" :class="{ 'active': currentPage == 0 }">General</p>
				<p @click="currentPage = 1" :class="{ 'active': currentPage == 1 }">My icon</p>
				<p @click="currentPage = 2" :class="{ 'active': currentPage == 2 }">Subscription</p>
			</div>
			<div class="page icons" v-if="currentPage == 1">
				<div class="icon_list">
					icon_list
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
	import Loading from './components/loading.vue';

	// Init Variables
	const userOriginal = {
		ID: USR.ID,
		username: USR.username,
		displaytitle: USR.displaytitle,
		level: USR.level,
		email: USR.email,
		google_id: USR.google_id,
		public_key: USR.public_key
	};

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
		Object.assign(userEdit.value, userOriginal);
	}

	// Submit form
	const isLoading = ref(false);
	const isSaved = ref(false);
	const baseUrl = import.meta.env.VITE_API_URL;
	function submit(area = 'general') {

		// Dont do anyuthing if form is not valid
		if(!isDisplayTitleValid.value || !isEmailValid.value ){ return; }

		isLoading.value = true;

		setTimeout(() => {
			isLoading.value = false;
			isSaved.value = true;

			fetch(baseUrl + "/updateProfile", {
				method: "POST",
				headers: {"Content-Type": "application/json",},
				body: JSON.stringify(userEdit.value),
			}).then(response => { return response.json();
			}).then(data => {
				let response = data.data;
				console.log(data);
			});

			setTimeout(() => {
				isSaved.value = false;
			}, 600);

		}, 600);

	}

</script>
