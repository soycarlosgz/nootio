<template>
	<div class="wrapper">
		<div class="logo">
			<i class="fa-solid fa-note-sticky"></i>
			<h2>Profile for {{ user.username }}</h2>
		</div>
	</div>
</template>

<script setup>

	import { ref } from 'vue';

const user = ref(USR);

console.log(user.value);

</script>
