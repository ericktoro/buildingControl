<?
include("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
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
	 
	 //print $idProveedor;
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	 
	 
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
		if($idRecurso != ''){ $sql.=" AND `recurso`.recurso_id = $idRecurso "; }
		if($idProyecto != '' && $idProyecto != '0'){ $sql.=" AND `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto "; }
		$sql.=" AND `ordencompra`.ordencompra_fecha BETWEEN '$start_date' AND '$end_date' ";
		$sql.="	ORDER BY `".$prefijo."logistica`.`proveedor`.proveedor_nombre, 
				  recurso.recurso_nombre, `".$prefijo."LOGPRE`.`partida`.partida_nombre, `ordencompra`.ordencompra_fecha ";
	    $resultado= $base2->Execute($sql);	
		$cuenta_registros=$resultado->RecordCount();		
		$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 	$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
		//print $idProveedor;
?>
<br>
<center>
<p>Detalle</p>
<div align="right"><a href="contenido/logobr/exportaciones/excelInformeHistoricoPrecios.php?idProyecto=<?=$idProyecto;?>&idRecurso=<?=$idRecurso;?>&idPartida=<?=$idPartida;?>&idProveedor=<?=$idProveedor;?>&start_date=<?=$start_date;?>&end_date=<?=$end_date;?>" target="_blank" ><img border="0" src="imagenes/xls.png" alt="Exportar a Excel" width="45px" height="45px" /></a></div>

<table class="table table-bordered table-striped">
    <tr>
            <th width="10%" style="text-align: center">Obra</th>
	  		<th width="15%" style="text-align: center">Proveedor</th>
  			<th width="18%" style="text-align: center">Material</th>
  			<th width="5%" style="text-align: center">Moneda</th>
  			<th width="10%" style="text-align: center">P. Unitario</th>
  			<th width="5%" style="text-align: center">Cantidad</th>
  			<th width="5%" style="text-align: center">U.M</th>
  			<th width="5%" style="text-align: center">O.C</th>  	
  			<th width="17%" style="text-align: center">Partida</th>  
  			<th width="15%" style="text-align: center">Fecha</th> 		
	</tr>
<?php 

foreach ($results as $result){
?>
  <tr>
       <td style="text-align: left"><?=$result['proyecto_nombre']?></td>
       <td style="text-align: left"><?=$result['proveedor_nombre']?></td>
	   <td style="text-align: left"><?=$result['recurso_nombre']?></td>
	   <td style="text-align: center"><?=$result['moneda_signo']?></td>
	   <td style="text-align: right"><?=formatoNumero2($result['detallecotizacion_precio'],0)?></td>	
	   <td style="text-align: right"><?=formatoNumero2($result['detallecotizacion_cantidad'],2)?></td>
	   <td style="text-align: center"><?=$result['umedida_corto']?></td>   
	   <td style="text-align: center"><?=$result['ordencompra_id']?></td>
	   <td style="text-align: left"><?=$result['partida_nombre']?></td>
	   <td style="text-align: center"><?=$result['fecha']?></td>
  </tr>
  
<?php 
}

?>
  <tr>
       <td colspan="10" style="text-align: center">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxInformeHistoricoPrecios.php'); ?>
</center>
<?php
}
else{
?>
<center><br><br><br>SELECCIONE PROYECTO!!</center>
<?php 
}	
}
?>
