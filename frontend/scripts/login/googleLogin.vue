<template>
	<div id="google">
		<div id="g_id_onload"
             :data-client_id="googleClientID"
             data-callback="handleCredentialResponse"
             >
        </div>
		<div class="g_id_signin" id="googleBtn"
			data-width="360"
		></div>
	</div>
</template>

<script setup>
	import { ref, useTemplateRef, computed } from "vue";

	const googleClientID = GC;
	const baseUrl = import.meta.env.VITE_BASE_URL;

	function handleCredentialResponse(response) {

        // response.credential is a JWT from Google
        // console.log("JWT ID token:", response.credential);

        fetch('/auth/googleFrontend', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ token: response.credential })
        })
        .then(res => res.json())
        .then(data => {
           	console.log(data);
			if (data.success) {
				window.location.href = baseUrl + '/u/' + data.public_key;
			} else {
				alert('error');
			}
        });
    }
    // Expose callback to global
    window.handleCredentialResponse = handleCredentialResponse;

</script>
