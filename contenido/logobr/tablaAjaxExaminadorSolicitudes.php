<?
include("../../lib/config.php");
//include("../../lib/funciones.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	  if (isset($_REQUEST['ticket']))
     { 
      $ticket=$_REQUEST['ticket'];
     		 if($ticket == 1){ $condicion2 = " HAVING detallesolicitudmaterial.detallesolicitudmaterial_id NOT IN
									(SELECT
									  `".$prefijo."LOGABA`.`detallecotizacion`.detallesolicitudmaterial_id
									FROM
									  `".$prefijo."LOGABA`.`detallecotizacion`
									  INNER JOIN `".$prefijo."LOGABA`.`cotizacion` ON (`".$prefijo."LOGABA`.`detallecotizacion`.cotizacion_id = `".$prefijo."LOGABA`.`cotizacion`.cotizacion_id)
									  INNER JOIN `".$prefijo."LOGABA`.`ordencompra` ON (`".$prefijo."LOGABA`.`cotizacion`.cotizacion_id = `".$prefijo."LOGABA`.`ordencompra`.cotizacion_id))"; 
				 }
     }

	 if (isset($_REQUEST['solicitudmaterial_id']))
     {
          $solicitudmaterial_id = $_REQUEST['solicitudmaterial_id'];
          if($solicitudmaterial_id != '') $condicion=' solicitudmaterial.solicitudmaterial_id = '.$solicitudmaterial_id.' AND';
     }
	 if (isset($_REQUEST['start_date']) && isset($_REQUEST['end_date']))
     {
          $start_date = $_REQUEST['start_date'];
		  $end_date = $_REQUEST['end_date'];
          if($start_date != '') $condicion.=" DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') >= '".$start_date."' AND DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') <= '".$end_date."' AND";
     }
	 if (isset($_REQUEST['partida_nombre']))
     {
          $partida_nombre = $_REQUEST['partida_nombre'];
          if($partida_nombre != '') $condicion.="`solicitudmaterial`.partida_id = '".$partida_nombre."' AND";
     }
	 if (isset($_REQUEST['recurso_nombre']))
     {
          $recurso_nombre = $_REQUEST['recurso_nombre'];
          if($recurso_nombre != '') $condicion.=" `".$prefijo."LOGABA`.`recurso`.recurso_id =  '".$recurso_nombre."' AND";
     }
     $idProyecto=$_COOKIE['Obra'];
	 

     session_start();
	
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
    
     //paginar
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
		
	 $fechaActual=date('Y-m-d');	
	 
	 
	 $sql="(SELECT
			  solicitudmaterial.solicitudmaterial_id,
			  solicitudmaterial.solicitudmaterial_fechaingreso,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  detallesolicitudmaterial.recursoreferido_id,
			  detallesolicitudmaterial.presupuestorecursos_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  detallesolicitudmaterial.detallesolicitudmaterial_cantidad,
			  0,
			  solicitudmaterial.solicitudmaterial_observacion,
			  detallesolicitudmaterial.detallesolicitudmaterial_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_estado,
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto
			FROM
			  `detallesolicitudmaterial`
			  INNER JOIN `solicitudmaterial` ON (`detallesolicitudmaterial`.solicitudmaterial_id = `solicitudmaterial`.solicitudmaterial_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`solicitudmaterial`.partida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (`detallesolicitudmaterial`.recursoreferido_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (".$prefijo."LOGABA.recurso.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
 			  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`".$prefijo."LOGABA`.`recursoumedida`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			 WHERE 
			   $condicion 
			   solicitudmaterial.obra_id = '$idProyecto'  AND 
 			  `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P'
			   $condicion2)
			 UNION
			 ( SELECT
			  solicitudmaterial.solicitudmaterial_id,
			  solicitudmaterial.solicitudmaterial_fechaingreso,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  detallesolicitudmaterial.recursoreferido_id,
			  detallesolicitudmaterial.presupuestorecursos_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  detallesolicitudmaterial.detallesolicitudmaterial_cantidad,
			  0,
			  solicitudmaterial.solicitudmaterial_observacion,
			  detallesolicitudmaterial.detallesolicitudmaterial_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_estado,
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto
			FROM
			  solicitudmaterial
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (solicitudmaterial.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN detallesolicitudmaterial ON (solicitudmaterial.solicitudmaterial_id = detallesolicitudmaterial.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGPRE.presupuestorecursos ON (detallesolicitudmaterial.presupuestorecursos_id = ".$prefijo."LOGPRE.presupuestorecursos.presupuestorecursos_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGPRE.presupuestorecursos.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (".$prefijo."LOGABA.recurso.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
 			  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`".$prefijo."LOGABA`.`recursoumedida`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			WHERE
			  $condicion
			  solicitudmaterial.obra_id = '$idProyecto' AND
			  detallesolicitudmaterial.recursoreferido_id = 0 AND
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz = 1  AND 
 			  `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P'
			  $condicion2)
			 UNION
			 ( SELECT
			  solicitudmaterial.solicitudmaterial_id,
			  solicitudmaterial.solicitudmaterial_fechaingreso,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  detallesolicitudmaterial.recursoreferido_id,
			  detallesolicitudmaterial.presupuestorecursos_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  detallesolicitudmaterial.detallesolicitudmaterial_cantidad,
			  0,
			  solicitudmaterial.solicitudmaterial_observacion,
			  detallesolicitudmaterial.detallesolicitudmaterial_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_estado,
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto
			FROM
			  solicitudmaterial
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (solicitudmaterial.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN detallesolicitudmaterial ON (solicitudmaterial.solicitudmaterial_id = detallesolicitudmaterial.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGPRE.presupuestorecursos ON (detallesolicitudmaterial.presupuestorecursos_id = ".$prefijo."LOGPRE.presupuestorecursos.presupuestorecursos_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGPRE.presupuestorecursos.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (".$prefijo."LOGABA.recurso.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
 			  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`".$prefijo."LOGABA`.`recursoumedida`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			WHERE 
			  $condicion
			  solicitudmaterial.obra_id = '$idProyecto' AND
			  detallesolicitudmaterial.recursoreferido_id = 0 AND
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz = 2  AND 
 			  `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P'
			  $condicion2)
			 UNION
			 ( SELECT
			  solicitudmaterial.solicitudmaterial_id,
			  solicitudmaterial.solicitudmaterial_fechaingreso,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  detallesolicitudmaterial.recursoreferido_id,
			  detallesolicitudmaterial.presupuestorecursos_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  detallesolicitudmaterial.detallesolicitudmaterial_cantidad,
			  0,
			  solicitudmaterial.solicitudmaterial_observacion,
			  detallesolicitudmaterial.detallesolicitudmaterial_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_estado,
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto
			FROM
			  solicitudmaterial
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (solicitudmaterial.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN detallesolicitudmaterial ON (solicitudmaterial.solicitudmaterial_id = detallesolicitudmaterial.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGPRE.presupuestorecursos ON (detallesolicitudmaterial.presupuestorecursos_id = ".$prefijo."LOGPRE.presupuestorecursos.presupuestorecursos_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGPRE.presupuestorecursos.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (".$prefijo."LOGABA.recurso.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
 			  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`".$prefijo."LOGABA`.`recursoumedida`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			WHERE 
			  $condicion 
			  solicitudmaterial.obra_id = '$idProyecto' AND
			  detallesolicitudmaterial.recursoreferido_id = 0 AND
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz = 3  AND 
 			  `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P'
			  $condicion2) ORDER BY
			 solicitudmaterial_id DESC";
	
			
			/*
		$sql="SELECT
			  solicitudmaterial.solicitudmaterial_id,
			  solicitudmaterial.solicitudmaterial_fechaingreso,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  detallesolicitudmaterial.recursoreferido_id,
			  detallesolicitudmaterial.presupuestorecursos_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  detallesolicitudmaterial.detallesolicitudmaterial_cantidad,
			  0,
			  solicitudmaterial.solicitudmaterial_observacion,
			  detallesolicitudmaterial.detallesolicitudmaterial_id,
			  detallesolicitudmaterial.detallesolicitudmaterial_estado,
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario,
			  `".$prefijo."LOGABA`.`umedida`.umedida_corto
			FROM
			  `detallesolicitudmaterial`
			  INNER JOIN `solicitudmaterial` ON (`detallesolicitudmaterial`.solicitudmaterial_id = `solicitudmaterial`.solicitudmaterial_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`solicitudmaterial`.partida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (`detallesolicitudmaterial`.recursoreferido_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (".$prefijo."LOGABA.recurso.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
 			  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (`".$prefijo."LOGABA`.`recursoumedida`.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			 WHERE 
			   $condicion  
			   solicitudmaterial.obra_id = '$idProyecto'  AND 
 			  `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P'
			   $condicion2
			 ";
			 */
	//print $sql;
	$resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	//print $sql;
	//print $cuenta_registros;
	//contar 
	$results2= $base8->GetArray($sql);

		foreach ($results2 as $result){ 
		if ($folios<>$result['solicitudmaterial_id']){
			 $totalRegistros++;
			 }
		$folios=$result['solicitudmaterial_id']; 
		}
?>
<br><br>
<p>Detalle</p>
<table class="table table-bordered table-striped">

			<tr>

				<th colspan="18" style="text-align: right"><a href="contenido/logobr/exportaciones/examinadorSolicitudesExcel.php?ticket=<?$_REQUEST['ticket']?>&solicitudmaterial_id=<?$_REQUEST["solicitudmaterial_id"]?>&start_date=<?=$_REQUEST["start_date"]?>&end_date=<?=$_REQUEST["end_date"]?>&partida_nombre=<?=$_REQUEST["partida_nombre"]?>&recurso_nombre=<?=$_REQUEST["recurso_nombre"]?>" target="_blank"><img border="0" src="imagenes/xls.png"  width="45px" height="45px" alt="Exportar a Excel" /></a></th>
				
			</tr>
			<tr>
				<th width="2%" style="text-align: center">Folio</th>
				<th width="5%" style="text-align: center">Fecha Emision</th>
				<th width="10%" style="text-align: center">Partida</th>
				<th width="10%" style="text-align: center">Recurso</th>
				<th  width="5%" style="text-align: center">Cantidad</th>
				<th width="1%" style="text-align: center">UM</th>
				<th width="1%" style="text-align: center">&nbsp;</th>
				<th width="1%" style="text-align: center">&nbsp;</th>
				<th width="1%" style="text-align: center">&nbsp;</th>
				<th width="1%" style="text-align: center">VBP</th>
				<th width="1%" style="text-align: center">VBS</th>
				<th width="1%" style="text-align: center">GPC</th>
				<th width="1%" style="text-align: center">COT</th>
				<th width="1%" style="text-align: center">VBA</th>
				<th width="1%" style="text-align: center">VBG</th>
				<th width="1%" style="text-align: center">GOC</th>
				<th width="1%" style="text-align: center">IB</th>
				<th width="1%"></th>
				
			</tr>

			
<?php 
			$folio=0;
			$cantidadRegs=0;
			foreach ($results as $result){
			$cuenta_registros--;
			//print '<br>'.$folio;
  			$result['V2']='';$result['V4']='';$result['V7']='';$result['V9']='';$result['V10']='';$result['V11']='';$result['V13']='';$result['VGOC']='';
 			

			 
 //VISACION VBP V2
  $sql2 = " SELECT 
			  `solicitudmaterialvisacion`.tipovisacion_id AS TIPOV2,
			  `solicitudmaterialvisacion`.solicitudmaterialvisacion_fecha AS V2, 
			   `solicitudmaterialvisacion`.solicitudmaterialvisacion_comentario AS OBSV2 
			FROM
			  `solicitudmaterialvisacion`
			WHERE
			  (`solicitudmaterialvisacion`.solicitudmaterial_id = ".$result['solicitudmaterial_id'].") AND
			  (`solicitudmaterialvisacion`.tipovisacion_id = 2 OR `solicitudmaterialvisacion`.tipovisacion_id = 3)";
	$resultado2=$base8->Execute($sql2);
	$cantidadregistro2=$resultado2->RecordCount();
	$results2=$base8->GetArray($sql2);

  if ($cantidadregistro2>0){
	  foreach ($results2 as $result2){	
	  	$result['V2']= $result2['V2'];
	  	$result['TIPOV2']=$result2['TIPOV2'];
	  	$result['OBSV2']=$result2['OBSV2'];	  
	  }
  }		

//VISACION VBS V4
 $sql2  = " SELECT 
			  `solicitudmaterialvisacion`.tipovisacion_id AS TIPOV4,
			  `solicitudmaterialvisacion`.solicitudmaterialvisacion_fecha AS V4, 
			   `solicitudmaterialvisacion`.solicitudmaterialvisacion_comentario AS OBSV4 
			FROM
			  `solicitudmaterialvisacion`
			WHERE
			  (`solicitudmaterialvisacion`.solicitudmaterial_id = ".$result['solicitudmaterial_id'].") AND
			  (`solicitudmaterialvisacion`.tipovisacion_id = 4 OR `solicitudmaterialvisacion`.tipovisacion_id = 5)";
	$resultado2=$base8->Execute($sql2);
	$cantidadregistrov4=$resultado2->RecordCount();
	$results2=$base8->GetArray($sql2);

  if ($cantidadregistrov4>0){
	  foreach ($results2 as $result2){
	
	  $result['V4']= $result2['V4'];
	  $result['TIPOV4']=$result2['TIPOV4'];
	  $result['OBSV4']=$result2['OBSV4'];
	  $result['OBSV4']= $result2['OBSV4'];
	  
	  }
  }
  
  //VISACION GPC V7
  
 $sql2="SELECT 
 		     ".$prefijo."LOGABA.`procesocompravisacion`.tipovisacion_id AS TIPOV7, 
             ".$prefijo."LOGABA.`procesocompravisacion`.procesocompravisacion_fecha AS V7
		FROM ".$prefijo."LOGABA.`detalleprocesocompra`
		     INNER JOIN ".$prefijo."LOGABA.`procesocompravisacion` ON (
		     ".$prefijo."LOGABA.`detalleprocesocompra`.procesocompra_id =
		     ".$prefijo."LOGABA.`procesocompravisacion`.procesocompra_id)
		WHERE ".$prefijo."LOGABA.`detalleprocesocompra`.detallesolicitudmaterial_id = ".$result['detallesolicitudmaterial_id']." AND
		      ".$prefijo."LOGABA.`procesocompravisacion`.tipovisacion_id = 7 AND ".$prefijo."LOGABA.`detalleprocesocompra`.detalleprocesocompra_estado = 0";
	$resultado2=$base8->Execute($sql2);
	$cantidadregistrov7=$resultado2->RecordCount();
	$results2=$base8->GetArray($sql2);

  if ($cantidadregistrov7>0){
	  foreach ($results2 as $result2){	
	  $result['V7']= $result2['V7'];
	  $result['TIPOV7']= $result2['TIPOV7'];	  
	  }
  }
  
   //VISACION COT V9
  
 $sql2="SELECT
 	      ".$prefijo."LOGABA.`procesocompravisacion`.tipovisacion_id AS TIPOV9, 
          ".$prefijo."LOGABA.`procesocompravisacion`.procesocompravisacion_fecha AS V9
		FROM ".$prefijo."LOGABA.`detalleprocesocompra`
		     INNER JOIN ".$prefijo."LOGABA.`procesocompravisacion` ON (
		     ".$prefijo."LOGABA.`detalleprocesocompra`.procesocompra_id =
		     ".$prefijo."LOGABA.`procesocompravisacion`.procesocompra_id)
		WHERE ".$prefijo."LOGABA.`detalleprocesocompra`.detallesolicitudmaterial_id = ".$result['detallesolicitudmaterial_id']." AND
		      ".$prefijo."LOGABA.`procesocompravisacion`.tipovisacion_id = 9 AND ".$prefijo."LOGABA.`detalleprocesocompra`.detalleprocesocompra_estado = 0";
	$resultado2=$base8->Execute($sql2);
	$cantidadregistrov9=$resultado2->RecordCount();
	$results2=$base8->GetArray($sql2);

  if ($cantidadregistrov9>0){
	  foreach ($results2 as $result2){	
	 	 $result['TIPOV9']= $result2['TIPOV9'];
	 	 $result['V9']= $result2['V9'];
	  }
  } 
  //print $sql2;
  
     //VISACION VBA V10 V11
  
 $sql2="SELECT 
		  ".$prefijo."LOGABA.`procesocompravisacion`.tipovisacion_id AS TIPOV10,
		  ".$prefijo."LOGABA.`procesocompravisacion`.procesocompravisacion_fecha AS V10, 
		  ".$prefijo."LOGABA.`procesocompravisacion`.procesocompravisacion_comentario AS OBSV12
		FROM
		  ".$prefijo."LOGABA.`detalleprocesocompra`
		  INNER JOIN ".$prefijo."LOGABA.`procesocompravisacion` ON (`detalleprocesocompra`.procesocompra_id = `procesocompravisacion`.procesocompra_id)
		WHERE
		  (".$prefijo."LOGABA.`detalleprocesocompra`.detallesolicitudmaterial_id = ".$result['detallesolicitudmaterial_id'].") AND
		  (".$prefijo."LOGABA.`procesocompravisacion`.tipovisacion_id = 10 OR
		   ".$prefijo."LOGABA.`procesocompravisacion`.tipovisacion_id = 11 OR
		   ".$prefijo."LOGABA.`procesocompravisacion`.tipovisacion_id = 12) AND ".$prefijo."LOGABA.`detalleprocesocompra`.detalleprocesocompra_estado = 0";
	$resultado2=$base8->Execute($sql2);
	$cantidadregistrov10=$resultado2->RecordCount();
	$results2=$base8->GetArray($sql2);

  if ($cantidadregistrov10>0){
	  foreach ($results2 as $result2){
	
		  $result['TIPOV10']= $result2['TIPOV10'];
		  $result['V10']= $result2['V10'];
		  $result['OBSV12']= $result2['OBSV12'];
		  
		  if ($result['TIPOV10']==11){
		  $result['V11']= $result2['V10'];
		  $result['V10']= '';
		  }
	  
	  }
  }
    
 //VISACION VBG V13
  
 $sql2="SELECT 
		  `procesocompravisacion`.tipovisacion_id AS TIPOV13,
		  `procesocompravisacion`.procesocompravisacion_fecha AS V13, 
		    `procesocompravisacion`.procesocompravisacion_comentario AS OBSV14
		FROM
		  ".$prefijo."LOGABA.`detalleprocesocompra`
		  INNER JOIN ".$prefijo."LOGABA.`procesocompravisacion` ON (`detalleprocesocompra`.procesocompra_id = `procesocompravisacion`.procesocompra_id)
		WHERE
		  (`detalleprocesocompra`.detallesolicitudmaterial_id =  ".$result['detallesolicitudmaterial_id'].") AND
		  (`procesocompravisacion`.tipovisacion_id = 13 OR
		  `procesocompravisacion`.tipovisacion_id = 14) AND ".$prefijo."LOGABA.`detalleprocesocompra`.detalleprocesocompra_estado = 0";
	$resultado2=$base8->Execute($sql2);
	$cantidadregistrov13=$resultado2->RecordCount();
	$results2=$base8->GetArray($sql2);

  if ($cantidadregistrov13>0){
	  foreach ($results2 as $result2){	
		  $result['TIPOV13']= $result2['TIPOV13'];
		  $result['V13']= $result2['V13'];
		  $result['OBSV14']= $result2['OBSV14'];  
	  }
  } 		

 //VISACION GOC
  
  $sql2 = " SELECT 
			  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_fecha as VGOC,
			  `".$prefijo."LOGABA`.`ordencompra`.procesocompra_id, 
			  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id			  
			FROM
			  `detallesolicitudmaterial`
			  INNER JOIN `".$prefijo."LOGABA`.`detalleprocesocompra` ON (`detallesolicitudmaterial`.detallesolicitudmaterial_id = `".$prefijo."LOGABA`.`detalleprocesocompra`.detallesolicitudmaterial_id)
			  INNER JOIN `".$prefijo."LOGABA`.`detalleordencompra` ON (`".$prefijo."LOGABA`.`detalleprocesocompra`.detalleprocesocompra_id = `".$prefijo."LOGABA`.`detalleordencompra`.detalleprocesocompra_id)
			  INNER JOIN `".$prefijo."LOGABA`.`ordencompra` ON (`".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id = `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id)
			WHERE
			  `detallesolicitudmaterial`.detallesolicitudmaterial_id = ".$result['detallesolicitudmaterial_id']." 
			ORDER BY `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id desc";
	//print $sql2;		
	$resultado2=$base8->Execute($sql2);
	$cantidadregistrovgoc=$resultado2->RecordCount();
	$result2=$base8->GetRow($sql2);
	
	
	if ($cantidadregistrovgoc>0){	
	 
	  $result['VGOC']= $result2['VGOC'];
	  $result['procesocompra_id']= $result2['procesocompra_id'];
	  $result['ordencompra_id']= $result2['ordencompra_id'];
	  
	  
	 // if($idCargo == 172 || $idCargo == 137){
		  $linkordencompra='<a href="reporteOrdenCompraPdfCopia.php?original=0&idOrdenCompra='.$result['ordencompra_id'].'&idProceso='.$result['procesocompra_id'].'">';
	  	   $linkordencompra2='</a>';  
	 // }
	  
	   $ordendecompra=$result['ordencompra_id'];
	   $ordendecompraFecha=$result2['VGOC'];

	      $sql="SELECT mb.movimientobodega_fecha 
		  		FROM movimientobodega mb 
		  		JOIN movimientobodegadetalle mvd ON mb.movimientobodega_id = mvd.movimientobodega_id
		  		WHERE mb.ordencompra_id = '".$ordendecompra."' ";
 		 $fecha=$base8->GetRow($sql);
 		 $fechaingresoBodega=$fecha[movimientobodega_fecha];
		 if($fechaingresoBodega>1 && $ordendecompraFecha>1){ $colorib='bgcolor="'.$color6.'"'; }
    } 				 
			 if ($folio<>$result['solicitudmaterial_id']){
			 $folio=$result['solicitudmaterial_id'];
			 $fechaingreso=$result['solicitudmaterial_fechaingreso'];
			 $partida_nombre=$result['partida_nombre'];
			 $cantidadRegs++;
			 }else{
			 $folio='';
			 $fechaingreso='';
			 $partida_nombre='';
			 }

			 if($result['V2'] != '' && $result['TIPOV2']==2){ $colorv2='bgcolor="'.$color6.'"';}else{ $colorv4=''; }
			 if($result['TIPOV2']==3){ $colorv2='bgcolor="'.$color15.'"'; $colorv4=''; $cursormanito='style="cursor:pointer"';}
			 
			 if($result['V4'] && $result['TIPOV4']==4){ $colorv4='bgcolor="'.$color6.'"';}else{$colorv7='';}
			  if($result['TIPOV4']==5){ $colorv4='bgcolor="'.$color15.'"'; $cursormanito='style="cursor:pointer"';}
			  
			 if($result['V7']){ $colorv7='bgcolor="'.$color6.'"';}else{$colorv9='';}
			 if($result['V9']){ $colorv9='bgcolor="'.$color6.'"';}else{$colorv10='';}
			 
			 if($result['V10']){ $fechav1011=$result['V10']; $colorv10='bgcolor="'.$color6.'"';}else{$colorv13='';}
			 if($result['V11']){ $fechav1011=$result['V11']; $colorv10='bgcolor="'.$color6.'"';}
			 if($result['TIPOV10']==12){ $colorv10='bgcolor="'.$color15.'"'; $colorv13=''; $cursormanito='style="cursor:pointer"';}
			 
			 if($result['V13'] && $result['TIPOV13']==13){ $fechav1011=$result['V13']; $colorv13='bgcolor="'.$color6.'"';} 			 if($result['TIPOV10']==14){ $colorv13='bgcolor="'.$color15.'"'; $colorvgoc=''; $cursormanito='style="cursor:pointer"';}
			 if((!$result['V10'] && !$result['V11']) || ($result['V10'] && $result['TIPOV13']<>13)){$colorvgoc='';}
			 if($result['VGOC']){ $colorvgoc='bgcolor="'.$color6.'"'; }
			 
			 if($result['detallesolicitudmaterial_estado'] == 1 ){ $colorvgoc='bgcolor="'.$color6.'"'; }


$cuenta_registros++;

?>
		<tr>
			<td style="text-align: center"><?=$folio;?> </td>			
			<td style="text-align: center"><?=$fechaingreso;?></td>
			<td style="text-align: left"><?=$partida_nombre;?></td>
			<td style="text-align: left"><?=$result['recurso_nombre'];?></td>
			<td style="text-align: right"><?=number_format($result['detallesolicitudmaterial_cantidad'],2,'.','');?></td>
			<td style="text-align: center"><?=$result['umedida_corto'];?></td>
			<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(38,<?=$result['detallesolicitudmaterial_id'];?>)"><i class="icon-calendar icon-white"></i></button></td>
			<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(39,<?=$result['solicitudmaterial_id'];?> )"><i class="icon-comment icon-white"></i></button></td>
			<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(40,<?=$result['detallesolicitudmaterial_id'];?>)"><i class="icon-list-alt icon-white"></i></button></td>
			<td style="text-align: center" title="<?=$result['OBSV2'];?>"><?=diferencia_fecha($result['V2'],$result['solicitudmaterial_fechaingreso']);?></td>
			<td style="text-align: center" title="<?=$result['OBSV4'];?>"><?php if($result['V2'] && $result['TIPOV2']==2){ ?> <?=diferencia_fecha($result['V4'],$result['V2']); } ?></td>
			<td style="text-align: center"><?php if($result['V4'] && $result['TIPOV4']==4){ ?> <?=diferencia_fecha($result['V7'],$result['V4']); } ?></td>
			<td style="text-align: center"><?php if($result['V7'] && $result['TIPOV7']==7){ ?> <?=diferencia_fecha($result['V9'],$result['V7']); } ?></td>
			<td style="text-align: center" title="<?=$result['OBSV12'];?>"><?php if($result['V9'] && $result['TIPOV9']==9){ ?> <?=diferencia_fecha($fechav1011,$result['V9']); } ?></td>
			<td style="text-align: center" title="<?=$result['OBSV14'];?>"><?php if($result['V10'] && ($result['TIPOV10']==10 || $result['TIPOV10']==12)){ ?> <?=diferencia_fecha($result['V13'],$result['V10']);} ?></td>
			<td style="text-align: center"><?=$linkordencompra;?><?php if(($result['V10'] && $result['TIPOV10']==10 && $result['TIPOV13']==13) || ($result['V11'] && $result['TIPOV10']==11 && $result['TIPOV13']<>14)){ ?> <?=diferencia_fecha($result['VGOC'],$fechav1011);} ?><?=$linkordencompra2;?></td>
			<td style="text-align: center"><?php if($fechaingresoBodega>1 && $ordendecompraFecha>1){ ?> <?=number_format(diferencia_fecha($fechaingresoBodega,$ordendecompraFecha),0);} ?></td>
			<td style="text-align: center"><?php if($result['detallesolicitudmaterial_estado'] == 1 ){ ?> <img src="imagenes/button_cancel.png" alt="Observaciones" longdesc="Bitacora" height="17" width="17" onClick="ventana(60,<?=$result['detallesolicitudmaterial_id'];?>);"/> <?php } ?></td>
		</tr>
			
<?php		$folio=$result['solicitudmaterial_id'];
			

	}		//$cantidadRegs = $cantidadRegs * $total_paginas;
?>

			<tr><td style="text-align: center"colspan="18">Cantidad de Registros Encontrados: <?=$cuenta_registros;?></td></tr></table>
<? 
include_once('paginacionTablaAjaxExaminadorSolicitudes.php'); 
}
?>
