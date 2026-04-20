<?php
ini_set('display_errors', 1);
// Conectando y seleccionado la base de datos
define ('IMG_PATH', '/home/adminalfainmo/public_html/app/webroot/files/');

try {
		$pdo = new PDO('mysql:host=127.0.0.1;dbname=adminalfainmo_db', 'adminalfainmo_usr', 'f4k86y6-2022');

		// Realizando una consulta SQL
		$sql = "SELECT i.numero_agencia, i.codigo, img.id, img.path, img.fichero FROM inmuebles i
					JOIN imagenes img ON img.inmueble_id = i.id	JOIN agencias a ON i.agencia_id = a.id
					WHERE a.active='0' AND a.modified <= '2020-01-01' AND (img.deleted IS NULL OR img.deleted=0) LIMIT 1000";
		
		
		foreach($pdo->query($sql) as $row) {
			
			$img_id = $row['id'];
			$imgs = [
					IMG_PATH . $row['path'] . '/' . $row['fichero'],
					IMG_PATH . $row['path'] . '/g_' . $row['fichero'],
					IMG_PATH . $row['path'] . '/m_' . $row['fichero'],
					IMG_PATH . $row['path'] . '/p_' . $row['fichero'],
					IMG_PATH . $row['path'] . '/x_' . $row['fichero'],
					IMG_PATH . $row['path'] . '/x_wm_' . $row['fichero'],
					IMG_PATH . $row['path'] . '/x_wmc_' . $row['fichero']
			];
			
			if (!file_exists($imgs[0]) && !file_exists($imgs[1])) {
				continue;
			}
			
			echo 'Imagen referencia ' . $row['numero_agencia'] . '/' . $row['codigo'] . ': ' . $imgs[0] . "\n";
			foreach ($imgs as $img) {
				
				if (!file_exists($img)) {
					echo "  - La imagen $img NO existe.\n";
				} else {
					echo "  - Eliminando $img...\n";
				}
				
				@unlink($img);
				$sql = "UPDATE imagenes SET deleted=? WHERE id=?";
				$stmt= $pdo->prepare($sql);
				$stmt->execute([1, $row['id']]);
			}

		}
		$pdo = null;
} catch (PDOException $e) {
		print "¡Error!: " . $e->getMessage() . "\n";
		die();
}
