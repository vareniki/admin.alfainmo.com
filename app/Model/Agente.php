<?php

// app/Model/Demandante.php

class Agente extends AppModel {

	public $name = 'Agente';
	public $useTable = 'agentes';
	public $belongsTo = [ 'Agencia', 'Pais' ];
	public $hasOne = 'User';

	public function beforeSave( $options = [] ) {

		$info = &$this->data[ $this->alias ];

		$info['telefono1_contacto'] = preg_replace( "/[^0-9+]/", "", $info['telefono1_contacto'] );
		$info['telefono2_contacto'] = preg_replace( "/[^0-9+]/", "", $info['telefono2_contacto'] );
	}
}
