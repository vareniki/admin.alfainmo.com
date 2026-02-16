<?php

// app/Model/Propietario.php

class Propietario extends AppModel {

	public $name = 'Propietario';
	public $useTable = 'propietarios';
	public $belongsTo = array( 'Inmueble', 'Pais' );

	public $hasMany = [
		'Documento' => ['className' => 'Documento', 'order' => 'Documento.descripcion']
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
