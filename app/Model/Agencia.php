<?php

// app/Model/Agencia.php

class Agencia extends AppModel {

	public $name = 'Agencia';
	public $useTable = 'agencias';
	public $hasOne = 'User';
	public $hasMany = 'Agente';
	public $belongsTo = 'Pais';

	public $hasAndBelongsToMany = [
			'Portal' => [
					'className'             => 'Portal',
					'joinTable'             => 'agencias_portal',
					'foreignKey'            => 'agencia_id',
					'associationForeignKey' => 'portal_id',
					'unique'                => 'keepExisting',
			]
	];

	public function beforeSave( $options = [] ) {

		$info = &$this->data[ $this->alias ];

		if ( ! empty( $info['telefono1_contacto'] ) ) {
			$info['telefono1_contacto'] = preg_replace( "/[^0-9+]/", "", $info['telefono1_contacto'] );
			$info['telefono2_contacto'] = preg_replace( "/[^0-9+]/", "", $info['telefono2_contacto'] );
		}

	}
}
