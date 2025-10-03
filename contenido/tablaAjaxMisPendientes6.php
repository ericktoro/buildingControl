<?PHP
include ("../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     if (isset($_REQUEST['idProyecto']))
     {
          $idProyecto = $_REQUEST['idProyecto'];
     }
     $fecha=date('Y-m-d');
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	 	 //////////////////////////////////// ORDENES DE COMPRA SIN INGRESOS /////////////////////////////////////
    //paginar
	 	$TAMANO_PAGINA = 5;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
	
	$sql="SELECT 
			  ordencompra.ordencompra_id,
			  ordencompra.ordencompra_fecha,
			  DATE_FORMAT(ordencompra.ordencompra_fecha,'%d-%m-%Y') as fecha2,
			  DATEDIFF(NOW(),ordencompra.ordencompra_fecha) AS diferencia
			FROM
			  cotizacion
			  INNER JOIN ordencompra ON (cotizacion.cotizacion_id = ordencompra.cotizacion_id)
			  INNER JOIN detallecotizacion ON (cotizacion.cotizacion_id = detallecotizacion.cotizacion_id)
			  INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (detallecotizacion.detallesolicitudmaterial_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial ON (".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = ".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id)
			WHERE
			  ".$prefijo."LOGOBR.solicitudmaterial.obra_id = $idProyecto
			GROUP BY
			  ordencompra.ordencompra_id 
			HAVING diferencia > 30";
			
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	//$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base2->GetArray($sql);
	
    //if($cuenta_registros > 0){
	$ordenesCompra = 0;
	 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	    
		  <p>O.C. Sin Ingreso a Bodega (+ 30 Dias)</p>
		  <table class="table table-bordered table-striped">
	 		<tr>
	        	<th style="text-align: center">N O.C.</th>
	        	<th style="text-align: center">Fecha Creacion</th>
				<th style="text-align: center">Dias sin Ingreso</th>
	  		</tr>
	  <?	 
     foreach($results as $result) 
     {	
	 
     $sql=" SELECT 
			  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id,
			  `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_digitacion
			FROM
			  `".$prefijo."LOGOBR`.`movimientobodega`
			WHERE
			  `".$prefijo."LOGOBR`.`movimientobodega`.proyecto_id = $idProyecto AND 
			  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = '".$result['ordencompra_id']."'";
	 $resultadox= $base2->Execute($sql);	
	 $cuenta_registrosx=$resultadox->RecordCount();		  
	 $estado= $base2->GetRow($sql);
	 
	  $sql="   SELECT 
				  `".$prefijo."LOGOBR`.`arriendo`.ordencompra_id
				FROM
				  `".$prefijo."LOGOBR`.`arriendo`
				WHERE
				  `".$prefijo."LOGOBR`.`arriendo`.ordencompra_id = '".$result['ordencompra_id']."' AND 
				  `".$prefijo."LOGOBR`.`arriendo`.proyecto_id = $idProyecto";
	 $resultadoxs= $base2->Execute($sql);	
	 $cuenta_registrosxs=$resultadoxs->RecordCount();		  
	 $estado2= $base2->GetRow($sql);
	 
	
	 		
	if($cuenta_registrosx == 0 && $cuenta_registrosxs == 0){
	$ordenesCompra++;
	
	?><tr>
	        <td ><?=$result['ordencompra_id']?></td>
	        <td ><?=$result['fecha2']?></td>
			<td ><?=$result['diferencia']?></td>
	  </tr><?
    }
	}
	
    ?><tr>
	        <th colspan="3" style="text-align: center">Cantidad de Ordenes de Compra: <?=$ordenesCompra?></th>
	  </tr>
	  </table>
	  <? //include_once('paginarTablaAjaxMisPendientes6.php'); ?>
	  
	 
<?	 
	 
	 
	 
	 
}


?>	 
