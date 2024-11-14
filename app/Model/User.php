<?php

// app/Model/User.php

App::uses( 'SecurityComponent', 'Controller/Component' );

class User extends AppModel {

	public $name = 'User';
	public $useTable = 'users';
	public $belongsTo = ['Agencia', 'Agente'];
	public $validate = [
			'username' => [
					'required' => [
							'rule' => [ 'notBlank' ],
							'message' => 'A username is required'
					]
			],
			'password' => [
					'required' => [
							'rule' => [ 'notBlank' ],
							'message' => 'A password is required'
					]
			],
			'role' => [
					'valid' => [
							'rule' => [ 'inList', [ 'admin', 'author' ] ],
							'message' => 'Please enter a valid role',
							'allowEmpty' => false
					]
			]
	];

	/**
	 * @param array $options
	 *
	 * @return bool
	 */
	public function beforeSave( $options = [] ) {
		if (isset($this->data[$this->alias]['password'])) {
			$this->data[$this->alias ]['password'] = Security::hash($this->data[ $this->alias ]['password']);
		}

		return true;
	}

}
