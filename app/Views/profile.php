
<?= $this->extend('layout') ?>

<?= $this->section('head') ?>

	<title><?= $title ?></title>
	<meta name="description" content="The small framework with powerful features">
	<link rel="stylesheet" href="<?= base_url('build/assets/'.$section.'.css') ?>">
	<script type="module" src="<?= base_url('build/assets/'.$section.'.js') ?>"></script>

	<!-- Google login -->
	<script src="https://accounts.google.com/gsi/client" async defer></script>

	<script type="text/javascript">
		const USR = <?= json_encode($user) ?>;
		const IC = <?= json_encode($icons) ?>;
		const ICC = <?= json_encode($icon_colors) ?>;
		const ICB = <?= json_encode($icon_background_colors) ?>;
	</script>

<?= $this->endSection() ?>


<?= $this->section('body') ?>

<div id="profile"></div>

<?= $this->endSection() ?>
