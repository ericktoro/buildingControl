<?php
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$script_body='onload="refrescarTablaMisProcesoCompra(); refrescarTablaObrasTodas()"';
			
$idProyecto=$_COOKIE['Obra'];
//$idProyecto=1026;
	
$fechaActual=date('Y-m-d');
	
//RESCATO LAS VARIABLES DEL FORMULARIO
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
	 
if ($_REQUEST["solicitudmaterial_id"]){
$condicion=' solicitudmaterial.solicitudmaterial_id = '.$_REQUEST["solicitudmaterial_id"].' AND';
}

if ($_REQUEST["partida_nombre"]){
$condicion.=" partida.partida_nombre LIKE '%".$_REQUEST['partida_nombre']."%' AND";
}

if ($_REQUEST["recurso_nombre"]){
$condicion.=" recurso.recurso_nombre LIKE '%".$_REQUEST['recurso_nombre']."%' AND";
}

 if (isset($_REQUEST['start_date']) && isset($_REQUEST['end_date']))
     {
          $start_date = $_REQUEST['start_date'];
		  $end_date = $_REQUEST['end_date'];
          if($start_date != '') $condicion.=" DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') >= '".$start_date."' AND DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') <= '".$end_date."' AND";
     }

if ($_REQUEST["tipovisacion_id"]){
$condicion.='  (SELECT  solicitudmaterialvisacion.tipovisacion_id
FROM  solicitudmaterialvisacion
WHERE solicitudmaterialvisacion_id = (SELECT
MAX(solicitudmaterialvisacion_id) FROM solicitudmaterialvisacion  WHERE
solicitudmaterial_id = solicitudmaterial.solicitudmaterial_id)) = '.$_REQUEST["tipovisacion_id"].' AND';
}



if ($id_funcion=="cargar_menusTipoDocumento"){
   	cargar_menusTipoDocumento($json,$base8,$idMenu);
}
	$sql="(SELECT
			  solicitudmaterial.obra_id, 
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
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario
			FROM
			  `detallesolicitudmaterial`
			  INNER JOIN `solicitudmaterial` ON (`detallesolicitudmaterial`.solicitudmaterial_id = `solicitudmaterial`.solicitudmaterial_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`solicitudmaterial`.partida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (`detallesolicitudmaterial`.recursoreferido_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			where DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') >= '".$start_date."' AND DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') <= '".$end_date."')
			 UNION
			 ( SELECT
			  solicitudmaterial.obra_id, 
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
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario
			FROM
			  solicitudmaterial
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (solicitudmaterial.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN detallesolicitudmaterial ON (solicitudmaterial.solicitudmaterial_id = detallesolicitudmaterial.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGPRE.presupuestorecursos ON (detallesolicitudmaterial.presupuestorecursos_id = ".$prefijo."LOGPRE.presupuestorecursos.presupuestorecursos_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGPRE.presupuestorecursos.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			WHERE
			 DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') >= '".$start_date."' AND DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') <= '".$end_date."' AND
			  detallesolicitudmaterial.recursoreferido_id = 0 AND
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz = 1 
			 )
			 UNION
			 ( SELECT
			  solicitudmaterial.obra_id, 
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
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario
			FROM
			  solicitudmaterial
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (solicitudmaterial.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN detallesolicitudmaterial ON (solicitudmaterial.solicitudmaterial_id = detallesolicitudmaterial.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGPRE.presupuestorecursos ON (detallesolicitudmaterial.presupuestorecursos_id = ".$prefijo."LOGPRE.presupuestorecursos.presupuestorecursos_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGPRE.presupuestorecursos.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			WHERE 
			 DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') >= '".$start_date."' AND DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') <= '".$end_date."' AND
			  detallesolicitudmaterial.recursoreferido_id = 0 AND
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz = 2 
			 )
			 UNION
			 ( SELECT
			 solicitudmaterial.obra_id, 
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
			  detallesolicitudmaterial.detallesolicitudmaterial_comentario
			FROM
			  solicitudmaterial
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (solicitudmaterial.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN detallesolicitudmaterial ON (solicitudmaterial.solicitudmaterial_id = detallesolicitudmaterial.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGPRE.presupuestorecursos ON (detallesolicitudmaterial.presupuestorecursos_id = ".$prefijo."LOGPRE.presupuestorecursos.presupuestorecursos_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGPRE.presupuestorecursos.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			WHERE 
			  DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') >= '".$start_date."' AND DATE_FORMAT(solicitudmaterial.solicitudmaterial_fechaingreso,'%Y-%m-%d') <= '".$end_date."' AND
			  detallesolicitudmaterial.recursoreferido_id = 0 AND
			  detallesolicitudmaterial.detallesolicitudmaterial_raiz = 3 
			 ) ORDER BY
			 solicitudmaterial_id DESC";
	$resultado=$base8->Execute($sql);
	$cantidadregistro=$resultado->RecordCount();
	$results=$base8->GetArray($sql);
	
	
	$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_codigo = '$idProyecto' AND proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
	$UsuarioProy=$base6->GetOne($sql);
	//print 'user'.$UsuarioProy;
$script_body='onload="fechaCargar(); refrescarTablaObras()"';	




/*<td align="left">Ultimo Estado:</td>
 <td align="left">'.$menu_tipovisacion->GetMenu('tipovisacion_id',$tipovisacion_nombre,true,'','','id="tipovisacion_id"').'</td> */
			  
$contenido.='
			<table border="1" width="100%" id="theTable" cellpadding="0" cellspacing="0" >
		
			<tr height="25">
				<th width="2%">OBRA</th>
				<th width="2%">N� Solicitud</th>
				<th width="10%">Insumos</th>
				<th width="5%">Cantidad</th>
				<th width="1%">Planificaci�n</th>
				<th width="1%">VBP</th>
				<th width="1%">VBS</th>
				<th width="1%">GPC</th>
				<th width="1%">COT</th>
				<th width="1%">VBA</th>
				<th width="1%">VBG</th>
				<th width="1%">GOC</th>
				<th width="1%">IB</th>
			</tr>
			'; 
			$folio=0;
			$cantidadRegs=0;
			foreach ($results as $result){
			
			 //nombre obra
 			$sqlo="SELECT 
		GESPRO.proyecto.proyecto_nombre
		FROM
  		GESPRO.proyecto
		WHERE
  		GESPRO.proyecto.proyecto_codigocopre =".$result['obra_id'];
	$nombreObra=$base8->GetOne($sqlo);  
	
			//if($_POST["start_date"] || $_POST["recurso_nombre"] || $_POST["partida_nombre"] || $_POST["solicitudmaterial_id"]){
  $result['V2']='';$result['V4']='';$result['V7']='';$result['V9']='';$result['V10']='';$result['V11']='';$result['V13']='';$result['VGOC']='';
 			
			 //COLOR DE CADA CELDA INICIALIZADA EN AMARILLO #FFFF33
  			 $colorv2='bgcolor="#FFFF33"';
			 $colorv4='bgcolor="#FFFF33"';
			 $colorv7='bgcolor="#FFFF33"';
			 $colorv9='bgcolor="#FFFF33"';
			 $colorv10='bgcolor="#FFFF33"';
			 $colorv13='bgcolor="#FFFF33"';
			 $colorvgoc='bgcolor="#FFFF33"';
			 
 //VISACION VBP V2
  $sql2 = "SELECT 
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
 $sql2 = "SELECT 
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
  
 $sql2 = "SELECT 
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
  
 $sql2 = "SELECT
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
  
  
  
     //VISACION VBA V10 V11
  
 $sql2 ="SELECT 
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
  
 $sql2 ="SELECT 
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
  
  $sql2 ="SELECT 
  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_fecha as VGOC,
  `".$prefijo."LOGABA`.`ordencompra`.procesocompra_id, 
  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id
  
FROM
  `detallesolicitudmaterial`
  INNER JOIN `".$prefijo."LOGABA`.`detalleprocesocompra` ON (`detallesolicitudmaterial`.detallesolicitudmaterial_id = `".$prefijo."LOGABA`.`detalleprocesocompra`.detallesolicitudmaterial_id)
  INNER JOIN `".$prefijo."LOGABA`.`detalleordencompra` ON (`".$prefijo."LOGABA`.`detalleprocesocompra`.detalleprocesocompra_id = `".$prefijo."LOGABA`.`detalleordencompra`.detalleprocesocompra_id)
  INNER JOIN `".$prefijo."LOGABA`.`ordencompra` ON (`".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id = `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id)
WHERE
  `detallesolicitudmaterial`.detallesolicitudmaterial_id = ".$result['detallesolicitudmaterial_id']."";
	$resultado2=$base8->Execute($sql2);
	$cantidadregistrovgoc=$resultado2->RecordCount();
	$result2=$base8->GetRow($sql2);
$linkordencompra="";$linkordencompra2="";$fechaingresoBodega="";
if ($cantidadregistrovgoc>0){
	  //foreach ($results2 as $result2){
	
	 
	  $result['VGOC']= $result2['VGOC'];
	  $result['procesocompra_id']= $result2['procesocompra_id'];
	  $result['ordencompra_id']= $result2['ordencompra_id'];
	  $linkordencompra='<a href="reporteOrdenCompraPdfCopia.php?original=0&idOrdenCompra='.$result['ordencompra_id'].'&idProceso='.$result['procesocompra_id'].'">';
	  $linkordencompra2='</a>';
	  
	  
	  
	   $ordendecompra=$result['ordencompra_id'];
	   $ordendecompraFecha=$result2['VGOC'];

	  
	 // }
   $sql="SELECT mb.movimientobodega_fecha 
  		FROM movimientobodega mb 
  		JOIN movimientobodegadetalle mvd ON mb.movimientobodega_id = mvd.movimientobodega_id
  		WHERE mb.ordencompra_id = '".$ordendecompra."' ";
  $fecha=$base8->GetRow($sql);
  $fechaingresoBodega=$fecha[movimientobodega_fecha];
   } 	
  

  
  
  //PROGRAMACION ENTREGA
  $sql="SELECT 
  `fechasolicitudmaterial`.fechasolicitudmaterial_id,
  `fechasolicitudmaterial`.fechasolicitudmaterial_fecha,
  `fechasolicitudmaterial`.fechasolicitudmaterial_cantidad,
  `fechasolicitudmaterial`.detallesolicitudmaterial_id
FROM
  `fechasolicitudmaterial`
WHERE
  (detallesolicitudmaterial_id = ".$result['detallesolicitudmaterial_id'].")";
$results2=$base8->GetArray($sql);

			foreach ($results2 as $result3){
			$fechasolicitudmaterial=$result3['fechasolicitudmaterial_fecha'];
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

			 if($result['V2'] && $result['TIPOV2']==2){ $colorv2='bgcolor="#00CC33"';}else{$colorv4='';}
			 if($result['TIPOV2']==3){ $colorv2='bgcolor="#FF6633"'; $colorv4=''; $cursormanito='style="cursor:pointer"';}
			 
			 if($result['V4'] && $result['TIPOV4']==4){ $colorv4='bgcolor="#00CC33"';}else{$colorv7='';}
			  if($result['TIPOV4']==5){ $colorv4='bgcolor="#FF6633"'; $cursormanito='style="cursor:pointer"';}
			  
			 if($result['V7']){ $colorv7='bgcolor="#00CC33"';}else{$colorv9='';}
			 if($result['V9']){ $colorv9='bgcolor="#00CC33"';}else{$colorv10='';}
			 
			 if($result['V10']){ $fechav1011=$result['V10']; $colorv10='bgcolor="#00CC33"';}else{$colorv13='';}
			 if($result['V11']){ $fechav1011=$result['V11']; $colorv10='bgcolor="#00CC33"';}
			 if($result['TIPOV10']==12){ $colorv10='bgcolor="#FF6633"'; $colorv13=''; $cursormanito='style="cursor:pointer"';}
			 
			 if($result['V13'] && $result['TIPOV13']==13){ $fechav1011=$result['V13']; $colorv13='bgcolor="#00CC33"';} 
			  if($result['TIPOV13']==14){ $colorv13='bgcolor="#FF6633"'; $colorvgoc=''; $cursormanito='style="cursor:pointer"';}
			 if((!$result['V10'] && !$result['V11']) || ($result['V10'] && $result['TIPOV13']<>13)){$colorvgoc='';}
			 if($result['VGOC']){ $colorvgoc='bgcolor="#00CC33"';}

			$contenido.='<tr height="25">
				<td class="total">'.$nombreObra.'</td>
				<td class="total">'.$folio.'</td>
			
				<td class="total">'.$result['recurso_nombre'].'</td>
				<td class="total" align="right">'.number_format($result['detallesolicitudmaterial_cantidad'],2,'.','').'</td>
				<td class="total" >'; if ($fechasolicitudmaterial){$contenido.=diferencia_fecha($fechasolicitudmaterial,$result['solicitudmaterial_fechaingreso']);}else{$contenido.=7;}$contenido.='</td>
				<td class="total" '.$colorv2.' ><font color="#000000">'; $contenido.=diferencia_fecha($result['V2'],$result['solicitudmaterial_fechaingreso']);$contenido.='</font></td>
				<td class="total" '.$colorv4.' '.$cursormanito.' title="'.$result['OBSV4'].'"><font color="#000000">';if($result['V2'] && $result['TIPOV2']==2){$contenido.=diferencia_fecha($result['V4'],$result['V2']);}$contenido.='</font></td>
				<td class="total" '.$colorv7.' ><font color="#000000">';if($result['V4'] && $result['TIPOV4']==4){$contenido.=diferencia_fecha($result['V7'],$result['V4']);}$contenido.='</font></td>
				<td class="total" '.$colorv9.'><font color="#000000">';if($result['V7'] && $result['TIPOV7']==7){$contenido.=diferencia_fecha($result['V9'],$result['V7']);}$contenido.='</font></td>
				<td class="total" '.$colorv10.' '.$cursormanito.' title="'.$result['OBSV12'].'"><font color="#000000">';if($result['V9'] && $result['TIPOV9']==9){$contenido.=diferencia_fecha($fechav1011,$result['V9']);}$contenido.='</font></td>
				<td class="total" '.$colorv13.'  '.$cursormanito.' title="'.$result['OBSV14'].'"><font color="#000000">';if($result['V10'] && ($result['TIPOV10']==10 || $result['TIPOV10']==12)){$contenido.=diferencia_fecha($result['V13'],$result['V10']);}$contenido.='</font></td>
				<td class="total" '.$colorvgoc.'><font color="#000000">';if(($result['V10'] && $result['TIPOV10']==10 && $result['TIPOV13']==13) || ($result['V11'] && $result['TIPOV10']==11 && $result['TIPOV13']<>14)){$contenido.=diferencia_fecha($result['VGOC'],$fechav1011);}$contenido.='</font></td>
				<td class="total" ><font color="#000000">';if($fechaingresoBodega>1 && $ordendecompraFecha>1){$contenido.=number_format(diferencia_fecha($fechaingresoBodega,$ordendecompraFecha),0);}$contenido.='</font></td>
				
			</tr>
			';

			$folio=$result['solicitudmaterial_id'];
			}
		//	}
			$contenido.='</table>';echo $contenido;
			
			





?>