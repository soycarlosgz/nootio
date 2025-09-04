<!doctype html>
<html>
<head>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link href="<?= base_url('fontawesome/css/fontawesome.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('fontawesome/css/brands.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('fontawesome/css/solid.css') ?>" rel="stylesheet" />
    <link href="<?= base_url('fontawesome/css/regular.css') ?>" rel="stylesheet" />
    <!-- / Font Awesome -->

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php
        $strFonts = '';
        $arrFonts = [
                ['Open+Sans', [400,600]],
                ['Lato', [100,300,700,900]],
                ['Raleway', [400,700]]
        ];

        foreach ($arrFonts as $key => $font) {
            $strFonts .= 'family=' . $font[0] . ':wght@' . implode(';', $font[1]) . '&';
        }
    ?>
    <link href="https://fonts.googleapis.com/css2?<?= $strFonts ?>display=swap" rel="stylesheet">
    <!-- / Google Fonts -->

    <?= $this->renderSection('head') ?>

</head>
<body>
    <?= $this->renderSection('body') ?>
</body>
</html>