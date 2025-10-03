<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

	$sql="    SELECT 
			  p.procesocompra_id,
			  date_format(p.procesocompra_fecha, '%d-%m-%Y %H:%i:%s') AS procesocompra_fecha,
			  p.usuario_id
			  FROM
			  ".$prefijo."LOGABA.procesocompra p
			  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id) AND (dp.detalleprocesocompra_estado <> 2)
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

<p>Detalle: <?=$proyecto;?></p>
<div align="right"><a href="contenido/logaba/exportaciones/reporteMantenedorProcesosCompra.php"><img src="imagenes/xls.png"  border="0" width="50px" height="50px" /></a></div>
<table class="table table-bordered table-striped">
    <tr>
	  		<th width="15%" style="text-align: center">P. Compra (Solicitud(es))</th>
	  		<th width="20%" style="text-align: center">Fecha / Cotizaciones</th>
	  		<th width="10%" style="text-align: center">Usuario</th>
			<th width="15%" style="text-align: center">Estado</th>
			<th width="10%" style="text-align: center"></th>
	  		<th width="10%" style="text-align: center">Anular P.C </th>
			<th width="10%" style="text-align: center">Re-Asignar</th>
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
			
	<tr height="20">
	           <td style="text-align: center"><?=$result['procesocompra_id'];?> (<?= $solicitudx; ?>)</td>
	           <td style="text-align: center"><?=$result['procesocompra_fecha'];?>  -   (<?=$cantidadCotizaciones;?>) <?=$boton1;?></td>
			   <td style="text-align: left"><?=$result['usuario_id']?></td>
			   <td style="text-align: left"><?=$visacionx?></td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" name="ver" onclick="ventana(21,<?=$result['procesocompra_id']?>)"><i class="icon-search icon-white"></i> Ver</button> </td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(100,<?=$result['procesocompra_id'];?>)"><i class="icon-thumbs-down icon-white"></i></button></td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(64,<?=$result['procesocompra_id'];?>)"><i class="icon-refresh icon-white"></i></button></td>
	</tr>
				  
<?php 			  
	$x++;
	
	//}
	}
   }
?>

<tr><td colspan="7" style="text-align: center">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	

<?
}
?>
