<?
include("../../lib/config.php");
//$base8->debug=true;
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
	 if (isset($_REQUEST['ordenCompra']))
     {
          $ordenCompra = $_REQUEST['ordenCompra'];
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
				  subcontrato.subcontrato_nombre,
				  subcontrato.subcontrato_facturacion,
				  date_format(subcontrato.subcontrato_fechainicio, '%d-%m-%Y') AS subcontrato_fechainicio,
				  date_format(subcontrato.subcontrato_fechatermino, '%d-%m-%Y') AS subcontrato_fechatermino,
				  ".$prefijo."logistica.proveedor.proveedor_nombre,
				  ".$prefijo."LOGPRE.partida.partida_nombre,
				  subcontrato.subcontrato_id,
				  subcontrato.subcontrato_montomanoobra,
				  subcontrato.subcontrato_montomaterial,
				  subcontrato.ordencompra_id,
				  subcontrato.proyecto_id,
				  ".$prefijo."LOGABA.moneda.moneda_signo,
				  subcontratopartida.`subcontratopartida_id`,
				  (SELECT SUM(e.estadopago_valor) FROM
				  `subcontratopartida` AS sp
				  INNER JOIN estadopago AS e ON (sp.subcontratopartida_id = e.subcontratopartida_id)
				  INNER JOIN `subcontrato` AS s ON (sp.subcontrato_id = s.subcontrato_id) 
				  WHERE
  					s.subcontrato_id = subcontrato.subcontrato_id) AS totalCargado
				FROM
				  ".$prefijo."LOGABA.ordencompra
				  INNER JOIN subcontrato ON (".$prefijo."LOGABA.ordencompra.ordencompra_id = subcontrato.ordencompra_id)
				  INNER JOIN ".$prefijo."LOGABA.cotizacion ON (".$prefijo."LOGABA.ordencompra.cotizacion_id = ".$prefijo."LOGABA.cotizacion.cotizacion_id)
				  INNER JOIN ".$prefijo."logistica.proveedor ON (".$prefijo."LOGABA.cotizacion.proveedor_id = ".$prefijo."logistica.proveedor.proveedor_id)
				  LEFT OUTER JOIN subcontratopartida ON (subcontrato.subcontrato_id = subcontratopartida.subcontrato_id)
				  LEFT OUTER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (subcontratopartida.subcontratopartida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
				  LEFT OUTER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
				  INNER JOIN ".$prefijo."LOGABA.moneda ON (".$prefijo."LOGABA.cotizacion.moneda_id = ".$prefijo."LOGABA.moneda.moneda_id)
			   WHERE subcontrato.subcontrato_estado = 1 ";
		if($idProveedor != ''){ $sql.=" AND ".$prefijo."logistica.proveedor.proveedor_id = $idProveedor "; }
		if($idPartida != ''){ $sql.=" AND subcontratopartida.subcontratopartida_id = $idPartida "; }
		if($ordenCompra != ''){ $sql.=" AND subcontrato.ordencompra_id = $ordenCompra "; }
		if($idProyecto != ''){ $sql.=" AND subcontrato.proyecto_id = $idProyecto "; }
		$sql.=" AND subcontrato.subcontrato_fechainicio BETWEEN '$start_date' AND '$end_date' ";
		$sql.="	GROUP BY subcontrato.subcontrato_id 
		        ORDER BY subcontrato.subcontrato_nombre ";
	    $resultado= $base8->Execute($sql);	
		$cuenta_registros=$resultado->RecordCount();		
		$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
		//print $sql;
?>
<br>
<center>
<p>Detalle</p>
<table class="table table-bordered table-striped">
  <tr >
	<td width="5%" colspan="9" style="text-align: right"><a href="contenido/logobr/exportaciones/excelRegularizaciones.php?idProveedor=<?=$idProveedor?>&idPartida=<?=$idPartida?>&ordenCompra=<?=$ordenCompra?>&start_date=<?=$start_date?>&end_date=<?=$end_date?>"><img src="imagenes/xls.png" alt="xls" border="0" width="45" height="45" /></a></td>
  </tr>
    <tr>
            <th width="5%" style="text-align: center">Folio</th>
	  		<th width="15%" style="text-align: center">Proveedor</th>
  			<th width="18%" style="text-align: center">SubContrato</th>
  			<th width="15%" style="text-align: center">Valor Facturacion</th>
  			<th width="5%"  style="text-align: center">O.C</th>
  			<th width="8%"  style="text-align: center">F. Inicio</th>
  			<th width="7%"  style="text-align: center">F. Termino</th>  			  	
  			<th width="15%" style="text-align: center">Consumido</th> 
            <th width="25%" style="text-align: center">Partida</th> 		
	</tr>
<?php 

foreach ($results as $result){
?>
  <tr>
       <td style="text-align: center"><?=$result['subcontrato_id']?></td>
       <td style="text-align: left"><?=$result['proveedor_nombre']?></td>
	   <td style="text-align: left"><?=$result['subcontrato_nombre']?></td>
	   <td style="text-align: right"><?=formatoNumero2($result['subcontrato_facturacion'],0)?></td>	
	   <td style="text-align: right"><?=$result['ordencompra_id']?></td>
	   <td style="text-align: center"><?=$result['subcontrato_fechainicio']?></td>   
	   <td style="text-align: center"><?=$result['subcontrato_fechatermino']?></td>
	   <td style="text-align: right">$ <?=formatoNumero2($result['totalCargado'],0)?></td>
       <td style="text-align: left"><?=$result['partida_nombre']?></td>
  </tr>
  
<?php 
}

?>
  <tr>
       <td style="text-align: center" colspan="9">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxInformeSubContratos.php'); ?>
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
