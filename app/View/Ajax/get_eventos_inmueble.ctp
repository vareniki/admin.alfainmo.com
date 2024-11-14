<script>
    function info_descargarExcel() {
        alert('Una vez descargado el Excel, pulsar en Datos => Opción De "texto/CSV", realizando la conversión a un formato más visual.');
    }
</script>
<?php if (!empty($eventos)): ?>
    <table class='table'>
        <thead>
            <tr>
                <th></th>
                <th nowrap>Fecha</th>
                <th>Tipo</th>
                <th>Propietario</th>
                <th>Demandante</th>
                <th>+ Info</th>
                <th></th>
                <th>Agente</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($eventos as $evento): 
                if ($evento['TipoEvento']['type'] <= 2 && $evento['Evento']['estado'] == 0) {
                    $style=" style='color:red'";
                } else {
                    $style = '';
                }
                
                if ($evento['TipoEvento']['type'] <= 2) {
                    $link = $this->Html->url("/agenda/edit/") . $evento['Evento']['id'];                    
                } else {
                    $link = '';
                }
                
                ?>
                <tr>
                    <td>
                        <?php
                        if ($evento['TipoEvento']['type'] <= 2) {
                            switch ($evento['Evento']['estado']) {
                                case 0: // Por realizar
                                    echo '<span style="color: #9C0002"><i class="glyphicon glyphicon-time"></i></span>';
                                    break;
                                case 1: // Realizada
                                    echo '<span style="color: #358B02"><i class="glyphicon glyphicon-ok"></i></span>';
                                    break;
                                case 2: // Anulada
                                    echo '<span style="color: #AAA"><i class="glyphicon glyphicon-remove"></i></span>';
                                    break;
                            }
                        } else if ($evento['TipoEvento']['type'] == 3) {
                            echo '<i class="glyphicon glyphicon-tag"></i>';
                        }
                        ?></td>
                    <td nowrap><?php
                        $min = (int) $evento['Evento']['duracion'];
                        if ($min == 0) {
                            $min = 60;
                        }
                        echo substr($evento['Evento']['fecha'], 0, 16) . " ($min min.)";
                        ?></td>
                    <td<?php echo $style ?>>
                        <?php if (empty($link)) {
                            echo $evento['TipoEvento']['description'];
                        } else {
                            echo "<a href=\"$link\"$style>" . $evento['TipoEvento']['description'] . '</a>';
                        } ?>
                    </td>
                    <td><?php
                        if (isset($evento['Propietario']['nombre_contacto'])) {
                            echo $this->App->contactoShowInfo($evento['Propietario']);
                        }
                        ?></td>
                    <td><?php
                        if (isset($evento['Demandante']['nombre_contacto'])) {
                            echo $this->App->contactoShowInfo($evento['Demandante']);
                        }
                        ?></td>
                    <td><?php echo $this->Inmuebles->printEventoInfo($evento, $infoaux); ?></td>
                    <td><?php
                        if (isset($evento['Agente']['nombre_contacto'])) {
                            echo $evento['Agente']['nombre_contacto'];
                        }
                        ?></td>
                </tr>
                <?php if ($evento['Evento']['estado'] == 1 && !empty($evento['Evento']['observaciones'])) { ?>
                    <tr>
                        <th></th>
                        <th colspan='2' style='text-align:right'>Observaciones acci&oacute;n/tarea realizada:</th>
                        <td colspan='5'><?php echo $evento['Evento']['observaciones'] ?></td>
                    </tr>
                <?php } ?>
            <?php endforeach; ?>
        </tbody>
    </table>
    <hr>
    <div class="text-center" style="margin-bottom: 5px">
        <?php echo $this->Html->link('DESCARGAR SEGUIMIENTO', '/herramientas/lst_seguimiento/' . $inmueble_id, array('escape' => false)); ?>
        &nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:info_descargarExcel()">+ INFO</a>.
    </div>
<?php else: ?>
    <p>Sin acciones</p>
<?php endif; 
