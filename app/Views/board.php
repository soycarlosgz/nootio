<?= $this->extend('layout') ?>

<?= $this->section('head') ?>

	<title><?= $title ?></title>
	<meta name="description" content="The small framework with powerful features">
	<link rel="stylesheet" href="<?= base_url('build/assets/'.$section.'.css') ?>">
	<script type="module" src="<?= base_url('build/assets/'.$section.'.js') ?>"></script>

	<script type="text/javascript">
		const BX = <?= json_encode($session) ?>;
		const BC = <?= json_encode($noteColors) ?>;
		const BI = <?= json_encode($currentBoardData) ?>;
		const BD = <?= json_encode($boards) ?>;
		const CL = <?= json_encode($cardList) ?>;
		const TB = <?= json_encode($toolbox) ?>;
	</script>

<?= $this->endSection() ?>


<?= $this->section('body') ?>

<div id="board"></div>

<?= $this->endSection() ?>
