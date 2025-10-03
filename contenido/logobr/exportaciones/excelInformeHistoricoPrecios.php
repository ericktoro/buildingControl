<?
include("../../../lib/config.php");
//$base2->debug=true;
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=informeHistoricoPrecios.xls");
header("Pragma: no-cache");
header("Expires: 0");
	 if (isset($_REQUEST['idProveedor']))
     {
          $idProveedor = $_REQUEST['idProveedor'];
     }
	 if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
	 if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];
     }	
	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
     }
 	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
     }
	      
	 $idProyecto=$_COOKIE['Obra'];
	  
	 
if($idProyecto!=""){
	
		$sql="  SELECT 
				  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
				  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo,
				  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
				  date_format(`ordencompra`.ordencompra_fecha,'%d-%m-%Y') as fecha,
				  `recurso`.recurso_nombre,
				  `detallecotizacion`.detallecotizacion_precio,
				  `moneda`.moneda_signo,
				  `ordencompra`.ordencompra_id,
				  `detallecotizacion`.detallecotizacion_cantidad,
				  `umedida`.umedida_corto,
				  `".$prefijo."LOGPRE`.`partida`.partida_nombre
				FROM
				  `ordencompra`
				  INNER JOIN `detalleordencompra` ON (`ordencompra`.ordencompra_id = `detalleordencompra`.ordencompra_id)
				  INNER JOIN `detallecotizacion` ON (`detalleordencompra`.detallecotizacion_id = `detallecotizacion`.detallecotizacion_id)
				  INNER JOIN `cotizacion` ON (`detallecotizacion`.cotizacion_id = `cotizacion`.cotizacion_id)
				  INNER JOIN `".$prefijo."logistica`.`proveedor` ON (`cotizacion`.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id)
				  INNER JOIN `".$prefijo."LOGOBR`.`detallesolicitudmaterial` ON (`detallecotizacion`.detallesolicitudmaterial_id = `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id)
				  INNER JOIN `".$prefijo."LOGOBR`.`solicitudmaterial` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id = `".$prefijo."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`".$prefijo."LOGOBR`.`solicitudmaterial`.partida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
				  INNER JOIN `moneda` ON (`cotizacion`.moneda_id = `moneda`.moneda_id)
				  INNER JOIN `umedida` ON (`detallecotizacion`.umedida_id = `umedida`.umedida_id)
				  INNER JOIN `".$prefijo."GESPRO`.`proyecto` ON (`".$prefijo."LOGOBR`.`solicitudmaterial`.obra_id = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo)
				  INNER JOIN `recurso` ON (`detallecotizacion`.material_id = `recurso`.recurso_id)
				WHERE
				  `ordencompra`.ordencompra_estado = 0 ";
		if($idProveedor != ''){ $sql.=" AND ".$prefijo."logistica.proveedor.proveedor_id = $idProveedor "; }
		if($idPartida != ''){ $sql.=" AND ".$prefijo."LOGPRE.presupuestopartida.partida_id = $idPartida "; }
		if($idRecurso != ''){ $sql.=" AND `recurso`.recurso_id = $idRecurso"; }
		if($idProyecto != '' && $idProyecto != '0'){ $sql.=" AND `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto "; }
		$sql.=" AND `ordencompra`.ordencompra_fecha BETWEEN '".$start_date."' AND '".$end_date."' ";
		$sql.="	ORDER BY `".$prefijo."logistica`.`proveedor`.proveedor_nombre, 
				  recurso.recurso_nombre, `".$prefijo."LOGPRE`.`partida`.partida_nombre, `ordencompra`.ordencompra_fecha ";
	    $resultado= $base2->Execute($sql);
		$cuenta_registros=$resultado->RecordCount();		
	 	$results= $base2->GetArray($sql);
		//print $idProveedor;
?>

<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">

    <tr height="25">
      <th width="15%" align="center">Obra</th>
	  		<th width="15%" align="center">Proveedor</th>
  			<th width="18%" align="center">Material</th>
  			<th width="5%" align="center">Moneda</th>
  			<th width="10%" align="center">P. Unitario</th>
  			<th width="10%" align="center">Cantidad</th>
  			<th width="10%" align="center">U.M</th>
  			<th width="5%" align="center">O.C</th>  	
  			<th width="17%" align="center">Partida</th>  
  			<th width="10%" align="center">Fecha</th> 		
	</tr>
<?php 

foreach ($results as $result){
?>
  <tr height="25">
    <td class="total" align="left"><?=$result['proyecto_nombre']?></td>
       <td class="total" align="left"><?=$result['proveedor_nombre']?></td>
	   <td class="total" align="left"><?=$result['recurso_nombre']?></td>
	   <td class="total" align="center"><?=$result['moneda_signo']?></td>
	   <td class="total" align="right"><?=formatoNumero2($result['detallecotizacion_precio'],2)?></td>	
	   <td class="total" align="right"><?=formatoNumero2($result['detallecotizacion_cantidad'],2)?></td>
	   <td class="total" align="center"><?=$result['umedida_corto']?></td>   
	   <td class="total" align="right"><?=$result['ordencompra_id']?></td>
	   <td class="total" align="left"><?=$result['partida_nombre']?></td>
	   <td class="total" align="left"><?=$result['fecha']?></td>
  </tr>
  
<?php 
}

?>
  <tr height="25">
       <td class="total" align="center" colspan="10">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>	


<?php
}
else{
?>
<center><br><br><br>SELECCIONE PROYECTO!!</center>
<?php 
}	

?>
