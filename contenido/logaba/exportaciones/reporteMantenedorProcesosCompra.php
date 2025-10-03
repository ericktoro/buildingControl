<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");

	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
/*
	$sql="SELECT procesocompra_id, date_format(procesocompra_fecha,'%d-%m-%Y %H:%i:%s') AS procesocompra_fecha 
		  FROM procesocompra 
		  WHERE usuario_id = '$nombreUsuario'";*/
	$sql="SELECT 
			  p.procesocompra_id,
			  date_format(p.procesocompra_fecha, '%d-%m-%Y %H:%i:%s') AS procesocompra_fecha,
			  p.usuario_id
			FROM
			  ".$prefijo."LOGABA.procesocompra p
			  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id)
			  INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ds ON (dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
			  LEFT OUTER JOIN `".$prefijo."LOGABA`.`ordencompra` ON (p.procesocompra_id = `".$prefijo."LOGABA`.`ordencompra`.procesocompra_id)
			WHERE
			  s.obra_id = '$idProyecto' AND
			  `".$prefijo."LOGABA`.`ordencompra`.procesocompra_id IS NULL
			GROUP BY
			  p.procesocompra_id
			ORDER BY
			  p.procesocompra_id";	  
	$results=$base2->GetArray($sql);
	//print $sql;
	
	$sql="SELECT proyecto_nombre FROM proyecto WHERE proyecto_codigo = '$idProyecto'";
	$proyecto=$base6->GetOne($sql);
	//print $proyecto;
?>
<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    <tr  height="25">
	  		<th width="20%">P. Compra (Solicitud(es))</th>
	  		<th width="15%">Fecha / Cotizaciones</th>
	  		<th width="15%">Usuario</th>
			<th width="15%">Estado</th>
	</tr>
<?     
 	 $x=0;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 
     if($nombreUsuario != ""){
	 foreach($results as $result) 
     {	
			
   
		$sql="SELECT COUNT(cotizacion_id) FROM cotizacion WHERE procesocompra_id = '".$result['procesocompra_id']."'";
		$cantidadCotizaciones=$base2->GetOne($sql);
		
		$sql="SELECT COUNT(detalleprocesocompra_id) FROM detalleprocesocompra WHERE procesocompra_id = '".$result['procesocompra_id']."' AND detallecotizacion_id > 0";
		$cantidadAnalisadas=$base2->GetOne($sql);
		//print $cantidadAnalisadas;
		
		$sql= " SELECT 
				  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id
				FROM
				  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`
				  INNER JOIN detalleprocesocompra ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id = detalleprocesocompra.detallesolicitudmaterial_id)
				WHERE
				  detalleprocesocompra.procesocompra_id = ".$result['procesocompra_id']."";
		$solicitudes=$base2->GetArray($sql);
		$solicitudx='';
		foreach($solicitudes as $solicitud){
		     
		       $solicitudx = $solicitudx.' '.$solicitud['solicitudmaterial_id'].'/';
		}
		
        $sql="  SELECT 
				  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
				FROM
				  procesocompra
				  INNER JOIN procesocompravisacion ON (procesocompra.procesocompra_id = procesocompravisacion.procesocompra_id)
				WHERE
				  procesocompra.procesocompra_id = ".$result['procesocompra_id']."
				GROUP BY
				  procesocompravisacion.procesocompra_id";
		$estado=$base2->GetOne($sql);
		
		if($estado == 7){ $visacionx = 'Asignado'; }
		if($estado == 8 || $estado == 12 || $estado == 14){ $visacionx = 'Cotizaciones'; }
		if($estado == 9){ $visacionx = 'V.B. Abastecimiento'; }
		if($estado == 10){ $visacionx = 'V.B Gerente Construccion'; }
     	
     	?>
			
	<tr height="25">
	           <td class="sized1"><?=$result['procesocompra_id'];?> (<?= $solicitudx; ?>)</td>
	           <td class="total" align="center"><?=$result['procesocompra_fecha'];?>  -   (<?=$cantidadCotizaciones;?>) <?=$boton1;?></td>
			   <td class="total" align="left"><?=$result['usuario_id']?></td>
			   <td class="total" align="left"><?=$visacionx?></td>
    </tr>
				  
<?php 			  
	$x++;
	
	//}
	}
   }
?>

<tr><td colspan="5" align="center" height="25">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	

<?

?>
