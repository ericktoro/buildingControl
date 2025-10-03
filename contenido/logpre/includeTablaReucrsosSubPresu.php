<?

	 $sql="SELECT presupuestorecursos_rendimiento, recurso_precio, presupuestorecursos_partidacantidad FROM presupuestorecursos WHERE partida_codigo = '$idPartida' AND presupuesto_id = '$idPresupuesto' AND cargo_id = '0' AND recurso_idpadre = '".$resultzs['recurso_id']."' ";
	 $resultoss= $base4->GetArray($sql);
	 foreach($resultosss AS $resultzss)
     {
	 $cantidadRecur= $cantidadRecur + ($resultzss['presupuestorecursos_partidacantidad'] * $resultzss['presupuestorecursos_rendimiento']);
	 $valorFin= $valorFin + (($resultzss['presupuestorecursos_partidacantidad'] * $resultzss['presupuestorecursos_rendimiento']) * $resultzss['recurso_precio']); 
	 }

?>