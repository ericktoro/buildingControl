<?

$sql="SELECT COUNT(recurso_precio) FROM presupuestorecursos WHERE partida_codigo = '$idPartida' AND presupuesto_id = '$idPresupuesto' AND cargo_id = '0' AND recurso_idpadre = '".$resultz['recurso_id']."' ";
	 $cantidadesRecur=$base4->GetOne($sql);
	 //print $cantidadesRecur;
	 foreach($resultoss AS $resultzs)
     {
	 $cantidadRecur= $cantidadRecur + ($resultzs['presupuestorecursos_partidacantidad'] * $resultzs['presupuestorecursos_rendimiento']);
	 $valorFin= $valorFin + (($resultzs['presupuestorecursos_partidacantidad'] * $resultzs['presupuestorecursos_rendimiento']) * $resultzs['recurso_precio']); 
	 }

?>