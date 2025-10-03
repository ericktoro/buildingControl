<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 
     session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
     //paginar
	 	$TAMANO_PAGINA = 10;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	
		
	 $sql="DELETE FROM ztemp_comprasporpartidas WHERE usuario_id ='$nombreUsuario'";
	 $base2->Execute($sql);
    
	////////////////////////////////////CANTIDAD DE O.C.////////////////////////////////////
     /*
	 $sql=" SELECT DISTINCT 
			  COUNT(".$prefijo."LOGABA.detalleordencompra.ordencompra_id) AS cantidad,
			  ".$prefijo."LOGABA.detallecotizacion.material_id AS recurso_id,
			  ".$prefijo."LOGABA.detalleordencompra.ordencompra_id,
			  `".$prefijo."LOGABA`.`moneda`.moneda_factor
			FROM
			  solicitudmaterial
			  INNER JOIN detallesolicitudmaterial ON (solicitudmaterial.solicitudmaterial_id = detallesolicitudmaterial.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra ON (detallesolicitudmaterial.detallesolicitudmaterial_id = ".$prefijo."LOGABA.detalleprocesocompra.detallesolicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGABA.detalleordencompra ON (".$prefijo."LOGABA.detalleprocesocompra.detalleprocesocompra_id = ".$prefijo."LOGABA.detalleordencompra.detalleprocesocompra_id)
			  INNER JOIN ".$prefijo."LOGABA.detallecotizacion ON (".$prefijo."LOGABA.detalleordencompra.detallecotizacion_id = ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id)
			  INNER JOIN ".$prefijo."LOGABA.ordencompra ON (".$prefijo."LOGABA.detalleordencompra.ordencompra_id = ".$prefijo."LOGABA.ordencompra.ordencompra_id)
			  INNER JOIN `".$prefijo."LOGABA`.`cotizacion` ON (".$prefijo."LOGABA.ordencompra.cotizacion_id = `".$prefijo."LOGABA`.`cotizacion`.cotizacion_id)
			  INNER JOIN `".$prefijo."LOGABA`.`moneda` ON (`".$prefijo."LOGABA`.`cotizacion`.moneda_id = `".$prefijo."LOGABA`.`moneda`.moneda_id)
			WHERE
			  solicitudmaterial.partida_id = $idPartida AND 
			  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_estado = 0
			GROUP BY
			  ".$prefijo."LOGABA.detallecotizacion.material_id,
			  ".$prefijo."LOGABA.detalleordencompra.ordencompra_id ";
	*/
	
	$sql="SELECT 
			  `".$prefijo."LOGPRE`.`presupuestopartida`.partida_id
			FROM
			  `".$prefijo."LOGPRE`.`presupuestopartida`
			WHERE
			  `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = $idPartida";
	$partida=$base8->GetOne($sql);
	
	$sql=" SELECT DISTINCT 
			  COUNT(".$prefijo."LOGABA.detalleordencompra.ordencompra_id) AS cantidad,
			  ".$prefijo."LOGABA.detallecotizacion.material_id AS recurso_id,
			  ".$prefijo."LOGABA.detalleordencompra.ordencompra_id,
			  ".$prefijo."LOGABA.moneda.moneda_factor,
			  ".$prefijo."LOGPRE.partida.partida_codigo
			FROM
			  solicitudmaterial
			  INNER JOIN detallesolicitudmaterial ON (solicitudmaterial.solicitudmaterial_id = detallesolicitudmaterial.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra ON (detallesolicitudmaterial.detallesolicitudmaterial_id = ".$prefijo."LOGABA.detalleprocesocompra.detallesolicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGABA.detalleordencompra ON (".$prefijo."LOGABA.detalleprocesocompra.detalleprocesocompra_id = ".$prefijo."LOGABA.detalleordencompra.detalleprocesocompra_id)
			  INNER JOIN ".$prefijo."LOGABA.detallecotizacion ON (".$prefijo."LOGABA.detalleordencompra.detallecotizacion_id = ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id)
			  INNER JOIN ".$prefijo."LOGABA.ordencompra ON (".$prefijo."LOGABA.detalleordencompra.ordencompra_id = ".$prefijo."LOGABA.ordencompra.ordencompra_id)
			  INNER JOIN ".$prefijo."LOGABA.cotizacion ON (".$prefijo."LOGABA.ordencompra.cotizacion_id = ".$prefijo."LOGABA.cotizacion.cotizacion_id)
			  INNER JOIN ".$prefijo."LOGABA.moneda ON (".$prefijo."LOGABA.cotizacion.moneda_id = ".$prefijo."LOGABA.moneda.moneda_id)
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (solicitudmaterial.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN ".$prefijo."LOGPRE.presupuesto ON (".$prefijo."LOGPRE.presupuestopartida.presupuesto_id = ".$prefijo."LOGPRE.presupuesto.presupuesto_id)
			WHERE
			  ".$prefijo."LOGPRE.partida.partida_codigo = $partida AND 
			  ".$prefijo."LOGABA.ordencompra.ordencompra_estado = 0 AND 
			  ".$prefijo."LOGPRE.presupuesto.proyecto_codigo = $idProyecto
			GROUP BY
			  ".$prefijo."LOGABA.detalleordencompra.ordencompra_id
			ORDER BY
 			  ".$prefijo."LOGABA.detalleordencompra.ordencompra_id";		  
  
	 //print $idPartida;
	 $resultado=$base8->Execute($sql);
	 $sumas=$resultado->RecordCount(); 
	 $results= $base8->GetArray($sql);
	 //print $sql;
	 //////////////////////////////////// MATERIALES /////////////////////////////////////////
	 
	 
	 $sql=" (SELECT presupuestorecursos.recurso_id,
			presupuestorecursos.recurso_precio,
			 presupuestorecursos.presupuestorecursos_recursocantidad,
			 `".$prefijo."LOGABA`.`umedida`.umedida_corto,
			 `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			 0 cantidad
			 FROM
			 ".$prefijo."LOGABA.recursoumedida INNER JOIN presupuestorecursos ON (
			 ".$prefijo."LOGABA.recursoumedida.recurso_id = presupuestorecursos.recurso_id) INNER JOIN
			 `".$prefijo."LOGABA`.`umedida` ON (".$prefijo."LOGABA.recursoumedida.umedida_id =
			 `".$prefijo."LOGABA`.`umedida`.umedida_id) INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (
			 presupuestorecursos.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id) WHERE
			 presupuestorecursos.partida_codigo = $idPartida AND presupuestorecursos.recurso_id
			 <> 0 AND ".$prefijo."LOGABA.recursoumedida.recursoumedida_tipo = 'P' 
			 ORDER BY
			 presupuestorecursos.recurso_id)			
			 UNION			
			 (SELECT DISTINCT (material_id) recurso_id,
			  recurso_precio,
			  detallecotizacion_cantidad presupuestorecursos_recursocantidad,			 
			 `".$prefijo."LOGABA`.`umedida`.umedida_corto,
			 `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
			 COALESCE(
			 (
			  SELECT presupuestorecursos.recurso_id
			 FROM presupuestorecursos
			 WHERE presupuestorecursos.partida_codigo = $idPartida
			 AND presupuestorecursos.recurso_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id),0)
			 as cantidad
			 			 
			 FROM
			 ".$prefijo."LOGOBR.solicitudmaterial INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (
			 ".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id =
			 ".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id)
			 INNER JOIN
			 ".$prefijo."LOGABA.detalleprocesocompra ON (
			 ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id =
			 ".$prefijo."LOGABA.detalleprocesocompra.detallesolicitudmaterial_id)
			 INNER JOIN
			 ".$prefijo."LOGABA.detalleordencompra ON (
			 ".$prefijo."LOGABA.detalleprocesocompra.detalleprocesocompra_id =
			 ".$prefijo."LOGABA.detalleordencompra.detalleprocesocompra_id)
			 INNER JOIN
			 ".$prefijo."LOGABA.ordencompra ON (".$prefijo."LOGABA.detalleordencompra.ordencompra_id =
			 ".$prefijo."LOGABA.ordencompra.ordencompra_id)
			 INNER JOIN ".$prefijo."LOGABA.detallecotizacion ON (
			 ".$prefijo."LOGABA.detalleprocesocompra.detallecotizacion_id =
			 ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id)
			 INNER JOIN `".$prefijo."LOGABA`.`umedida`
			 ON (".$prefijo."LOGABA.detallecotizacion.umedida_id = `".$prefijo."LOGABA`.`umedida`.umedida_id)
			 INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (".$prefijo."LOGABA.detallecotizacion.material_id =
			 `".$prefijo."LOGABA`.`recurso`.recurso_id)
			
			 WHERE ".$prefijo."LOGOBR.solicitudmaterial.partida_id =
			 $idPartida AND ".$prefijo."LOGOBR.detallesolicitudmaterial.presupuestorecursos_id = 0 AND
			 ".$prefijo."LOGABA.ordencompra.ordencompra_estado = 0 
			HAVING cantidad = 0			
			  ORDER BY
			   ".$prefijo."LOGOBR.detallesolicitudmaterial.recursoreferido_id
			  )";
	 //print $sql;
	 //$results= $base4->GetArray($sql);
	 
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results2= $base4->GetArray($sql);
	 
	 
	 
	 
	  
    $ancho = $sumas * 300;
?>
<div id="caja_chat2">
<table colspan="3" style="width: <?=$ancho?>px !important;" class="table table-bordered table-striped">
<?     

 ////////////////////////////////////LISTADO COMPLETO	
    
    
    
    ?> <tr height="25"> <?php 
    for($x=1;$x<=$sumas;$x++){
    	
    	?> <th style="text-align: center" colspan="3" style="width: 300px !important;"><?=$x?> Compra</th><?php 
    	
    }   
    ?> </tr>  
     <tr height="25"> <?php 
    for($x=1;$x<=$sumas;$x++){
    	
    	?>  <th style="text-align: center; width: 85px;">Cantidad</th>
	   		<th style="text-align: center; width: 85px;" >P. Unitario </th>
	   		<th style="text-align: center; width: 130px;">Total </th> <?php 
    	
    }   
    ?> </tr>  <?php 

    ////////////////////lista en tabla
    function array_push_assoc($array, $key, $value){
	 	$array[$key] = $value;
	 return $array;
	}

    
    $oc = array();
    foreach($results2 as $result2){
	$x=0;
	
    ?> <tr height="25" > <?php 
		      // if($result['ordencompra_id'] == $arreglo['ordencompra_id']){ $total = formatoNumero2($result['cantidad'] * $result['precio'],2); $cantidad=formatoNumero2($result['cantidad'],2); $precio=formatoNumero2($result['precio'],2); $moneda = $result['moneda_signo']; }
		      // else{ $total=''; $cantidad=''; $precio=''; $moneda = ''; }
		      // if($cantidad == ''){ print 'dd'; }
			  foreach($results as $result){
					
			        $sql= " SELECT 
							  SUM(".$prefijo."LOGABA.detallecotizacion.detallecotizacion_cantidad * `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_factor) AS detallecotizacion_cantidad,
							  ".$prefijo."LOGABA.detalleordencompra.ordencompra_id,
							
							IF((SELECT
							  (SUM(mbd.movimientobodegadetalle_punitario * rm.recursoumedida_factor)) / COUNT(mbd.movimientobodegadetalle_id) AS precio
							FROM
							  movimientobodega AS mb
							  INNER JOIN movimientobodegadetalle AS mbd ON (mb.movimientobodega_id = mbd.movimientobodega_id)
							  INNER JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON (mbd.recurso_id = rm.recurso_id)
							  AND (mbd.umedida_id = rm.umedida_id)
							WHERE
							  mb.ordencompra_id = ".$prefijo."LOGABA.detalleordencompra.ordencompra_id AND
							  mbd.recurso_id = ".$prefijo."LOGABA.detallecotizacion.material_id
							GROUP BY
							  mbd.recurso_id,
							  mb.ordencompra_id) > 0,(SELECT
							  (SUM(mbd.movimientobodegadetalle_punitario * rm.recursoumedida_factor)) / COUNT(mbd.movimientobodegadetalle_id) AS precio
							FROM
							  movimientobodega AS mb
							  INNER JOIN movimientobodegadetalle AS mbd ON (mb.movimientobodega_id = mbd.movimientobodega_id)
							  INNER JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON (mbd.recurso_id = rm.recurso_id)
							  AND (mbd.umedida_id = rm.umedida_id)
							WHERE
							  mb.ordencompra_id = ".$prefijo."LOGABA.detalleordencompra.ordencompra_id AND
							  mbd.recurso_id = ".$prefijo."LOGABA.detallecotizacion.material_id
							GROUP BY
							  mbd.recurso_id,
							  mb.ordencompra_id),(((".$prefijo."LOGABA.detallecotizacion.detallecotizacion_precio - ".$prefijo."LOGABA.detallecotizacion.detallecotizacion_descuento) * ".$result['moneda_factor']." ) * `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_factor))
							AS precio,
							
							SUM(".$prefijo."LOGABA.detallecotizacion.detallecotizacion_cantidad) AS cantidad
							
							FROM
							  ".$prefijo."LOGABA.detallecotizacion
							  INNER JOIN ".$prefijo."LOGABA.detalleordencompra ON (".$prefijo."LOGABA.detallecotizacion.detallecotizacion_id = ".$prefijo."LOGABA.detalleordencompra.detallecotizacion_id)
							  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra ON (".$prefijo."LOGABA.detalleordencompra.detalleprocesocompra_id = ".$prefijo."LOGABA.detalleprocesocompra.detalleprocesocompra_id)
							  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (".$prefijo."LOGABA.detallecotizacion.material_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
							  AND (".$prefijo."LOGABA.detallecotizacion.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id)
							WHERE			       
							  ".$prefijo."LOGABA.detalleordencompra.ordencompra_id = ".$result['ordencompra_id']." AND 
							  ".$prefijo."LOGABA.detallecotizacion.material_id = ".$result2['recurso_id']."  ";
			        $detalle= $base8->GetRow($sql);
					$total = $detalle['cantidad'] * $detalle['precio'];

					$sql="INSERT INTO ztemp_comprasporpartidas (ordencompra_id, valor, usuario_id, recurso_id, cantidad) VALUES(".$result['ordencompra_id'].",$total,'$nombreUsuario', ".$result2['recurso_id'].", '".$detalle['cantidad']."')";
		            $base2->Execute($sql);
			?>		    	
				   <td style="text-align: right"<?=formatoNumero($detalle['cantidad']); ?> </td>
				   <td style="text-align: right">$ <?=formatoNumero($detalle['precio']);?></td>
				   <td style="text-align: right">$ <?=formatoNumero($total);?> </td> 
			    	
	<?php   $x++;  } 
	          // $totalFinal = $totalFinal + $total;
	?> </tr> 	
	    
	<?php    
	//print_r($oc);
    }    
    
	?> <tr> <? 
	foreach($results as $result){	
    
	$sql="SELECT SUM(valor) as valor FROM ztemp_comprasporpartidas WHERE ordencompra_id = ".$result['ordencompra_id']." AND usuario_id = '$nombreUsuario' ";
    $valor=$base2->GetOne($sql);
?>

		          <td style="text-align: right">O.C. <?=$result['ordencompra_id']; ?> </td>
				  <td style="text-align: right"></td>
				  <td style="text-align: right">$ <?=formatoNumero($valor); ?></td> 
		
<?    $valorFinal = $valorFinal + $valor;
   } ?>		</tr>
       <tr height="25">
	             <td style="text-align: right" colspan="3">$ <?=formatoNumero($valorFinal); ?></td>
	   </tr>
</table>
</div>
<?
}
?>
  