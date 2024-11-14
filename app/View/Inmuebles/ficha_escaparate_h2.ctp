<?php
$config = Configure::read('alfainmo');
$img_path = $config ['images.path'];
$rtf_file = 'ficha-escaparate-' . $orientacion . '-' . $info['Inmueble']['numero_agencia'] . '-' . $info['Inmueble']['codigo'] . '.rtf';

header('Content-Disposition: attachment; filename="' . $rtf_file . '"');

App::import('Vendor', 'phprtflite', array('file' => 'phprtf' . DS . 'PHPRtfLite.php'));

PHPRtfLite::registerAutoloader();
$rtf = new PHPRtfLite();
$rtf->setLandscape();

$rtf->setMarginLeft(1);
$rtf->setMarginRight(1);
$rtf->setMarginTop(1);
$rtf->setMarginBottom(1);

$sect = $rtf->addSection();

$centerFormat = new PHPRtfLite_ParFormat('center');
$font = new PHPRtfLite_Font(16, 'Arial');

$sect->addImage(realpath('img/cab-ficha-escaparate.png'), $centerFormat, 19);

$sect->writeText('<br>');
$sect->writeText('Referencia ' . $info['Inmueble']['referencia'], new PHPRtfLite_Font(16, 'Arial'), $centerFormat);
$sect->writeText('<hr>');
$paragraph = new PHPRtfLite_ParFormat();
$paragraph->setTextAlignment('center');

/**
 * TABLA DE IMÁGENES
 */
$table = $sect->addTable();
$table->addRow();
$table->addColumnsList([14, 6, 7]);

$left_cell = $table->getCell(1, 1);
$right_cell = $table->getCell(1, 2);
$last_cell = $table->getCell(1, 3);

$left_cell->setCellPaddings(0.2, 0.2, 0.2, 0.2);
$right_cell->setPaddingLeft(0.2);
$last_cell->setPaddingLeft(0.2);

// Foto 1
$img = $img_path . $this->Inmuebles->getFirstImage($info, 'm', array('nohtml' => true, 'no_forzar' => true));
if (file_exists($img)) {
	$image = $left_cell->addImage($img);
	$image->setWidth(13.5);
}

// Foto 2
$img = $img_path . $this->Inmuebles->getImageIndex($info, 'm', 1, array('nohtml' => true, 'no_forzar' => true));
if (file_exists($img)) {
	$image = $right_cell->addImage($img);
	$image->setWidth(5.8);
}

// Foto 3
$img = $img_path . $this->Inmuebles->getImageIndex($info, 'm', 2, array('nohtml' => true, 'no_forzar' => true));
if (file_exists($img)) {
	$right_cell->writeText('<br><br>');
	$image = $right_cell->addImage($img);
	$image->setWidth(5.8);
}

$subtipo = $this->Inmuebles->getSubtipo($info);

$lines = [];
$lines[] = $this->Model->getIfExists($info, 'anio_construccion', array('label' => 'A&ntilde;o de construcci&oacute;n:', 'model' => $subtipo, 'format' => 'number'));
$lines[] = $this->Model->getIfExists($info, 'area_total_construida', array('label' => 'M2 Construidos:', 'model' => $subtipo, 'format' => 'area'));
$lines[] = $this->Model->getIfExists($info, '["' . $subtipo . '"]["PlantaPiso"]["description"]', array('label' => 'Piso:', 'model' => 'expression'));
$lines[] = $this->Model->getIfExists($info, 'numero_habitaciones', array('label' => 'Habitaciones:', 'model' => $subtipo));
$lines[] = $this->Model->getIfExists($info, 'numero_banos', array('label' => 'Ba&ntilde;os:', 'model' => $subtipo));
$lines[] = $this->Model->getIfExists($info, 'numero_aseos', array('label' => 'Aseos:', 'model' => $subtipo));
$lines[] = $this->Model->getIfExists($info, 'numero_ascensores', array('label' => 'Ascensores:', 'model' => $subtipo));

$lines[] = $this->Model->getBooleans($info, [
		'con_piscina' => 'piscina',
		'con_parking' => 'parking',
		'con_areas_verdes' => 'áreas verdes',
		'con_zonas_infantiles' => 'zona de juego infantil',
		'con_trastero' => 'trastero'], ['model' => $subtipo, 'label' => 'Con ']);

$lines[] = $this->Model->getIfExists($info, '["' . $subtipo . '"]["TipoSuelo"]', array('label' => 'Suelos:', 'model' => 'expression'));
$lines[] = $this->Model->getIfExists($info, '["' . $subtipo . '"]["TipoPuerta"]', array('label' => 'Puertas:', 'model' => 'expression'));
$lines[] = $this->Model->getIfExists($info, '["' . $subtipo . '"]["TipoVentana"]', array('label' => 'Ventanas:', 'model' => 'expression'));

$lines[] = $this->Model->getBooleans($info, [
		'["' . $subtipo . '"]["TipoCalefaccion"]["description"]' => 'calefacción',
		'["' . $subtipo . '"]["TipoAA"]["description"]' => 'aire acondicionado ',
		'["' . $subtipo . '"]["TipoAguaCaliente"]["description"]' => 'agua caliente',
		'["' . $subtipo . '"]["TipoTendedero"]["description"]' => 'tendedero',
		'["' . $subtipo . '"]["TipoEquipamiento"]["description"]' => ''], ['model' => 'expression', 'label' => 'Equipamiento: ']);

$format = new PHPRtfLite_ParFormat('left');
$font = new PHPRtfLite_Font(10, 'Arial');

foreach ($lines as $line) {
	if (!empty($line)) {
		$last_cell->writeText('- ' . strip_tags($line) . '<br>', $font, $format);
	}
}

// Precio
$precios = [];

if ($info['Inmueble']['es_venta'] == 't') {
	$precios[] = 'Precio de venta: ' . $this->Number->format((float) $info['Inmueble']['precio_venta'], ['places' => 0, 'before' => false, 'thousands' => '.']);
}
if ($info['Inmueble']['es_alquiler'] == 't') {
	$precios[] = 'Precio de alquiler: ' . $this->Number->format((float) $info['Inmueble']['precio_alquiler'], ['places' => 0, 'before' => false, 'thousands' => '.']);
}
if ($info['Inmueble']['es_traspaso'] == 't') {
	$precios[] = 'Precio de traspaso: ' . $this->Number->format((float) $info['Inmueble']['precio_traspaso'], ['places' => 0, 'before' => false, 'thousands' => '.']);
}
if (!empty($info['Inmueble']['ibi'])) {
	$precios[] = 'IBI: ' . $this->Number->format((float) $info['Inmueble']['ibi'], ['places' => 0, 'before' => false, 'thousands' => '.']) . ' €';
}

$table = $sect->addTable();
$table->addRow();
$table->addColumnsList([3, 16, 2, 1, 5]);

$tit_cell = $table->getCell(1, 2);
$ico_cell = $table->getCell(1, 3);
$calif_cell = $table->getCell(1, 5);

$tit_cell->setCellPaddings(0.2, 0.2, 0.2, 0.2);
$ico_cell->setCellPaddings(0.2, 0.2, 0.2, 0.2);
$calif_cell->setCellPaddings(0.2, 0.2, 0.2, 0.2);

$tit_cell->writeText($this->Inmuebles->printDescripcion($info) . '<br>', new PHPRtfLite_Font(14, 'Arial'), $centerFormat);
$tit_cell->writeText(implode(' | ', $precios), new PHPRtfLite_Font(16, 'Arial'), $centerFormat);

// Si existe una etiqueta energética, la muestra
if (file_exists($certificado)) {
	$image = $calif_cell->addImage($certificado);
	$image->setWidth(6);
}

$table = $sect->addTable();
$table->addRow();
$table->addColumnsList([3, 24]);

$left_cell = $table->getCell(1, 1);
$right_cell = $table->getCell(1, 2);

$url = $urlWeb = 'https://' . $agencia['Agencia']['web'] . '/referencia/?id=' . $info['Inmueble']['id'] . '&amp;ref=' . $info['Inmueble']['numero_agencia'] . 'I' . $info['Inmueble']['codigo'];
$img = $left_cell->addImage($this->Inmuebles->getQRImageFile($url));
$img->setWidth(2);

$right_cell->writeText('<hr><br>Hoja informativa. No incluidos gastos de Escrituración, Registro e Impuestos.'
                 . ' El comprador solo pagará honorarios si figura así expresamente en el apartado descripción. Los arrendadores tienen la obligación legal'
                 . ' de efectuar el depósito de la fianza legal ante el organismo autonómico que corresponda.'
                 . ' Para estas y otras informaciones ver aviso legal.', new PHPRtfLite_Font(7, 'Arial'), $paragraph);

$rtf->sendRtf($rtf_file);
