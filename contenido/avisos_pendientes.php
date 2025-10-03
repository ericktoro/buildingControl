<?php
$fecha=date('Y-m-d');
$hora=date('H:i:s');
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$idProyecto=$_COOKIE['Obra'];


//$script_body='onload="refrescarTablaChat(\''.$usuarioId.'\'); refrescarDiv(\''.$usuarioId.'\')"';
//if ($usuarioId == ""){ $usuarioId="Todos"; }	


$fecha=date('Y-m-d');
$hora=date('H:i:s');

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
//print $nombreUsuario;
/*
//////////////////////////////////// VISAR SOLICITUD MATERIAL /////////////////////////////////////

	$sql="SELECT proyecto_profesional FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' AND proyecto_codigo = '$idProyecto'";
	$profesional=$base6->GetOne($sql);
	
	$sql="SELECT proyecto_supervisor  FROM proyecto WHERE proyecto_supervisor = '$nombreUsuario' AND proyecto_codigo = '$idProyecto'";
	$supervisor=$base6->GetOne($sql);
	
	$sql="SELECT s.*, date_format(s.solicitudmaterial_fechaingreso,'%d-%m-%Y %H:%i:%s') AS solicitudmaterial_fechaingreso, p.partida_nombre 
		  FROM LOGOBR.solicitudmaterial AS s 
		  JOIN LOGPRE.presupuestopartida AS pp ON s.partida_id = pp.presupuestopartida_id 
		  JOIN LOGPRE.partida AS p ON pp.partida_id = p.partida_codigo 
		  WHERE s.obra_id = '$idProyecto'";
	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);

	 $solicMaterial = 0;
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
     $sql="SELECT MAX(tipovisacion_id) FROM solicitudmaterialvisacion WHERE solicitudmaterial_id = '".$result['solicitudmaterial_id']."'";
	 $estado= $base8->GetOne($sql);
	 
	 list($pro1,$pro2,$pro3) = explode(";",$profesional);
	 list($sup1,$sup2,$sup3) = explode(";",$supervisor);
	 
	if((($pro1 == $nombreUsuario || $pro2 == $nombreUsuario || $pro3 == $nombreUsuario) && $estado == 1) || 
	(($sup1 == $nombreUsuario || $sup2 == $nombreUsuario || $sup3 == $nombreUsuario) && $estado == 2)){			
		  
	$solicMaterial++;
 
	}
	}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////VISAR ANALISIS DE PRECIO ///////////////////////////////////////////////////


	///TRAER CARGO
	$sql="SELECT altabaja.cargos_codigo FROM altabaja, personal WHERE personal.personal_usuariosistema = '".$nombreUsuario."' and 
	 	  personal.personal_codigo = altabaja.personal_codigo and 
	 	  altabaja.personal_ingreso <= DATE_FORMAT(NOW(),'%Y-%m-%d') and altabaja.personal_egreso>=DATE_FORMAT(NOW(),'%Y-%m-%d')";
	$cargoPersonal=$base3->GetOne($sql);  
	
	if($cargoPersonal == 81 || $cargoPersonal == 194){  //gerente construccion = 81
		$visa = 10;
	}
	if($cargoPersonal == 172) { //encargado abastecimiento = 131 / 172
		$visa = 9; $visa2 = 12;
	}	 

	$sql="  SELECT DISTINCT(p.procesocompra_id), 
	                  date_format(p.procesocompra_fecha,'%d-%m-%Y %H:%i:%s') AS procesocompra_fecha,
					  (SELECT COUNT(LOGABA.ordencompra.procesocompra_id) FROM LOGABA.ordencompra
  						WHERE LOGABA.ordencompra.procesocompra_id = p.`procesocompra_id`	) AS existe
					FROM
					  LOGABA.procesocompra p
					  INNER JOIN LOGABA.procesocompravisacion v ON (p.procesocompra_id = v.procesocompra_id)
					  INNER JOIN LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id)
					  INNER JOIN LOGOBR.detallesolicitudmaterial ds ON (dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id)
					  INNER JOIN LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
					  INNER JOIN GESPRO.proyecto pr ON (s.obra_id = pr.proyecto_codigo)
					  WHERE v.tipovisacion_id = '$visa' AND s.obra_id = '$idProyecto' AND
					  dp.detalleprocesocompra_estado = 0
					  HAVING existe = 0";	  
	$results=$base2->GetArray($sql);
	//print $sql;
	$sql="SELECT proyecto_nombre FROM proyecto WHERE proyecto_codigo = '$idProyecto'";
	$proyecto=$base6->GetOne($sql);
   
 	 $visarAnalisisPrecio=0;
		 

	 foreach($results AS $result) 
     {	
			

		$sql= " SELECT 
			  `LOGOBR`.`detallesolicitudmaterial`.presupuestorecursos_id,
			  `LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_raiz,
			  `LOGOBR`.`detallesolicitudmaterial`.recursoreferido_id,
			  `LOGOBR`.`solicitudmaterial`.solicitudmaterial_id,
			  `LOGOBR`.`solicitudmaterial`.partida_id,
			  `detalleprocesocompra`.detallesolicitudmaterial_id
			FROM
			  `LOGOBR`.`solicitudmaterial`
			  INNER JOIN `LOGOBR`.`detallesolicitudmaterial` ON (`LOGOBR`.`solicitudmaterial`.solicitudmaterial_id = `LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id)
			  INNER JOIN `detalleprocesocompra` ON (`LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id = `detalleprocesocompra`.detallesolicitudmaterial_id)
			  INNER JOIN `procesocompra` ON (`detalleprocesocompra`.procesocompra_id = `procesocompra`.procesocompra_id)
			WHERE
			  `procesocompra`.procesocompra_id = ".$result['procesocompra_id']." AND 
			  `detalleprocesocompra`.detalleprocesocompra_estado = 0 
			  AND `detalleprocesocompra`.detallecotizacion_id = 0";
	
	//print $sql;  
	$resultadox=$base2->Execute($sql);
	$cuenta_registrosx=$resultadox->RecordCount();	  

   //en tipovisacion_id = 1 -> cambiar por 6 (genera el cron)
	//print $cuenta_registros;
	if($cuenta_registros > 0){
	
	$visarAnalisisPrecio++;
	
	}	

	}
	
////////////////////////////////////////////////////VISAR SUBCONTRATO////////////////////////////////////////////////////	
   
$sql="SELECT 
		  COUNT(LOGOBR.subcontratoF.subcontrato_id)
		FROM
		  proyecto
		  INNER JOIN LOGOBR.subcontratoF ON (proyecto.proyecto_codigo = LOGOBR.subcontratoF.proyecto_id)
		  INNER JOIN remuneracion.empresa ON (proyecto.empresa_codigo = remuneracion.empresa.empresa_codigo)
		WHERE
		  LOGOBR.subcontratoF.subcontrato_estado = 1 AND
		  remuneracion.empresa.empresa_gerente = '$nombreUsuario' AND 
		  LOGOBR.subcontratoF.proyecto_id = $idProyecto";
$visarSubContratos=$base6->GetOne($sql);

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////VISAR ESTADO DE PAGO ///////////////////////////////////////////////

$sql="  SELECT
		  COUNT(LOGOBR.subcontratoF.subcontrato_id) 
		FROM
		  proyecto
		  INNER JOIN LOGOBR.subcontratoF ON (proyecto.proyecto_codigo = LOGOBR.subcontratoF.proyecto_id)
		  INNER JOIN remuneracion.empresa ON (proyecto.empresa_codigo = remuneracion.empresa.empresa_codigo)
		  INNER JOIN LOGOBR.subcontratodetalle ON (LOGOBR.subcontratoF.subcontrato_id = LOGOBR.subcontratodetalle.subcontrato_id)
		  INNER JOIN LOGOBR.estadopagoF ON (LOGOBR.subcontratodetalle.subcontratodetalle_id = LOGOBR.estadopagoF.subcontratodetalle_id)
		WHERE
		  LOGOBR.estadopagoF.estadopago_estado = 1 AND
		  remuneracion.empresa.empresa_gerente = '$nombreUsuario' AND
		  LOGOBR.subcontratoF.proyecto_id = $idProyecto
		GROUP BY
		  LOGOBR.subcontratoF.subcontrato_id";
$visarEstadoPago=$base6->GetOne($sql);

///////////////////////////////////////////////////MIS PROCESOS DE COMPRA////////////////////////////////////////////////

$sql="SELECT DISTINCT(p.procesocompra_id), date_format(p.procesocompra_fecha,'%d-%m-%Y %H:%i:%s') AS procesocompra_fecha ,
	      (SELECT COUNT(`detalleprocesocompra`.detalleprocesocompra_id) FROM
		   `detalleprocesocompra` WHERE `detalleprocesocompra`.procesocompra_id =
		   p.procesocompra_id
		   AND `detalleprocesocompra`.detalleprocesocompra_estado > 0) as cantidad,
		   (SELECT COUNT(`detalleprocesocompra`.detalleprocesocompra_id) FROM
		   `detalleprocesocompra` WHERE `detalleprocesocompra`.procesocompra_id =
		   p.procesocompra_id
		   AND `detalleprocesocompra`.detalleprocesocompra_estado = 0) as cantidad2,		   
		   (SELECT COUNT(LOGABA.ordencompra.procesocompra_id) FROM LOGABA.ordencompra
           WHERE LOGABA.ordencompra.procesocompra_id = p.`procesocompra_id`	) AS existe				  
		  FROM LOGABA.procesocompra p
		  JOIN LOGABA.detalleprocesocompra dp ON p.procesocompra_id = dp.procesocompra_id
		  JOIN LOGOBR.detallesolicitudmaterial ds ON dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id
		  JOIN LOGOBR.solicitudmaterial s ON ds.solicitudmaterial_id = s.solicitudmaterial_id			  
		  WHERE p.usuario_id = '$nombreUsuario' AND s.obra_id = '$idProyecto' 		  
		  HAVING existe = 0		  
		  ORDER BY procesocompra_id";	  
	$resultadoz=$base2->Execute($sql);
	$misProcesosCompra=$resultadoz->RecordCount();	
  
  ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 
//se empieza a armar la tabla:
  
$contenido_avisos.='<table width="100%" border="1" cellpadding="0" cellspacing="0" align="center">
			 <tr height="27px" bordercolor="#356AA0">';
			 
if($solicMaterial > 0){			
$contenido_avisos.='<td valign="middle" width="150px"><a href="?go=visarSolicitudObra"> Visar Solic. Material ('.$solicMaterial.')</a></td>';			
}		
if($visarAnalisisPrecio > 0){		
$contenido_avisos.='<td valign="middle" width="150px"><a href="?go=analisisDePrecio"> Visar Analisis Precio ('.$visarAnalisisPrecio.')</a></td>';
}
if($visarSubContratos > 0){
$contenido_avisos.='<td valign="middle" width="150px"><a href="?go=visarSubContrato"> Visar Subcontrato ('.$visarSubContratos.')</a></td>';
}
if($visarEstadoPago > 0){
$contenido_avisos.='<td valign="middle" width="150px"><a href="?go=visarEstadoPago"> Visar Estado de Pago ('.$visarEstadoPago.')</a></td>';
}
if($misProcesosCompra > 0){
$contenido_avisos.='<td valign="middle" width="150px"><a href="?go=misProcesosCompras"> Mis Proc. de Compra ('.$misProcesosCompra.')</a></td>';
}
$contenido_avisos.='
			 </tr>
		 </table>';
*/
			 
?>