<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<?php

/** @var array $agencia */
/** @var array $info */


if ($info == null) {
	exit;
}
$config = Configure::read('alfainmo');
$img_path = $config ['images.path'];

$imgRoot = $this->Html->url('/img/ficha-tecnica/');
$fotosRoot = $this->Html->url('/files/');

// Información de la agencia
$info_agencia = $agencia['Agencia']['nombre_agencia'] . ' - ' .
	$agencia['Agencia']['nombre_calle'] . ' n. ' . $agencia['Agencia']['numero_calle'] .
	', CP: ' . $agencia['Agencia']['codigo_postal'] . ', ' . $agencia['Agencia']['poblacion'] .
	((!empty($agencia['Agencia']['provincia'])) ? ', ' . $agencia['Agencia']['provincia'] : '') .
	' - ' . $agencia['Agencia']['telefono1_contacto'] . ' - ' . $agencia['Agencia']['email_contacto'];
$descripcion = $this->Inmuebles->printDescripcion($info);

if ($info['Inmueble']['es_venta'] == 't') {
	$precio = $this->Model->getIfExists($info, 'precio_venta', ['format' => 'currency', 'tag' => '']);
} else {
	$precio = '';
}

if ($info['Inmueble']['es_alquiler'] == 't') {
	if ($info['Inmueble']['es_venta'] == 't') {
		$precio .= ' - Renta: ';
	}

	$precio .= $this->Model->getIfExists($info, 'precio_alquiler', ['format' => 'currency', 'tag' => '']);
}

if ($info['Inmueble']['es_traspaso'] == 't') {
	$precio = $this->Model->getIfExists($info, 'precio_traspaso', ['format' => 'currency', 'tag' => '']);
}

$subtipo = $this->Inmuebles->getSubtipo($info);

// Fotos
$imageIndex = 0;
foreach ($info['Imagen'] as $imagen) {
	if ($imagen['tipo_imagen_id'] == '08') {
		$img1 = $this->Inmuebles->getImageIndex($info, 'x', $imageIndex, ['fullpath' => true, 'no_forzar' => true]);
	} else if ($imagen['tipo_imagen_id'] == '98') {
		$img2 = $this->Inmuebles->getImageIndex($info, 'x', $imageIndex, ['fullpath' => true, 'no_forzar' => true]);
	}
	$imageIndex++;
}

if (!isset($img1)) {
	$img1 = $this->Inmuebles->getFirstImage($info, 'x', ['fullpath' => true, 'no_forzar' => true]);
}
if (!isset($img2)) {
	$img2 = $this->Inmuebles->getImageIndex($info, 'x', 1, ['fullpath' => true, 'no_forzar' => true]);
}

// Más datos
$habitaciones = $this->Model->getIfExists($info, 'numero_habitaciones', array('model' => $subtipo, 'tag' => ''));
$banos = $this->Model->getIfExists($info, 'numero_banos', array('model' => $subtipo, 'tag' => ''));
$aseos = $this->Model->getIfExists($info, 'numero_aseos', array('model' => $subtipo, 'tag' => ''));
$anio_construcion = $this->Model->getIfExists($info, 'anio_construccion', array('model' => $subtipo, 'tag' => ''));
$plazas_estacionamiento = $this->Model->getIfExists($info, 'plazas_parking', array('model' => $subtipo, 'tag' => ''));
$gastos_comunidad = $this->Model->getIfExists($info, 'gastos_comunidad', array('model' => $subtipo, 'format' => 'currency', 'tag' => '', 'places' => 2));

if (!empty($info['Inmueble']['ibi'])) {
	$ibi = $info['Inmueble']['ibi'] . ' €';
} else {
	$ibi = '';
}
$piso = $this->Model->getIfExists($info, 'piso', array('model' => $subtipo, 'format' => 'number', 'tag' => ''));
switch ($piso) {
	case 'X0':
		$piso = 'entreplanta';
		break;
	case 'X1':
		$piso = 'semisótano';
		break;
	case 'X2':
		$piso = 'sótano';
		break;
}

$plantas_edificio = $this->Model->getIfExists($info, 'plantas_edificio', array('model' => $subtipo, 'format' => 'number', 'tag' => ''));
if ($subtipo != 'Terreno') {
	$area_const = $this->Model->getIfExists($info, 'area_total_construida', ['model' => $subtipo, 'tag' => '']);
	$area_const .= ' m2. ';

	$area_util = $this->Model->getIfExists($info, 'area_total_util', ['model' => $subtipo, 'tag' => '']);
	$area_parc = $this->Model->getIfExists($info, 'area_parcela', ['model' => $subtipo, 'tag' => '']);
} else {
	$area_const = $this->Model->getIfExists($info, 'area_total', ['model' => $subtipo, 'tag' => '']);
	$area_const .= ' m2. ';
	$area_parc = '';
}
if (!empty($area_parc)) {
	$area_parc .= ' m2.';
}

if (!empty($area_util)) {
	$area_util .= ' m2.';
}

// Variables seguras para JavaScript
$descripcion_js = addslashes($this->Inmuebles->printDescripcion($info));
$referencia_js = addslashes($info['Inmueble']['referencia']);
$precio_js = addslashes($precio);
$info_agencia_js = addslashes($info_agencia);
$img1_js = isset($img1) ? addslashes($img1) : '';
$img2_js = isset($img2) ? addslashes($img2) : '';

if (!empty($area_util)) {
	$area = "M2 Construidos / Útiles: $area_const / $area_util";
} else {
	$area = "M2 Construidos: $area_const";
}
$area_js = addslashes($area);
$area_parc_js = addslashes($area_parc);
$piso_js = addslashes($piso);
$habitaciones_js = addslashes($habitaciones);
$banos_js = addslashes($banos);
$aseos_js = addslashes($aseos);
$anio_construcion_js = addslashes($anio_construcion);
$plazas_estacionamiento_js = addslashes($plazas_estacionamiento);
$plantas_edificio_js = addslashes($plantas_edificio);
$gastos_comunidad_js = addslashes($gastos_comunidad);
$ibi_js = addslashes($ibi);
$descripcion_inmueble_js = addslashes(str_replace(["\n", "\r"], " ", trim($info['Inmueble']['descripcion'])));
$numero_agencia_js = addslashes($info['Inmueble']['numero_agencia']);
$codigo_js = addslashes($info['Inmueble']['codigo']);
?>
<script type="text/javascript">
	/**
	 *
	 * @param doc
	 * @param infoAgencia
	 */
	function addCabecera(doc, infoAgencia) {
		// Añadimos el título del PDF
		doc.addImage('<?php echo $imgRoot ?>ft-pleca-1.png', 'PNG', 6, 6, 200, 30);
		if (infoAgencia) {
			doc.addImage('<?php echo $imgRoot ?>ft-logo.png', 'PNG', 9, 10, 50, 22);
		}

		// Añadimos el contenido del párrafo
		doc.setTextColor('#FFFFFF');
		doc.setFontSize('12');
		doc.text("<?php echo "$descripcion_js" ?>", 150, 16, {
			align: 'center',
			maxWidth: 100
		});
		doc.setFontSize('16');
		doc.text("<?php echo 'REF. ' . $referencia_js . " - $precio_js" ?>", 150, 30, {
			align: 'center',
			maxWidth: 100
		});
	}

	/**
	 *
	 * @param doc
	 * @param infoAgencia
	 */
	function addPie(doc, infoAgencia) {
		doc.addImage('<?php echo $imgRoot ?>blanco-ficha.png', 'PNG', 7, 280, 200, 200);
		if (infoAgencia) {
			doc.setTextColor('#222');
			doc.setFontSize('10');
			doc.text('<?php echo $info_agencia_js ?>', 8, 290,	{'maxWidth': 196, lineHeightFactor: 1.25} );
		}
	}

	function generarFichaTecnica(infoAgencia = true) {

		$("#mensaje").show();

		setTimeout(function() {
			window.jsPDF = window.jspdf.jsPDF

			const COORD_X1 = 7;
			const COORD_X2 = 108;
			const COORD_Y_SUPERFICIES = 140;
			<?php if ($subtipo != 'Terreno') { ?>
			const COORD_Y_ATRIBUTOS = 180;
			<?php } else { ?>
			const COORD_Y_ATRIBUTOS = 160;
			<?php } ?>

			// Creamos un nuevo documento PDF
			var doc = new jsPDF('p', 'mm', 'a4');

			addCabecera(doc, infoAgencia);

			var props, ancho, alto;
			<?php if (isset($img1)) { ?>
			props = doc.getImageProperties('<?php echo $img1_js; ?>');
			ancho = 96;
			alto = props.height * ancho / props.width;
			doc.addImage('<?php echo $img1_js ?>', 'JPEG', 7, 40, ancho, alto);
			<?php } ?>
			<?php if (isset($img2)) { ?>
			props = doc.getImageProperties('<?php echo $img2_js; ?>');
			ancho = 96;
			alto = props.height * ancho / props.width;
			doc.addImage('<?php echo $img2_js ?>', 'JPEG', 108, 40, ancho, alto);
			<?php } ?>

			doc.addImage('<?php echo $imgRoot ?>blanco-ficha.png', 'PNG', 6, 130, 200, 200);

			// SUPERFICIES
			doc.addImage('<?php echo $imgRoot ?>ft-pleca-1.png', 'PNG', 6, COORD_Y_SUPERFICIES, 200, 6);
			doc.setFontSize('10');
			doc.text("CARACTERÍSTICAS", 90, COORD_Y_SUPERFICIES + 4);
			doc.setTextColor('#222');

			<?php if ($subtipo != 'Terreno') {
			if (!empty($area_util)) {
				$area = "M2 Construidos / Útiles: $area_const / $area_util";
			} else {
				$area = "M2 Construidos: $area_const";
			}
			?>
			doc.text('<?php echo $area_js ?>', COORD_X1, COORD_Y_SUPERFICIES + 10);
			<?php if (!empty($area_parc)) { ?>
			doc.text('Terreno: <?php echo $area_parc_js ?>', COORD_X2, COORD_Y_SUPERFICIES + 10);
			<?php } else if (!empty($piso)) { ?>
			doc.text('Piso: <?php echo $piso_js ?>', COORD_X2, COORD_Y_SUPERFICIES + 10);
			<?php } ?>

			doc.text('Habitaciones: <?php echo $habitaciones_js ?>', COORD_X1, COORD_Y_SUPERFICIES + 15);
			doc.text('Baños: <?php echo $banos_js ?>', COORD_X2, COORD_Y_SUPERFICIES + 15);

			doc.text('Aseos: <?php echo $aseos_js ?>', COORD_X1, COORD_Y_SUPERFICIES + 20);
			doc.text('Año de construcción: <?php echo $anio_construcion_js ?>', COORD_X2, COORD_Y_SUPERFICIES + 20);

			doc.text('Plazas de garaje: <?php echo $plazas_estacionamiento_js ?>', COORD_X1, COORD_Y_SUPERFICIES + 25);
			<?php if (!empty($plantas_edificio)) { ?>
			doc.text('Número de plantas: <?php echo $plantas_edificio_js ?>', COORD_X2, COORD_Y_SUPERFICIES + 25);
			<?php } ?>
			//doc.text('Referencia: <?php echo $referencia_js ?>', COORD_X1, COORD_Y_SUPERFICIES + 30);
			<?php if (!empty($gastos_comunidad)) { ?>
			doc.text('Gastos de comunidad: <?php echo $gastos_comunidad_js ?>', COORD_X2, COORD_Y_SUPERFICIES + 30);
			<?php } ?>
			<?php if (!empty($ibi)) { ?>
			doc.text('IBI: <?php echo $ibi_js ?>', COORD_X1, COORD_Y_SUPERFICIES + 30);
			<?php } ?>
			<?php } else { ?>
			doc.text('Terreno: <?php echo $area_const ?>', COORD_X1, COORD_Y_SUPERFICIES + 10);
			//doc.text('Referencia: <?php echo $referencia_js ?>', COORD_X2, COORD_Y_SUPERFICIES + 10);
			<?php if (!empty($ibi)) { ?>
			doc.text('IBI: <?php echo $ibi_js ?>', COORD_X2, COORD_Y_SUPERFICIES + 10);
			<?php } ?>
			<?php } ?>
			doc.setTextColor('#FFF');

			var coord_y_descripcion = COORD_Y_ATRIBUTOS;

			// Titular
			doc.addImage('<?php echo $imgRoot ?>ft-pleca-1.png', 'PNG', 6, coord_y_descripcion, 200, 6);
			doc.text("INFORMACIÓN GENERAL", 85, coord_y_descripcion + 4);

			// Contenido
			doc.setTextColor('#222');
			doc.text('<?php echo $descripcion_inmueble_js ?>', 8, coord_y_descripcion + 10,
				{'maxWidth': 196, lineHeightFactor: 1.25});

			addPie(doc, infoAgencia);

			//
			// PÁGINA 2
			//
			doc.addPage();

			addCabecera(doc, infoAgencia);

			// IMÁGENES
			<?php
			$restoImagenes = [];
			$imageIndex = 0;
			foreach ($info['Imagen'] as $imagen) {
				if ($imagen['tipo_imagen_id'] == '08' || $imagen['tipo_imagen_id'] == '98') {
					$imageIndex++;
					continue;
				}
				$restoImagenes[] = $this->Inmuebles->getImageIndex($info, 'x', $imageIndex, ['fullpath' => true, 'no_forzar' => true]);

				$imageIndex++;
			}
			?>

			var props, ancho, alto;
			<?php
			$coords = [
				['x' => '7', 	'y' => '40'],
				['x' => '108', 	'y' => '40'],
				['x' => '7', 	'y' => '110'],
				['x' => '108', 	'y' => '110'],
				['x' => '7', 	'y' => '180'],
				['x' => '108', 	'y' => '180']
			];
			$i = 0;
			foreach($restoImagenes as $imagen) {
			if ($i == count($coords)) {
			$i = 0;
			?>

			addPie(doc, infoAgencia);
			doc.addPage();
			addCabecera(doc, infoAgencia);
			<?php }

			$imagen_js = addslashes($imagen);
			?>
			props = doc.getImageProperties('<?php echo $imagen_js; ?>');
			ancho = 96;
			alto = props.height * ancho / props.width;

			if (<?php echo $coords[$i]['x'] ?> == 7) {
				doc.addImage('<?php echo $imgRoot ?>blanco-ficha.png', 'PNG', 7, <?php echo $coords[$i]['y'] - 5 ?>, 200, 200);
			}

			doc.addImage('<?php echo $imagen_js ?>', 'JPEG', <?php echo $coords[$i]['x'] ?>, <?php echo $coords[$i]['y'] ?>, ancho, alto);
			<?php
			$i++;
			} ?>

			// PIE DE LA SEGUNDA PÁGINA
			addPie(doc, infoAgencia);

			// Guardamos el PDF
			doc.save("Ficha técnica referencia <?php echo $numero_agencia_js . '-' . $codigo_js ?>.pdf");

			$("#mensaje").hide();
		}, 10);
	}
</script>
