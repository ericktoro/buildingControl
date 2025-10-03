<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
    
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
     		
		 $sql=" SELECT 
				  `".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id,
				  SUM(".$prefijo."LOGABA.detallecotizacion.detallecotizacion_cantidad) detallesolicitudmaterial_cantidad,
				  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
				  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
  				   ".$prefijo."LOGABA.detallecotizacion.material_id,
  				   detallesolicitudmaterial.detallesolicitudmaterial_id,
  				   ".$prefijo."LOGABA.detallecotizacion.umedida_id
				FROM
				  `".$prefijo."LOGABA`.`detalleordencompra`
				  INNER JOIN `".$prefijo."LOGABA`.`ordencompra` ON (`".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id = `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id)
				  INNER JOIN `".$prefijo."LOGABA`.`detallecotizacion` ON (`".$prefijo."LOGABA`.`detalleordencompra`.detallecotizacion_id = `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_id)
				  INNER JOIN `detallesolicitudmaterial` ON (`".$prefijo."LOGABA`.`detallecotizacion`.detallesolicitudmaterial_id = `detallesolicitudmaterial`.detallesolicitudmaterial_id)
				  INNER JOIN `solicitudmaterial` ON (`detallesolicitudmaterial`.solicitudmaterial_id = `solicitudmaterial`.solicitudmaterial_id)
				  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (`".$prefijo."LOGABA`.`detallecotizacion`.material_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`solicitudmaterial`.partida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
				WHERE
				  `solicitudmaterial`.obra_id = '$idProyecto' ";
		if ($_REQUEST["recurso_nombre"]){
		$sql.=" AND `".$prefijo."LOGABA`.`recurso`.recurso_nombre LIKE '%".$_REQUEST['recurso_nombre']."%' ";
		}
		
		if ($_REQUEST["ordencompra_id"] && $_REQUEST["ordencompra_id"]<>0){
		$sql.=" AND `".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id = '".$_REQUEST['ordencompra_id']."' ";
		}
		
		if ($_REQUEST["partida_nombre"]){
		$sql.=" AND `".$prefijo."LOGPRE`.`partida`.partida_nombre LIKE '%".$_REQUEST['partida_nombre']."%' ";
		}		  
				  
		 $sql.="GROUP BY
				  ".$prefijo."LOGABA.detalleordencompra.ordencompra_id,
				  ".$prefijo."LOGABA.recurso.recurso_nombre
		        ORDER BY
				  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id,
				  `".$prefijo."LOGABA`.`recurso`.recurso_nombre";			 
	
	 	 $resultado=$base8->Execute($sql);
		 $cantidadregistro=$resultado->RecordCount();
		 $total_paginas = ceil($cantidadregistro / $TAMANO_PAGINA);
		 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA"); 
		 //print $sql;

?>
 <br><br>
<p>Detalle </p>
 <table class="table table-bordered table-striped">

			<tr>
				<td colspan="3" ></td>

				<th width="10%" colspan="2" style="text-align: center">Solicitado</th>
				<th width="10%" colspan="3" style="text-align: center">Ingresado Bodega </th>
				<th width="10%" colspan="3" style="text-align: center">Pendiente </th>
			</tr>
			<tr>
			  <th style="text-align: center">N Orden</th>
			  <th style="text-align: center">Recurso</th>
			  <th style="text-align: center">Partida</th>
			  <th width="2%" style="text-align: center">Cantidad</th>
			  <th width="2%" style="text-align: center">U.M.</th>
			  <th width="2%" style="text-align: center">Cantidad</th>
			  <th width="2%" style="text-align: center">U.M.</th>
			  <th width="2%" style="text-align: center">$</th>
			  <th width="2%" style="text-align: center">Cantidad</th>
			  <th width="2%" style="text-align: center">U.M.</th>
			  <th width="2%" style="text-align: center">$</th>
			</tr>

			
<?php 
			$folio=0;
			$cantidadRegs=0;
			foreach ($results as $result){
			
			$sql= " SELECT 
					  `".$prefijo."LOGABA`.`umedida`.umedida_corto
					FROM
					  `".$prefijo."LOGABA`.`umedida`
					  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (`".$prefijo."LOGABA`.`umedida`.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id)
					WHERE
					  `".$prefijo."LOGABA`.`recursoumedida`.recurso_id = '".$result['material_id']."' AND 
					  `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P'";
			$solicitadoUm= $base8->GetOne($sql);
			//print $sql;
			
			$sql="  SELECT 
					  `detallesolicitudmaterial`.detallesolicitudmaterial_cantidad
					FROM
					  `detallesolicitudmaterial`
					WHERE
					  `detallesolicitudmaterial`.detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'";
			//$solicitadoCant= $base8->GetOne($sql);
			$solicitadoCant=$result['detallesolicitudmaterial_cantidad'];
			
			$sql = "SELECT
					COALESCE(SUM(`".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodegadetalle_cantidadbase),0) AS FIELD_3
					FROM
					  `".$prefijo."LOGOBR`.`movimientobodega`
					  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
					WHERE
					  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = '".$result['ordencompra_id']."' AND
					  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id ='".$result['material_id']."'";
				$ingresado= $base8->GetOne($sql); 
			
				//print $sql;
				$sql = "SELECT
						  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.umedida_idbase
					FROM
					  `".$prefijo."LOGOBR`.`movimientobodega`
					  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
					WHERE
					  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = '".$result['ordencompra_id']."' AND
					  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id ='".$result['material_id']."'";
				$umIng= $base8->GetOne($sql);  
				
				$sql= " SELECT 
						  `".$prefijo."LOGABA`.`umedida`.umedida_corto
						FROM
						  `".$prefijo."LOGABA`.`umedida`
						WHERE
						  `".$prefijo."LOGABA`.`umedida`.umedida_id = $umIng";
				$ingresadoUM= $base8->GetOne($sql);	
				
					$sql ="SELECT 
							  (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_factor) AS movimientobodegadetalle_punitario
						   FROM
							  ".$prefijo."LOGOBR.movimientobodegadetalle
							  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodega.movimientobodega_id)
							  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
							  AND (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id) 
						   WHERE
						  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id = '".$result['material_id']."' AND 
						  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = '".$result['ordencompra_id']."'";
				$precioUnitario= $base2->GetOne($sql);	
				//print $sql;
				if($precioUnitario == '' || $precioUnitario == 0){
					$sql =" SELECT 
							  detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento AS precio
							FROM
							  `detalleordencompra`
							  INNER JOIN detallecotizacion ON (`detalleordencompra`.detallecotizacion_id = detallecotizacion.detallecotizacion_id)
							WHERE
							  `detalleordencompra`.ordencompra_id = '".$result['ordencompra_id']."' AND 
							  detallecotizacion.material_id = '".$result['material_id']."'";
					$precioUnitario= $base2->GetOne($sql);	
				}	
			
				//print '<br>'.$solicitadoUM;			
				
				
				$cantidadFactor=$result['detallecotizacion_cantidad']*$ingresadoUM[1];
				if ($solicitadoUM[1]<>$ingresadoUM[1]){
				$cantidadFactor=$result['detallecotizacion_cantidad']*$solicitadoUM[1];
				}				 

				$cantidadRegs++;
				//$sumaPrecioUnitario=number_format(($result['preciounitario']*$ingresado),2,",","")+$sumaPrecioUnitario;
				//$sumaPrecioUnitarioPendiente=number_format(($result['preciounitario']*($cantidadFactor-$ingresado)),2,",","")+$sumaPrecioUnitarioPendiente;
				//$cantPend= ($result['detallecotizacion_cantidad'] / $solicitadoUM[1]) - $ingresado;
				//$valorPend = $cantPend * $result['preciounitario'];
				//print 'ddd'.$precioUnitario;
				$precioIngresado = $precioUnitario * $ingresado;
				$cantPend = $solicitadoCant - $ingresado;
				$totalPend = $cantPend * $precioUnitario;
				?>
				<tr>
							
				<td style="text-align: center"><?=$result['ordencompra_id'];?></td>
				<td style="text-align: left"><?=$result['recurso_nombre'];?></td>
				<td style="text-align: left"><?=$result['partida_nombre'];?></td>
				<td style="text-align: right"><?=number_format($solicitadoCant,2,",",".");?></td>
				<td style="text-align: right"><?=$solicitadoUm;?></td>			
				<td style="text-align: right"><?=number_format($ingresado,2,",",".");?></td>
				<td style="text-align: right"><?=$ingresadoUM;?></td>
				<td style="text-align: center"><?=number_format($precioIngresado,0,",",".");?></td>
				<td style="text-align: center"><?=number_format($cantPend,2,",",".");?></td>
				<td style="text-align: center"><?=$solicitadoUm?></td>	
				<td style="text-align: center"><?=number_format($totalPend,0,",",".");?></td>
			</tr>
				
			<?php
			$sumaPrecioUnitario = $sumaPrecioUnitario + $precioIngresado;
			$sumaPrecioUnitarioPendiente = $sumaPrecioUnitarioPendiente + $totalPend;
				}
			
?>
			<tr>
				<td colspan="11" style="text-align: center">Cantidad de Registros Encontrados: <?=$cantidadregistro;?></td>
			</tr></table>
<? 
include_once('paginacionTablaAjaxEstadoOrdenesCompra.php'); 
}


?>
