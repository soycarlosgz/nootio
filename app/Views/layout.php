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
        	['Open+Sans', [300,400,600]],
        ];

        if($section == 'dashboard'){
			$arrFonts = array_merge($arrFonts,[
				['Lato', [100,300,700,900]],
				['Raleway', [400,700]]
			]);

        }elseif($section == 'board'){
	       	$arrFonts = array_merge($arrFonts,[
				['Knewave', [400]],
				['Bowlby+One+SC', [400]],
				['Bungee',[400]],
				['Jersey+10',[400]],
				['Shadows+Into+Light',[400]],
				['Trade+Winds',[400]]
			]);
        }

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
