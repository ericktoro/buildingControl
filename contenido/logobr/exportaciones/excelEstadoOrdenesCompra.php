<?
include("../../../lib/config.php");
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=estadoOrdenes.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;


     $idProyecto=$_COOKIE['Obra'];
    
     //paginar
	 	$TAMANO_PAGINA = 20;	 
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
  				   ".$prefijo."LOGABA.detallecotizacion.umedida_id,
				   `logistica`.`proveedor`.proveedor_nombre
				FROM
				  `".$prefijo."LOGABA`.`detalleordencompra`
				  INNER JOIN `".$prefijo."LOGABA`.`ordencompra` ON (`".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id = `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id)
				  INNER JOIN `".$prefijo."LOGABA`.`detallecotizacion` ON (`".$prefijo."LOGABA`.`detalleordencompra`.detallecotizacion_id = `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_id)
				  INNER JOIN `detallesolicitudmaterial` ON (`".$prefijo."LOGABA`.`detallecotizacion`.detallesolicitudmaterial_id = `detallesolicitudmaterial`.detallesolicitudmaterial_id)
				  INNER JOIN `solicitudmaterial` ON (`detallesolicitudmaterial`.solicitudmaterial_id = `solicitudmaterial`.solicitudmaterial_id)
				  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (`".$prefijo."LOGABA`.`detallecotizacion`.material_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`solicitudmaterial`.partida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
				  INNER JOIN ".$prefijo."LOGABA.cotizacion ON (".$prefijo."LOGABA.ordencompra.cotizacion_id = ".$prefijo."LOGABA.cotizacion.cotizacion_id)
 				  INNER JOIN `logistica`.`proveedor` ON (".$prefijo."LOGABA.cotizacion.proveedor_id = `logistica`.`proveedor`.proveedor_id)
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
		 $results= $base8->GetArray($sql); 
		// print $sql;

?>
 <table width="100%" id="theTable" cellpadding="2" cellspacing="1" border="1">
			<thead>
			<tr height="25">
				<td colspan="4" ></td>

				<th  width="10%" colspan="2">Solicitado</th>
				<th width="10%" colspan="3">Ingresado Bodega </th>
				<th width="10%" colspan="3">Pendiente </th>
			</tr>
			<tr height="25">
			<th >N Orden</th>
			<th>Recurso</th>
			<th>Partida</th>
            <th>Proveedor</th>
			  <th width="2%">Cantidad</th>
			  <th width="2%">U.M.</th>
			  <th width="2%">Cantidad</th>
			  <th width="2%">U.M.</th>
			<th width="2%">$</th>
			  <th width="2%">Cantidad</th>
			  <th width="2%">U.M.</th>
			<th width="2%">$</th>
			</tr>
			</thead>
			<tbody>
			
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
					  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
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
				
				$precioIngresado = $precioUnitario * $ingresado;
				$cantPend = $solicitadoCant - $ingresado;
				$totalPend = $cantPend * $precioUnitario;
				?>
				<tr height="25">
							
							
				<td class="total"  align="center"><?=$result['ordencompra_id'];?></td>
				<td class="total"  align="left"><?=$result['recurso_nombre'];?></td>
				<td class="total"  align="left"><?=$result['partida_nombre'];?></td>
                <td class="total"  align="left"><?=$result['proveedor_nombre'];?></td>
				<td class="total"  align="right"><?=number_format($solicitadoCant,2,",",".");?></td>
				<td class="total"  align="left"><?=$solicitadoUm;?></td>
				
		
			
				<td class="total"  align="center"><?=number_format($ingresado,2,",",".");?></td>
				<td class="total"><?=$ingresadoUM;?></td>
				<td class="total" align="right"><?=number_format($precioIngresado,0,",",".");?></td>
				<td class="total" align="right"><?=number_format($cantPend,2,",",".");?></td>
				<td class="total" align="right"><?=$solicitadoUm?></td>	
				<td class="total" align="right"><?=number_format($totalPend,0,",",".");?></td>
			</tr>
				
			<?php
			
			$sumaPrecioUnitario = $sumaPrecioUnitario + $precioIngresado;
			$sumaPrecioUnitarioPendiente = $sumaPrecioUnitarioPendiente + $totalPend;
			
				}
			
			
			
			
			
			//$cantidadRegs = $cantidadRegs * $total_paginas;
?>
			<tr height="25" bgcolor="#dddddd">
				
				
				<td class="total" align="right" colspan="8">TOTAL</td>
				<td class="total" align="right"><?=number_format($sumaPrecioUnitario,2,",",".");?></td>
				<td class="total" align="right"></td>
				<td class="total" align="right" colspan="2"><?=number_format($sumaPrecioUnitarioPendiente,2,",",".");?></td>
				
			</tr>
			</tbody></table>
			<table width="100%"><tr><td align="center" colspan="17"><?=$cantidadregistro;?> Registros Encontrados</td></tr></tbody></table>

