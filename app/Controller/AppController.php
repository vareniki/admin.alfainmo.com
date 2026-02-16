<?php

/**
 * Application level Controller
 *
 * This file is application-wide controller file. You can put all
 * application-wide controller-related methods here.
 *
 * PHP 5
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.Controller
 * @since         CakePHP(tm) v 0.2.9
 * @license       MIT License (http://www.opensource.org/licenses/mit-license.php)
 */
App::uses('Controller', 'Controller');

App::import('Vendor', 'PHPMailer', array('file' => 'PHPMailer/src/PHPMailer.php'));
App::import('Vendor', 'Exception', array('file' => 'PHPMailer/src/Exception.php'));
App::import('Vendor', 'SMTP', array('file' => 'PHPMailer/src/SMTP.php'));

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @package		app.Controller
 * @link		http://book.cakephp.org/2.0/en/controllers.html#the-app-controller
 */
class AppController extends Controller {

    public $helpers = [
        'Html' => array('className' => 'TwitterBootstrap.BootstrapHtml'),
        'Form' => array('className' => 'TwitterBootstrap.BootstrapForm'),
        'Paginator' => array('className' => 'TwitterBootstrap.BootstrapPaginator'),
        'Js', 'Number', 'App'];
    public $components = ['Session', 'Auth', 'Alfa'];
    public $uses = ['TipoMoneda', 'SolicitudVisita'];
    private $flashed = array();

    /**
     *
     */
    function beforeFilter() {

        Configure::load('alfainmo');
        $this->set('config', Configure::read('alfainmo'));

        $user = $this->Session->read('user');
        if (isset($user['agencia_id']) && !is_null($user['agencia_id'])) {
            $this->set('agencia', $this->Session->read('agencia'));
        } else {
            $this->set('agencia', []);
        }
        if (isset($user['agente_id']) && !is_null($user['agente_id'])) {
            $this->set('agente', $this->Session->read('agente'));
        } else {
            $this->set('agente', []);
        }
        $this->set('user', $user);

        $monedas = [];

        // Carga todas las monedas
        $all_monedas = $this->TipoMoneda->find('all', array('order' => 'id', 'callbacks' => false));
        foreach ($all_monedas as $moneda) {
            $id = $moneda['TipoMoneda']['id'];
            if (!in_array($id, ['01', '02', '05', '06', '08', '09'])) {
                continue;
            }

            if (!isset($monedas[$id])) {
                $symbol = $moneda['TipoMoneda']['symbol'];
                $monedas[$id] = $symbol;
            }
        }

        $this->set('agentes', $this->Session->read('agentes'));

        $this->set('monedas', $monedas);
        $this->set('profile', array(
            'is_central' => $this->isCentral(),
            'is_agencia' => $this->isAgencia(),
            'is_agente' => $this->isAgente(),
            'is_coordinador' => $this->isCoordinador(),
            'is_consultor' => $this->isConsultor(),
            'is_editor' => $this->isEditor()));

        // Comprueba si hay mensajes pendientes
        if ($user != null) {
            $solicitudes = $this->SolicitudVisita->find('count', [
                'fields' => 'SolicitudVisita.id',
                'conditions' => [
                    'SolicitudVisita.dst_respuesta_id = 0',
                    'SolicitudVisita.dst_agencia_id = ' . $user['agencia_id']]
            ]);
            $this->set('solicitudes', $solicitudes);
        } else {
            $this->set('solicitudes', []);
        }
    }

    /*
     *
     */
    public function afterFilter() {
        parent::afterFilter();

        if (empty($this->request->query['callback']) || $this->response->type() != 'application/json') {
            return;
        }
        $callbackFnc = strip_tags($this->request->query['callback']);
        $out = sprintf("%s(%s)", $callbackFnc, $this->response->body());
        $this->response->body($out);
    }

    /**
     * @return array
     */
    protected function getAllAgentesAgencia() {
        $agentes = $this->viewVars['agentes'];

        $result = [];
        foreach ($agentes as $agente) {
            if (!isset($agente['User']['active']) || $agente['User']['active'] != 't') {
                continue;
            }
            $result[$agente['Agente']['id']] = $agente['Agente']['nombre_contacto'];
        }

        return $result;
    }

    /**
     *
     * @param type $msg
     */
    protected function setSuccessFlash($msg) {
        if (in_array('info', $this->flashed) || in_array('warning', $this->flashed) || in_array('danger', $this->flashed)) {
            return;
        }
        $this->flashed[] = 'success';
        $this->Session->setFlash($msg, 'default', array('class' => 'alert alert-success text-center'));
    }

    /**
     *
     * @param type $msg
     */
    protected function setInfoFlash($msg) {
        if (in_array('warning', $this->flashed) || in_array('danger', $this->flashed)) {
            return;
        }
        $this->flashed[] = 'info';
        $this->Session->setFlash($msg, 'default', array('class' => 'alert alert-info text-center'));
    }

    /**
     *
     * @param type $msg
     */
    protected function setWarningFlash($msg) {
        if (in_array('danger', $this->flashed)) {
            return;
        }
        $this->Session->setFlash($msg, 'default', array('class' => 'alert alert-warning text-center'));
    }

    /**
     *
     * @param type $msg
     */
    protected function setDangerFlash($msg) {
        $this->flashed[] = 'danger';
        $this->Session->setFlash($msg, 'default', array('class' => 'alert alert-danger text-center'));
    }

    protected function isCentral() {
        $user = $this->Session->read('user');
        return (isset($user['agencia_id']) && $user['agencia_id'] == 1);
    }

    protected function isAgencia() {
        $user = $this->Session->read('user');
        return !isset($user['agente_id']) || is_null($user['agente_id']);
    }

    protected function isAgente() {
        $user = $this->Session->read('user');
        return isset($user['agente_id']) && !is_null($user['agente_id']);
    }

    protected function isConsultor() {
        $user = $this->Session->read('user');
        return isset($user['agente_id']) && !is_null($user['agente_id']) && $user['Agente']['tipo'] == 'c';
    }

    protected function isCoordinador() {
        $user = $this->Session->read('user');
        return isset($user['agente_id']) && !is_null($user['agente_id']) && $user['Agente']['tipo'] == 'o';
    }

    protected function isEditor() {
        $user = $this->Session->read('user');
        return isset($user['agente_id']) && !is_null($user['agente_id']) && $user['Agente']['tipo'] == 'e';
    }

    public function webroot() {

        $this->layout = null;
        $this->autoRender = false;

        return '';
    }

	protected function enviarEmail($info) {
		$mail = new PHPMailer(true); // Crea una nueva instancia de PHPMailer

		// Configuración del servidor SMTP
		$mail->isSMTP();
		$mail->Host = 'smtp.gmail.com'; // Reemplaza con tu servidor SMTP
		$mail->SMTPAuth = true;
		$mail->Username = 'alfainmo.david@gmail.com'; // Reemplaza con tu dirección de correo
		$mail->Password = 'nbdxpxldrvkivipn'; // Reemplaza con tu contraseña
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Habilita TLS
		$mail->Port = 587; // Puerto SMTP (generalmente 587 para TLS)

		// Destinatario y remitente
		$mail->setFrom($info['fromAddress'], $info['fromName']); // Remitente
		$mail->addAddress($info['toAddress'], $info['toName']); // Destinatario

		// Contenido del correo
		$mail->isHTML(true); // Habilita contenido HTML en el correo
		$mail->Subject = $info['subject'];
		$mail->Body = $info['content'];

		$mail->send();
	}
}
