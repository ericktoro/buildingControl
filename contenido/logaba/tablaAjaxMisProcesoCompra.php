<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

    $sql="SELECT 
			  p.procesocompra_id,
			  date_format(p.procesocompra_fecha, '%d-%m-%Y %H:%i:%s') AS procesocompra_fecha
			FROM
			  ".$prefijo."LOGABA.procesocompra p
			  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra AS d ON (d.`procesocompra_id`=p.`procesocompra_id`)
			WHERE
			  p.usuario_id = '$nombreUsuario' AND 
			  p.proyecto_codigo = $idProyecto AND d.`detalleprocesocompra_estado` <> 2 	AND p.procesocompra_estado = 0
			  GROUP BY  p.procesocompra_id";
			  //AND p.procesocompra_estado = 0
	$results=$base2->GetArray($sql);
	//print $sql;
	
	$sql="SELECT proyecto_nombre FROM proyecto WHERE proyecto_codigo = '$idProyecto'";
	$proyecto=$base6->GetOne($sql);
	//print $proyecto;
?>
<p>Detalle: <?=$proyecto;?></p>
<table class="table table-bordered table-striped">
    <tr>
	  		<th width="15%" style="text-align: center">P. Compra (Solicitud(es))</th>
	  		<th width="20%" style="text-align: center">Fecha</th>
	  		<th width="15%"></th>
	  		<th width="10%"></th>
			<th width="15%"></th>
			<th width="15%"></th>
	</tr>
<?     
 	 $x=0;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 
     if($nombreUsuario != ""){
	 foreach($results as $result) 
     {	
		
		 $sql="SELECT COUNT(".$prefijo."LOGABA.ordencompra.procesocompra_id) FROM ".$prefijo."LOGABA.ordencompra WHERE ".$prefijo."LOGABA.ordencompra.procesocompra_id = '".$result['procesocompra_id']."'";	
		$existe=$base2->GetOne($sql);
			
		if($existe == 0)
		{	
			
     	    $sql="SELECT MAX(tipovisacion_id) FROM procesocompravisacion WHERE procesocompra_id = '".$result['procesocompra_id']."'";
			$visadorTipo=$base2->GetOne($sql);
		
			$sql="SELECT COUNT(cotizacion_id) FROM cotizacion WHERE procesocompra_id = '".$result['procesocompra_id']."'";
			$cantidadCotizaciones=$base2->GetOne($sql);
		
			$sql="SELECT COUNT(detalleprocesocompra_id) FROM detalleprocesocompra WHERE procesocompra_id = '".$result['procesocompra_id']."' AND 	 				  			detallecotizacion_id > 0";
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
		
		$sql="SELECT * FROM procesocomprabotones WHERE procesocompra_id = '".$result['procesocompra_id']."' AND usuario_id = '$nombreUsuario' AND pantalla = 0";
		$botones=$base2->GetRow($sql);
		//print $sql;
		if($botones['boton1'] == 1){ $boton1='<button class="btn btn-primary" type="button" id="verCotizaciones" onclick="ventana(31,'.$result['procesocompra_id'].'); vaciarTempIngCotizacion(\''.$nombreUsuario.'\')"><i class="icon-search icon-white"></i> Ver Cotizacion(es)</button>'; }
     	if($botones['boton2'] == 1){ $boton2='<button class="btn btn-primary" type="button" id="analisisPrecio" onclick="ventana(33,'.$result['procesocompra_id'].')"><i class="icon-th-list icon-white"></i> Analis. de Precio</button>'; }
     	if($botones['boton3'] == 1){ $boton3='<button class="btn btn-primary" type="button" id="boton" onclick="ventana(21,'.$result['procesocompra_id'].')"><i class="icon-search icon-white"></i> Ver</button>'; }
    // 	if($botones['boton4'] == 1){ $boton4='<button class="btn btn-primary" type="button" id="generaSolicitud" onclick="ventana(23,'.$result['procesocompra_id'].'); vaciarTempCotizacion(\''.$nombreUsuario.'\')"><i class="icon-ok icon-white"></i> Gen. Sol. Cot.</button>'; }
    	if($botones['boton5'] == 1){ $boton5='<button class="btn btn-primary" type="button" id="ingresarCotizacion" onclick="ventana(28,'.$result['procesocompra_id'].'); vaciarTempIngCotizacion(\''.$nombreUsuario.'\')"><i class="icon-plus icon-white"></i> Ing. Cotizacion</button>';  }
     	if($botones['boton6'] == 1){ $boton6='<button class="btn btn-primary" type="button" id="ordenCompra" onclick="ventana(35,'.$result['procesocompra_id'].')"><i class="icon-thumbs-up icon-white"></i> Gen. Orden Compra</button>'; }
		
     	if($botones['boton1'] == 0){ $boton1=''; }
     	if($botones['boton2'] == 0){ $boton2=''; }
     	if($botones['boton3'] == 0){ $boton3=''; }
     	if($botones['boton4'] == 0){ $boton4=''; }
    	if($botones['boton5'] == 0){ $boton5=''; }
     	if($botones['boton6'] == 0){ $boton6=''; }
     	
     	?>
			
			<tr>
					   <td style="text-align: left"><?=$result['procesocompra_id'];?> (<?= $solicitudx; ?>)</td>
					   <td style="text-align: left"><?=$result['procesocompra_fecha'];?>  -   (<?=$cantidadCotizaciones;?>) <?=$boton1;?></td>
					   <td style="text-align: center"><?=$boton2;?></td>
					   <td style="text-align: center"><?=$boton3;?></td>
					   <td style="text-align: center"><?=$boton5;?></td>
					   <td style="text-align: center"><?=$boton6;?></td>
			</tr>
				  
<?php 			  
	$x++;
	
	}
	}
   }
?>

<tr><td colspan="6" style="text-align: center">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	

<?
}
?>
