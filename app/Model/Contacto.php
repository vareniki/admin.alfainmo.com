<?php

// app/Model/Contacto.php

class Contacto extends AppModel {

	public $name = 'Contacto';
	public $useTable = 'contactos';
	public $belongsTo = [
			'Inmueble',
			'HorarioContacto' => [ 'foreignKey' => 'horario_contacto_id' ]
	];

	public function beforeSave( $options = [] ) {

		$info = &$this->data[ $this->alias ];

		if ( isset( $info['telefono1_contacto'] ) ) {
			$info['telefono1_contacto'] = preg_replace( "/[^0-9+]/", "", $info['telefono1_contacto'] );
		}
		if ( isset( $info['telefono2_contacto'] ) ) {
			$info['telefono2_contacto'] = preg_replace( "/[^0-9+]/", "", $info['telefono2_contacto'] );
		}

	}
}
