<table class='table smallfont'>
    <thead>
        <tr>
            <th></th>
            <th>Agencia</th>
            <th>Tipo</th>
            <th>Propietario</th>
            <th>Demandante</th>
            <th>Fecha</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($eventos as $evento): ?>
            <tr>
                <td><?php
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
                    ?></td>
                <td><?php echo $evento['Agencia']['numero_agencia'] . ' - ' . $evento['Agencia']['nombre_agencia']; ?></td>
                <td><?php echo $evento['TipoEvento']['description']; ?></td>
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
                <td><?php
                    $min = (int) $evento['Evento']['duracion'];
                    if ($min == 0) {
                        $min = 60;
                    }
                    echo substr($evento['Evento']['fecha'], 0, 16) . " ($min min.)";
                    ?></td>
                <td>
                    <?php if ($agencia['Agencia']['id'] == $evento['Agencia']['id']) { ?>
                        <a href="#"><i class="glyphicon glyphicon-minus"></i></a>
    <?php } ?>
                </td>
            </tr>
<?php endforeach; ?>
    </tbody>
</table>