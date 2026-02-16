<?php

/**
 * Description of PropietariosController
 *
 * @author dmonje
 */
class PropietariosController extends AppController {

  public $helpers = array(
    'Html' => array('className' => 'TwitterBootstrap.BootstrapHtml'),
    'Form' => array('className' => 'TwitterBootstrap.BootstrapForm'),
    'Paginator' => array('className' => 'TwitterBootstrap.BootstrapPaginator'),
    'Number', 'App', 'Text', 'Model');
  public $components = array('PersonasInfo', 'Paginator');
  public $uses = array('Propietario', 'Contacto', 'Pais', 'HorarioContacto', 'TipoEvento', 'Documento');
  public $paginate = array(
    'limit' => 10,
    'recursive' => 0,
    'fields' => array('Propietario.*', 'Inmueble.id', 'Inmueble.agencia_id', 'Inmueble.numero_agencia', 'Inmueble.codigo', 'Inmueble.agente_id'),
    'order' => array('Propietario.id' => 'desc'));

  private function getPaises() {
    $CI = $this;
    return $this->Alfa->getTypologyInfo('Pais', function() use ($CI) {
          return $CI->Pais->find('all', array('order' => 'description', 'callbacks' => false));
        });
  }

private static $basesLegitimacion = [
	'rc' => 'relación contractual',
	'ce' => 'consentimiento explícito',
	'il' => 'interés legítimo',
	'ol' => 'obligación legal'];

  private function getHorariosContacto() {
    $CI = $this;
    return $this->Alfa->getTypologyInfo('HorarioContacto', function() use ($CI) {
          return $CI->HorarioContacto->find('all', array('order' => 'id', 'callbacks' => false));
        });
  }

	/**
	 * @param $id
	 * @return mixed
	 */
	private function cargarPropietario($id) {
		$info = $this->Propietario->find('first', array('conditions' => array('Propietario.id' => $id), 'recursive' => 2));
		if (!empty($info)) {
			$info2 = $this->Contacto->find('first', array('conditions' => array('Contacto.inmueble_id' => $info['Propietario']['inmueble_id']), 'recursive' => 1));
			if (isset($info2['Contacto'])) {
				$info['Contacto'] = & $info2['Contacto'];
			}
			if (isset($info2['HorarioContacto'])) {
				$info['HorarioContacto'] = & $info2['HorarioContacto'];
			}
		}
		return $info;
	}

  /**
   *
   */
  public function index() {

    if ($this->request->is('post')) {
      $this->passedArgs = $this->request->data;
    } elseif (!empty($this->passedArgs)) {
	    $this->request->data = $this->passedArgs;
    }
    $agencia = $this->viewVars['agencia']['Agencia'];

    $search = $this->PersonasInfo->crearBusqueda($this->request->data, 'Propietario');
    $search['Inmueble.agencia_id'] = $agencia['id'];

	  if ($this->isAgente() && !$this->isCoordinador()) {
		  $agente = $this->viewVars['agente']['Agente'];
		  $search['Inmueble.agente_id'] = $agente['id'];
	  }

    if (!empty($this->passedArgs['sortBy'])) {
      $sortBy = explode(' ', $this->passedArgs['sortBy']);
      if (!isset($sortBy[1])) {
        $sortBy[1] = 'asc';
      }

      switch ($sortBy[0]) {
        case 'referencia':
          $this->paginate['order'] = array('Inmueble.numero_agencia' => 'asc', 'Inmueble.codigo' => 'asc');
          break;
	      case 'created':
		      $this->paginate['order'] = [
				      'Propietario.created' => 'desc'
		      ];
		      break;
        default:
          if (strpos($sortBy[0], '.') === false) {
            $sortBy[0] = 'Propietario.' . $sortBy[0];
          }
          $this->paginate['order'] = array($sortBy[0] => $sortBy[1]);
      }
    }

    $this->Paginator->settings = $this->paginate;
    $this->set('info', $this->Paginator->paginate('Propietario', $search));
  }

  /**
   * @param null $id
   * @param null $url_64
   */
  public function view($id = null, $url_64 = null) {
    /*
     * Comprueba si se le pasa un parámetro ($id). En caso de que se le pase dicho parámetro reinicia y obtiene la última página.
     * Si no, entonces busca los parámetros por "post"
     */
    if (isset($id)) {
      $this->request->data['referer'] = $url_64;
    }
	  $info = $this->cargarPropietario($id);

    $this->set('info', $info);
  }

  /**
   *
   * @param $id
   */
  public function edit($id = null) {
    /*
     * Comprueba si se le pasa un parámetro ($id). En caso de que se le pase dicho parámetro reinicia y obtiene la última página.
     * Si no, entonces busca los parámetros por "post"
     */
    if ($this->request->is('post')) {
      $info = $this->request->data;

      $id = $info['Propietario']['id'];

      $this->Propietario->save($info['Propietario']);
	    if (isset($info['Contacto'])) {
		    $this->Contacto->save($info['Contacto']);
	    }
		$this->enviarDocumentos($info);

      $this->setSuccessFlash("La información se ha guardado correctamente.");
    }
	$info = $this->cargarPropietario($id);

    $this->request->data = $info;

    $this->set('info', $info);

    $this->set('paises', $this->getPaises());
    $this->set('horariosContacto', $this->getHorariosContacto());
    $this->set('agentes', $this->getAllAgentesAgencia());
	$this->set('basesLegitimacion', array('' => '-- base de legitimación --') + self::$basesLegitimacion);
  }

	/**
	 * @param $id
	 */
	public function documentos($id) {
		$documentos = $this->Documento->find('all', [
			'conditions' => ['documento_id' => $id],
			'recursive' => 0,
			'order' => 'created'
		]);
		$this->set('documentos', $documentos);
  }

	private function enviarDocumentos($info) {
		if (!isset($_FILES['documentos'])) {
			return;
		}
		$propietarioId = $info['Propietario']['id'];

		/* Comprueba si hay documentos */
		foreach ($_FILES['documentos']['tmp_name'] as $index => $tmp_name) {

			if (empty($tmp_name)) {
				continue;
			}
			$info = [
				'name' => $_FILES['documentos']['name'][$index],
				'type' => $_FILES['documentos']['type'][$index],
				'tmp_name' => $tmp_name,
				'error' => $_FILES['documentos']['error'][$index],
				'size' => $_FILES['documentos']['size'][$index]
			];

			if ($info['error'] == 0) {

				$result = $this->addDocumento($propietarioId, $info);
				if ($result !== false) {
					$this->Documento->create();
					$this->Documento->save($result);
				} else {
					$error = 'El archivo no se ha cargado al producirse un error.';
				}
			} else {

				$errores = [
					'1' => 'El archivo excede el tamaño máximo.',
					'2' => 'El archivo excede el tamaño máximo.',
					'3' => 'El archivo no se ha cargado completamente.',
					'4' => 'El archivo no se ha cargado.',
					'5' => 'El archivo no se ha cargado.',
					'6' => 'Error, falta la carpeta temporal.',
					'7' => 'Fallo al escribir la imagen en disco.',
					'8' => 'Extensión de archivo no soportada.'
				];

				$cod_error = $info['error'];
				if (isset($errores[$cod_error])) {
					$error = $errores[$cod_error];
				} else {
					$error = 'El archivo no se ha cargado al producirse un error.';
				}
			}
		}

		if (isset($error)) {
			$this->setDangerFlash($error);
		}
	}

	private function addDocumento($propietarioId, $info) {

		// Comprueba que se haya pasado una imagen
		if (empty($info)) {
			return false;
		}
		$config = Configure::read('alfainmo');

		$path = $config['documents.path'] . str_replace('/', DIRECTORY_SEPARATOR, date('Y/m') . '/');
		if (!file_exists($path)) {
			mkdir($path, 0777, true);
		}
		$file_ext = pathinfo($info['name'], PATHINFO_EXTENSION);

		$nombre_base = 'pm_' . str_pad((int) $propietarioId, 7, '0', STR_PAD_LEFT);
		$orden = 0;
		do {
			$orden++;
			$file = $nombre_base . '-' . str_pad($orden, 2, '0', STR_PAD_LEFT) . '.' . $file_ext;
		} while (file_exists($path . $file));

		// Copia el archivo y devuelve el array
		if (!copy($info['tmp_name'], $path . $file)) {
			return false;
		}

		$result = [];
		$result['Documento']['propietario_id'] = $propietarioId;
		$result['Documento']['path'] = date('Y/m');
		$result['Documento']['fichero'] = $file;
		$result['Documento']['tipo'] = $info['type'];
		$result['Documento']['nombre'] = $info['name'];
		$result['Documento']['descripcion'] = $info['name'];

		return $result;
	}

}
