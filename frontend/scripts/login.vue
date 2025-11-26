<template>
	<div class="wrapper">
		<div class="form">

			<div class="logo">
				<i class="fa-solid fa-note-sticky"></i>
				<h2>Login</h2>
			</div>

			<google-login></google-login>

			<div class="copy">
				Se aplican los <a href="https://policies.google.com/terms" target="_BLANK">términos de servicio</a> y la <a href="https://policies.google.com/privacy" target="_BLANK">política de privacidad</a> de Google.
			</div>

		</div>
	</div>
</template>

<script setup>

	import { ref } from 'vue';

	import googleLogin from './login/googleLogin.vue';

</script>
