<?php
ini_set('display_errors', 1);
phpinfo();

die;
include 'include/config.php';
include 'include/class.dbUtil.php';
include 'include/class.encryptUtils.php';

if (!isset($_REQUEST['ean8']) || (!isset($_REQUEST['id_cambio']) && !isset($_REQUEST['ampliar']) )) {
	echo "<h1>Par&aacute;metros no v&aacute;lidos</h1>";
	exit;
}

$ampliar = isset($_REQUEST['ampliar']) && strtoupper($_REQUEST['ampliar']) == 'S';
$id_cambio = $_REQUEST['id_cambio'];
$old_ean8 = $_REQUEST['ean8'];

ini_set('display_errors', 1);

session_start();
setlocale(LC_ALL, "es_ES");

require __DIR__.'/vendor/autoload.php';
use Spipu\Html2Pdf\Html2Pdf;

$html2pdf = new Html2Pdf('P', 'A4', 'es');

ob_start();
include(dirname(__FILE__) . '/res/generarcheque.php');
$content = ob_get_clean();
$html2pdf->writeHTML($content);
$html2pdf->output();
