<?php 
include("../../lib/config.php");

$fecha = date('Y-m-d');

$sql=" SELECT 
		  `recurso`.recurso_id,
		  `recurso`.recurso_nombre,
		  `recurso`.recurso_fechadigitacion,
		  `recursoumedida`.recursoumedida_tipo,
		  `recursoumedida`.recursoumedida_factor,
		  `umedida`.umedida_nombre
		FROM
		  `recurso`
		  INNER JOIN `recursoumedida` ON (`recurso`.recurso_id = `recursoumedida`.recurso_id)
		  INNER JOIN `umedida` ON (`recursoumedida`.umedida_id = `umedida`.umedida_id) 
		WHERE `recurso`.recurso_fechadigitacion = '$fecha' 
		ORDER BY
 		 `recurso`.recurso_nombre";
$results = $base2->GetArray($sql);


foreach ($results as $result){
        
		$longitud = strlen($result['recurso_nombre']); //CUENTA EL LARGO DE LA CADENA
		
        
		
		$busqueda = substr ($result['recurso_nombre'], 0, $longitud); // devuelve "bcd"
		
        $sql = "";



}



?>