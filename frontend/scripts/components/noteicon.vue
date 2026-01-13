<template>
	<span
		:class="iconClass"
		:style="{'color': iconColor}"
		v-html="svgContent"
	></span>
</template>

<script setup>

import { ref } from 'vue';

/*
    1.- Only use svg part of svg
    2.- Remove width and height
    3.- Add fill="currentcolor" to make it css editable
*/

const props = defineProps({
	iconClass: String,
	icon: Object,
	iconColor: String
})

const svgContent = ref('');
const reader = new FileReader();

const baseUrl = import.meta.env.VITE_BASE_URL;

fetch(baseUrl + '/assets/icons/'+props.icon.filename+'.svg')
    .then(response => response.text())
    .then(data => { svgContent.value = data });

</script>
