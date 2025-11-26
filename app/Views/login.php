
<?= $this->extend('layout') ?>

<?= $this->section('head') ?>

	<title><?= $title ?></title>
	<meta name="description" content="The small framework with powerful features">
	<link rel="stylesheet" href="<?= base_url('build/assets/'.$section.'.css') ?>">
	<script type="module" src="<?= base_url('build/assets/'.$section.'.js') ?>"></script>

	<!-- Google login -->
	<script src="https://accounts.google.com/gsi/client" async defer></script>

	<script type="text/javascript">
		const GC = '<?= env("GOOGLE_CLIENT_ID") ?>';
	</script>

<?= $this->endSection() ?>


<?= $this->section('body') ?>

<div id="login"></div>

<?= $this->endSection() ?>
