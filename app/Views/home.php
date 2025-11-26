
<?= $this->extend('layout') ?>

<?= $this->section('head') ?>

	<title><?= $title ?></title>
	<meta name="description" content="The small framework with powerful features">
	<link rel="stylesheet" href="<?= base_url('build/assets/'.$section.'.css') ?>">

<?= $this->endSection() ?>


<?= $this->section('body') ?>

<header>
	<div class="wrapper">
		<div class="logo">Logo</div>
		<div class="userarea">
			<a href="/login" class="login btn"> Login </a>
		</div>
	</div>
</header>

<section id="hero">hero<section>
<section id="something1">something1<section>
<section id="something2">something2<section>
<section id="somethin3">somethin3<section>

<footer>
	Copy, terms, privacy and bla bla bla
</footer>

<?= $this->endSection() ?>
