<?php

/**
 * Created by PhpStorm.
 * User: dmonje
 * Date: 16/04/14
 * Time: 09:39
 */
define('IMAGEN_X', 1500);

class NoauthController extends Controller {

    public $uses = array('Documento', 'Inmueble');
    public $helpers = array('Inmuebles');
    private static $tiposInmueble = array(
        '01' => 'piso',
        '02' => 'chalet',
        '03' => 'local',
        '04' => 'oficina',
        '05' => 'garaje',
        '06' => 'terreno',
        '07' => 'nave',
        '08' => 'otro');
    private static $calidadPrecio = array(
        '01' => 'muy bien',
        '02' => 'normal',
        '03' => 'caro');

    function beforeFilter() {
        Configure::load('alfainmo');
        App::import('Vendor', 'ImageTool');
    }

    private function createThumb($origFile, $thumbFile, $thumbWidth) {

        if (empty($origFile) || !file_exists($origFile)) {
            return;
        }

        $img = imagecreatefromjpeg($origFile);

        if ($img === false) {
            return;
        }

        $width = imagesx($img);
        $height = imagesy($img);

        $new_width = $thumbWidth;
        $new_height = floor($height * ( $thumbWidth / $width ));

        $tmp_img = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($tmp_img, $img, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        imagejpeg($tmp_img, $thumbFile, 90);
    }

    /**
     * @param $letra1
     * @param $consumo
     * @param $letra2
     * @param $emisiones
     *
     * @return false|int
     */
    public function certificado($letra1 = '', $consumo = '', $letra2 = '', $emisiones = '') {
        $config = Configure::read('alfainmo');
        $folder = $config ['images.path'];

        $this->layout = null;
        $this->autoRender = false;

        $coordsX = [690, 900];
        $coordsY = ['A' => 150, 'B' => 250, 'C' => 350, 'D' => 450, 'E' => 550, 'F' => 650, 'G' => 750];

        $image = imagecreatefrompng($folder . 'etiqueta-calificacion-energetica.png');
        $negro = imagecolorallocate($image, 0x00, 0x00, 0x00);
        $blanco = imagecolorallocate($image, 0xFF, 0xFF, 0xFF);

        if (isset($coordsY[$letra1])) {
            $poligono = [
                0 + $coordsX[0] - 40, 0 + $coordsY[$letra1] - 15,
                20 + $coordsX[0] - 40, -30 + $coordsY[$letra1] - 15,
                180 + $coordsX[0] - 40, -30 + $coordsY[$letra1] - 15,
                180 + $coordsX[0] - 40, 30 + $coordsY[$letra1] - 15,
                20 + $coordsX[0] - 40, 30 + $coordsY[$letra1] - 15,
                0 + $coordsX[0] - 40, 0 + $coordsY[$letra1] - 15];
            imagefilledpolygon($image, $poligono, 6, $negro);
            imagefttext($image, 30, 0, $coordsX[0], $coordsY[$letra1], $blanco, $folder . 'theboldfont.ttf', $consumo);
        }
        if (isset($coordsY[$letra2])) {
            $poligono = [
                0 + $coordsX[1] - 40, 0 + $coordsY[$letra2] - 15,
                20 + $coordsX[1] - 40, -30 + $coordsY[$letra2] - 15,
                180 + $coordsX[1] - 40, -30 + $coordsY[$letra2] - 15,
                180 + $coordsX[1] - 40, 30 + $coordsY[$letra2] - 15,
                20 + $coordsX[1] - 40, 30 + $coordsY[$letra2] - 15,
                0 + $coordsX[1] - 40, 0 + $coordsY[$letra2] - 15];
            imagefilledpolygon($image, $poligono, 6, $negro);
            imagefttext($image, 30, 0, $coordsX[1], $coordsY[$letra2], $blanco, $folder . 'theboldfont.ttf', $emisiones);
        }

        header('Content-Type: image/png');
        $this->response->type('image/png');
        imagepng($image);
        imagedestroy($image);
    }

    /**
     * @param string $tam
     * @param null $img
     * @return int
     */
    public function image($tam = 'm', $img = null) {

        $config = Configure::read('alfainmo');
        $folder = $config ['images.path'];

        $watermark = strlen($tam) == 2 && substr($tam, 1, 1) == 'w';

        if (strlen($tam) >= 2) {
            $tam = substr($tam, 0, 1);
        }

        $this->layout = null;
        $this->autoRender = false;

        $pref = ($tam != 'o') ? $tam . '_' : '';

        if ($img == null) {
            header('Content-Type: image/png');
            $this->response->type('image/png');
            return readfile($folder . $pref . 'sin_fotos.png');
        } else {

            $img = str_replace('|', '/', $img);
            $img = str_replace('--', '/', $img);
            $ext = pathinfo($img, PATHINFO_EXTENSION);

            $path = pathinfo($img, PATHINFO_DIRNAME);
            if ($path == '.') {
                $path = '';
            }

            $basename = pathinfo($img, PATHINFO_BASENAME);
            $file = $folder . $path . DIRECTORY_SEPARATOR . $pref . $basename;
            $file_wm = $folder . $path . DIRECTORY_SEPARATOR . $pref . 'wm_' . $basename;
            $file_wmc = $folder . $path . DIRECTORY_SEPARATOR . $pref . 'wmc_' . $basename;
            $orig_file = $folder . $path . DIRECTORY_SEPARATOR . $basename;

            if ($pref == 'x_') {
                if (file_exists($file) && file_exists($orig_file) && filectime($orig_file) > filectime($file)) {
                    $this->createThumb($orig_file, $file, IMAGEN_X);
                }

                if (!file_exists($file)) {
                    if (file_exists($orig_file)) {
                        $this->createThumb($orig_file, $file, IMAGEN_X);
                    } else {
                        $file = $folder . $path . DIRECTORY_SEPARATOR . 'g_' . $basename;
                        $file_wm = $folder . $path . DIRECTORY_SEPARATOR . 'g_wm_' . $basename;
                        $file_wmc = $folder . $path . DIRECTORY_SEPARATOR . 'g_wmc_' . $basename;
                    }
                }
            }

            if (file_exists($file)) {

                header("Content-Type: image/$ext");
                $this->response->type("image/$ext");

                if ($watermark) {

                    if (file_exists($file_wmc) && filemtime($file_wmc) < filemtime($file)) {
                        unlink($file_wmc);
                    }

                    // En caso de existencia de un fichero antiguo, elimínalo
                    if (file_exists($file_wm)) {
                        unlink($file_wm);
                    }

                    if (!file_exists($file_wmc)) {

                        ImageTool::watermark([
                            'input' => $file,
                            'output' => $file_wmc,
                            'watermark' => 'img/watermark.png',
                            'opacity' => '15',
                            'position' => 'center'
                        ]);
                    }
                    if (file_exists($file_wmc)) {
                        $result = readfile($file_wmc);
                    } else {
                        $result = readfile($file);
                    }
                } else {
                    if (file_exists($file)) {
                        $result = readfile($file);
                    }
                }

                return $result;

            } else {

                header('Content-Type: image/png');
                $this->response->type('image/png');
                return readfile($folder . $pref . 'sin_fotos.png');
            }
        }
    }

    private function downloadDocument($doc) {
        if (empty($doc)) {
            return;
        }
        $config = Configure::read('alfainmo');

        $doc_path = $config['documents.path'] . $doc['Documento']['path'] . DIRECTORY_SEPARATOR;
        $doc_name = $doc['Documento']['fichero'];

        $this->layout = null;
        $this->autoRender = false;

        header('Content-Type: ' . $doc['Documento']['tipo']);
        header('Content-Disposition: attachment; filename="' . $doc['Documento']['nombre'] . '"');

        return readfile($doc_path . $doc_name);
    }

    /**
     * @param $id
     * @param $inmuebleId
     * @return int
     */
    public function document($id, $inmuebleId) {

        $doc = $this->Documento->find('first', array(
            'conditions' => [
                'Documento.id' => $id,
                'Documento.inmueble_id' => $inmuebleId
            ]
        ));
        $this->downloadDocument($doc);
    }

    /**
     * @param $id
     * @param $demandanteId
     */
    public function documentDemandante($id, $demandanteId) {
        $doc = $this->Documento->find('first', [
            'conditions' => [
                'Documento.id' => $id,
                'Documento.demandante_id' => $demandanteId
            ]
        ]);
        $this->downloadDocument($doc);
    }

	public function documentPropietario($id, $propietarioId) {
		$doc = $this->Documento->find('first', [
			'conditions' => [
				'Documento.id' => $id,
				'Documento.propietario_id' => $propietarioId
			]
		]);
		$this->downloadDocument($doc);
	}

    /**
     * @param $id
     */
    public function inmueble($id, $pvi) {
        // Llama a la función específica en función del tipo de inmueble actual
        $this->layout = null;
        //$this->autoRender = false;

        $info = $this->Inmueble->find('first', ['conditions' => ['Inmueble.id' => $id], 'recursive' => 2]);
        $this->set('info', $info);

        $tipoInmueble = self::$tiposInmueble[$info['Inmueble']['tipo_inmueble_id']];
        $this->set('tipoInmueble', $tipoInmueble);
        $this->set('calidadPrecio', self::$calidadPrecio);
        $this->set('pvi', $pvi);
    }

    public function inmueble2($id, $pvi) {
        // Llama a la función específica en función del tipo de inmueble actual
        $this->layout = null;
        //$this->autoRender = false;

        $info = $this->Inmueble->find('first', ['conditions' => ['Inmueble.id' => $id], 'recursive' => 2]);
        $this->set('info', $info);

        $tipoInmueble = self::$tiposInmueble[$info['Inmueble']['tipo_inmueble_id']];
        $this->set('tipoInmueble', $tipoInmueble);
        $this->set('calidadPrecio', self::$calidadPrecio);
        $this->set('pvi', $pvi);
    }

}
