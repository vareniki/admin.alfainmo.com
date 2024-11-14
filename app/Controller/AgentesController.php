<?php

/**
 * Description of ApuntesController
 *
 * @author dmonje
 */
class AgentesController extends AppController {

    public $helpers = array(
        'Html' => array('className' => 'TwitterBootstrap.BootstrapHtml'),
        'Form' => array('className' => 'TwitterBootstrap.BootstrapForm'),
        'Paginator' => array('className' => 'TwitterBootstrap.BootstrapPaginator'),
        'Number', 'App', 'Text', 'Model');
    public $components = array('PersonasInfo', 'Paginator');
    public $uses = array('Agente', 'Pais', 'Agencia');
    public $paginate = array(
        'limit' => 10,
        'recursive' => 0,
        'fields' => array('Agente.*', 'Agencia.*', 'User.active'),
        'order' => array('Agente.id' => 'desc'));

    /**
     * @return string[]
     */
    private static function __getTiposAgente() {
        return ['e' => 'Agente', 'c' => 'Consultor', 'o' => 'Coordinador'];
    }

    /**
     * @return void
     */
    private function __refrescarAgentes() {
        $agencia = $this->viewVars['agencia']['Agencia'];
        $agentes = $this->Agente->find('all', [
            'fields' => ['Agente.*', 'Agencia.*', 'User.*'],
            'conditions' => ['Agencia.id' => $agencia['id'], 'User.active' => 't'],
            'recursive' => 0,
            'order' => ['Agente.nombre_contacto']]);
        $this->Session->write('agentes', $agentes);
    }

    /**
     * @return mixed
     */
    private function __getPaises() {
        $CI = $this;
        return $this->Alfa->getTypologyInfo('Pais', function () use ($CI) {
                    return $CI->Pais->find('all', array('order' => 'description', 'callbacks' => false));
                });
    }

    /**
     * @return void
     */
    public function index() {
        if ($this->request->is('post')) {
            $this->passedArgs = $this->request->data;
        } elseif (!empty($this->passedArgs)) {
            $this->request->data = $this->passedArgs;
        }
        $agencia = $this->viewVars['agencia']['Agencia'];

        $search = $this->PersonasInfo->crearBusqueda($this->request->data, 'Agente');
        if ($agencia['id'] != 1) {
            $search['Agente.agencia_id'] = $agencia['id'];
        }


        if (!empty($this->passedArgs['sortBy'])) {
            $sortBy = explode(' ', $this->passedArgs['sortBy']);
            if (!isset($sortBy[1])) {
                $sortBy[1] = 'asc';
            }
            $this->paginate['order'] = array('Agente.' . $sortBy[0] => $sortBy[1]);
        }

        $this->Paginator->settings = $this->paginate;
        $this->set('info', $this->Paginator->paginate('Agente', $search));
    }

    /**
     * @return void
     */
    public function add() {
        $agencia = $this->viewVars['agencia']['Agencia'];

        $maxAgentes = $agencia['max_agentes'];
        if (!empty($maxAgentes)) {
            $total = $this->Agente->find('count', [
                'conditions' => ['Agente.agencia_id' => $agencia['id'], 'User.active' => 't']
            ]);

            if ($total >= $maxAgentes) {
                $this->setWarningFlash("Ha llegado al n&uacute;mero m&aacute;ximo de agentes ($maxAgentes).");

                $this->set('max_agentes', true);

                $this->view = '/Agentes/edit';
                return;
            }
        }

        if ($this->request->is('post')) {
            $info = $this->request->data;
            try {
                $info['User']['username'] = $info['Agente']['email_contacto'];
                $info['User']['active'] = 't';

                $this->Agente->saveAssociated($info);

                $this->setSuccessFlash("El alta de agente se ha realizado correctamente.");
                $this->request->data = null;

                $this->__refrescarAgentes();
            } catch (Exception $ex) {
                CakeLog::error($ex);
                $str = 'La información no se ha guardado.';
                if ($ex->getCode() == 23000) {
                    $str .= ' Es probable el email se encuentre duplicado.';
                }
                $this->setDangerFlash($str);
            }
        }

        $this->set('paises', $this->__getPaises());
        $this->set('tipos_agente', self::__getTiposAgente());
        $this->request->data['Agente']['pais_id'] = $agencia['pais_id'];

        $this->view = '/Agentes/edit';
    }

    /**
     * @param null $id
     * @param null $url_64
     */
    public function view($id = null, $url_64 = null) {

        $info = $this->Agente->find('first', array('conditions' => array('Agente.id' => $id), 'recursive' => 2));
        $this->request->data = $info;
        $this->request->data['referer'] = $url_64;

        $this->set('info', $info);
    }

    /**
     * @param $id
     *
     * @return void
     */
    public function edit($id = null) {

        /*
         * Comprueba si se le pasa un parámetro ($id). En caso de que se le pase dicho parámetro reinicia y obtiene la última página.
         * Si no, entonces busca los parámetros por "post"
         */
        if ($this->request->is('post')) {
            $info = $this->request->data;

            $id = $info['Agente']['id'];

            if (empty($info['User']['password'])) {
                unset($info['User']['password']);
            }
            $info['User']['username'] = $info['Agente']['email_contacto'];

            $datasource = $this->Agente->getDataSource();
            try {
                $this->Agente->saveAssociated($info);
                $datasource->commit();

                $this->setSuccessFlash("La información se ha guardado correctamente.");

                $this->__refrescarAgentes();
            } catch (Exception $ex) {
                $datasource->rollback();

                CakeLog::error($ex);
                $str = 'La información no se ha guardado.';
                if ($ex->getCode() == 23000) {
                    $str .= ' Es probable que el email o usuario se encuentren duplicados.';
                }
                $this->setDangerFlash($str);
            }
        }

        $info = $this->Agente->find('first', array('conditions' => array('Agente.id' => $id), 'recursive' => 2));

        $this->request->data = $info;

        $this->set('info', $info);
        $this->set('paises', $this->__getPaises());
        $this->set('tipos_agente', self::__getTiposAgente());
    }

}
