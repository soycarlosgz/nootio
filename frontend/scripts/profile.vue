<template>

	<div class="wrapper">
		<div class="headline">
			<i class="fa-solid fa-note-sticky logo"></i>
			<h2>Profile for <span>{{ userOriginal.username }}</span></h2>
			<a :href="'/u/' + userOriginal.public_key" title="Return to dashboard">
				<i class="fa-solid fa-circle-chevron-left"></i>
			</a>
		</div>


		<div class="content">

			<loading v-if="isloading"></loading>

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
				<fieldset class="fieldset">
					<label>Display Title:</label>
					<input type="text" v-model="userEdit.displaytitle">
				</fieldset>
				<fieldset class="fieldset">
					<label>Email:</label>
					<input type="text" v-model="userEdit.email">
				</fieldset>
				<fieldset class="fieldset google" v-if="userOriginal.google_id">
					<i class="fa-brands fa-google"></i>
					<i class="fa-solid fa-check"></i>
				</fieldset>
				<div class="footer_area">
					<i class="fa-solid fa-check saved" v-if="isSaved"></i>
					<div class="btn submit" @click="submit('general')">Submit</div>
					<div class="btn reset" @click="reset">Reset</div>
				</div>
			</div>
		</div>
	</div>

</template>

<script setup>

	import { ref } from 'vue';
	import Loading from './components/loading.vue';

	const userOriginal = {
		ID: USR.ID,
		username: USR.username,
		displaytitle: USR.displaytitle,
		level: USR.level,
		email: USR.email,
		google_id: USR.google_id,
		public_key: USR.public_key
	};

	//const userUpdate = ref(USR)
	const userEdit = ref({ ...userOriginal });
	const currentPage = ref(0);

	const isloading = ref(false);
	const isSaved = ref(false);

	console.log(USR);
	console.log(userEdit.value)

	function reset() {
		Object.assign(userEdit.value, userOriginal);
	}

	function submit(area = 'general') {

		isloading.value = true;

		setTimeout(() => {
			isloading.value = false;
			isSaved.value = true;

			setTimeout(() => {
				isSaved.value = false;
			}, 600);
		}, 600);

	}

</script>
