<?
include("../../../lib/config.php");
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=regularizaciones_".date('Y-m-d H:i:s').".xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;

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
	 	$results= $base8->GetArray($sql);
		//print $sql;
?>

<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">

    <tr height="20">
            <th width="5%" align="center">Folio</th>
	  		<th width="15%" align="center">Proveedor</th>
  			<th width="18%" align="center">SubContrato</th>
  			<th width="15%" align="center">Valor Facturacion</th>
  			<th width="5%" align="center">O.C</th>
  			<th width="8%" align="center">F. Inicio</th>
  			<th width="7%" align="center">F. Termino</th>  			  	
  			<th width="15%" align="center">Consumido</th> 
            <th width="25%" align="center">Partida</th> 		
	</tr>
<?php 

foreach ($results as $result){
?>
  <tr height="20">
       <td class="total" align="center"><?=$result['subcontrato_id']?></td>
       <td class="total" align="left"><?=$result['proveedor_nombre']?></td>
	   <td class="total" align="left"><?=$result['subcontrato_nombre']?></td>
	   <td class="total" align="right"><?=formatoNumero2($result['subcontrato_facturacion'],0)?></td>	
	   <td class="total" align="right"><?=$result['ordencompra_id']?></td>
	   <td class="total" align="center"><?=$result['subcontrato_fechainicio']?></td>   
	   <td class="total" align="center"><?=$result['subcontrato_fechatermino']?></td>
	   <td class="total" align="right">$ <?=formatoNumero2($result['totalCargado'],0)?></td>
       <td class="total" align="left"><?=$result['partida_nombre']?></td>
  </tr>
  
<?php 
}

?>
  <tr height="20">
       <td class="total" align="center" colspan="9">Numero de registros encontrados: <?=$cuenta_registros?></td>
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
