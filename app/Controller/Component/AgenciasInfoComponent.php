<?php

App::uses('SessionComponent', 'Controller');

class AgenciasInfoComponent extends SessionComponent {

  public function crearBusqueda($request) {
    /**
     *  operacion, texto
     */
    $conditions = [];

    if (!empty($request['q'])) {
      $qs = explode(' ', strtolower($request['q']));
      foreach ($qs as $q) {
        $q = str_replace("'", "''", trim($q));

        $subcond = [];
	      if ((int) $q > 0 && (int) $q < 99999) {
		      $conditions['Agencia.numero_agencia'] = (int) $q;
	      } else {
		      $subcond[]['Agencia.nombre_agencia LIKE'] = "%$q%";
		      $subcond[]['Agencia.poblacion LIKE'] = "%$q%";
		      $subcond[]['Agencia.provincia LIKE'] = "%$q%";
		      $subcond[]['Agencia.telefono1_contacto LIKE'] = "%$q%";
		      $subcond[]["Agencia.observaciones LIKE"] = "%$q%";
		      $conditions[]['OR'] = $subcond;
	      }

      }
    }

	  if (!isset($request['solo_central'])) {
		  $subcond = array();
		  $subcond[] = 'Agencia.solo_central is null';
		  $subcond[] = "Agencia.solo_central <> 't'";

		  $conditions[]['AND'] = array('OR' => $subcond);
	  }

    if (!isset($request['inc_bajas'])) {
      $conditions[]['AND'] = array('Agencia.active' => 't');
    }

    return $conditions;
  }

}
