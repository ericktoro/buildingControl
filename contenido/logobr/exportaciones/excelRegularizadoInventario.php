<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=controlInventario.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;
$fechaHasta=$_REQUEST['fecha'];

$idProyecto=$_REQUEST['idProyecto'];


 if (isset($_REQUEST['idInventario'])){
$idInventario=$_REQUEST['idInventario'];
$sql="SELECT 
  ".$prefijo."LOGOBR.inventario.proyecto_id,
 ".$prefijo."LOGOBR.inventario.inventario_fecha,
  ".$prefijo."LOGOBR.inventario.inventario_realizadopor,
  ".$prefijo."LOGOBR.inventario.inventario_finalizadopor,
   DATE_FORMAT( ".$prefijo."LOGOBR.inventario.inventario_aprobadofecha,'%d-%m-%Y') as fecha,
   DATE_FORMAT( ".$prefijo."LOGOBR.inventario.inventario_aprobadofecha,'%H:%i:%s') as hora,
  ".$prefijo."LOGOBR.inventario.inventario_estado,
    ".$prefijo."LOGOBR.inventario.inventario_aprobadopor, 
	  ".$prefijo."LOGOBR.inventario.inventario_aprobadofecha
FROM
  ".$prefijo."LOGOBR.inventario
WHERE
  (inventario.inventario_id = '".$idInventario."')";
	$digitado=$base8->GetRow($sql);
	$fechaHasta=$digitado['inventario_fecha'];
	
$sqlSwitch=",   inventariodetalle.inventariodetalle_valor as valor,
 inventariodetalle.inventariodetalle_cuenta,
 inventariodetalle.inventariodetalle_saldo, 
 inventariodetalle.tipomovimiento_id, inventariodetalle.inventariodetalle_obs,  
 inventariodetalle.inventariodetalle_cantidad as cantidad
   FROM
  ".$prefijo."LOGOBR.movimientobodega
  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
  INNER JOIN ".$prefijo."LOGOBR.tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = ".$prefijo."LOGOBR.tipomovimiento.tipomovimiento_id)
  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id) 
  INNER JOIN `inventariodetalle` ON (".$prefijo."LOGABA.recurso.recurso_id = `inventariodetalle`.recurso_id)
WHERE `".$prefijo."LOGOBR`.`inventariodetalle`.inventario_id = $idInventario AND ";
}else{
$sqlSwitch="
   FROM
  ".$prefijo."LOGOBR.movimientobodega
  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
  INNER JOIN ".$prefijo."LOGOBR.tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = ".$prefijo."LOGOBR.tipomovimiento.tipomovimiento_id)
  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
WHERE ";
}


$sqlp="SELECT 
	  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
	  ".$prefijo."GESPRO.proyecto.proyecto_nombrecorto,
	  ".$prefijo."GESPRO.proyecto.proyecto_sigla,
	  ".$prefijo."GESPRO.proyecto.proyecto_codigo, 
	  ".$prefijo."remuneracion.empresa.empresa_nombre,
	  ".$prefijo."remuneracion.empresa.empresa_codigo
FROM
	  ".$prefijo."GESPRO.proyecto
	  INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
WHERE
  ".$prefijo."GESPRO.proyecto.proyecto_codigocopre=$idProyecto";
	$resultsp=$base8->GetArray($sqlp);
	foreach ($resultsp as $resultp){
	$proyecto_nombre=$resultp[proyecto_nombre];
	$empresa_nombre=$resultp[empresa_nombre];
	$empresa_codigo=$resultp[empresa_codigo];
	}




	
 
 $sql2="SELECT 
  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id,
  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS fisico, 
  
  SUM(if(tipomovimiento.tipomovimiento_es = 'S',(movimientobodegadetalle.movimientobodegadetalle_cantidadbase * movimientobodegadetalle.movimientobodegadetalle_punitario) *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase * movimientobodegadetalle.movimientobodegadetalle_punitario)) AS monetario, 
  
  `".$prefijo."LOGABA`.`recurso`.recurso_nombre 
$sqlSwitch
  (movimientobodega.proyecto_id = '".$idProyecto."') AND 
  (movimientobodega.movimientobodega_fecha <= '$fechaHasta') 
GROUP BY
  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id";
  
	$results=$base8->GetArray($sql2);
?>
<table width="100%" cellpadding="0" cellspacing="0">
			<tr>
				<th width="70%" align="center" colspan="6">CONTROL DE INVENTARIO</th>		
				<th width="30%" align="right" >FOLIO <?php echo utf8_decode('�')." ".$idInventario;?> </th>			
			</tr>
			<tr>
		 <td width="20%">NOMBRE EMPRESA </td>
		 <td width="30%" colspan="3"><?= $empresa_nombre; ?></td>
		 <td width="20%">OBRA </td>
		 <td width="30%" colspan="2"><?= $proyecto_nombre; ?></td>
	  </tr>
	  <tr>
		 <td width="20%">CONTROL DE STOCK AL </td>
		 <td width="30%" colspan="6" align="left"><?= substr($fechaHasta,"8","2")."-".substr($fechaHasta,"5","2")."-".substr($fechaHasta,"0","4") ?></td>
	  </tr>
	  <tr>
		 <td width="20%">REGULARIZADO POR </td>
		 <td width="30%" colspan="3"><?php echo $aprobadopor=$base8->GetOne("SELECT concat(personal_nombre,' ',personal_apaterno) FROM ".$prefijo."remuneracion.personal WHERE personal_usuariosistema=(select inventario_aprobadopor from inventario where inventario_id='".$idInventario."')"); ?></td>
		 <td width="20%">FECHA </td>
		 <td width="30%" colspan="2"><?php echo $digitado['fecha']. "   HORA: ".$digitado['hora']?></td>
	  </tr>
	  	 
		<tr>
		 <td>C&Oacute;DIGO</td>
		 <td >DETALLE DEL INSUMO</td>
		 <td >VALOR </td>
		 <td >TOTAL STOCK EN BODEGA</td>
		 <td >VALORIZACION DE STOCK</td>
		 <td >FECHA &Uacute;LTIMO MOVIMIENTO</td>
		 <td >TIPO</td>
		 <td >CANTIDAD EN BODEGA</td>
		 <td >DIFERENCIA SALDO</td>
		 <td >REGULARIZACI&Oacute;N</td>
		 <td >OBSERVACIONES</td>
		</tr>
	  
			
<?php 

	foreach ($results as $result){	
	
	$saldoFisico	=$result['fisico'];			
							if ($saldoFisico>0){
							$sql="SELECT 
							  DATE_FORMAT(`movimientobodega`.movimientobodega_fecha,'%d-%m-%Y'), 
							   `tipomovimiento`.tipomovimiento_id
							FROM
							  `movimientobodega`
							  INNER JOIN `movimientobodegadetalle` ON 
							  (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
							  INNER JOIN `tipomovimiento` ON 
							  (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
							WHERE
							  `movimientobodega`.proyecto_id = '".$idProyecto."' AND 
							  `movimientobodegadetalle`.recurso_id = ".$result['recurso_id']."
							ORDER BY
							  `movimientobodega`.movimientobodega_fecha DESC LIMIT 1";
							$movimiento=$base8->GetRow($sql); 
		
		
							 ?>
			<tr height="25" >
				<td class="total" align="center"><?=$result['recurso_id'];?></td>	
				<td class="total" align="left"><?=$result['recurso_nombre'];?></td>
				<td class="total" align="right"><?=$result['valor'];?></td>
				<td class="total" align="right"><?=number_format($saldoFisico,2,",",".")." ".$result['umedida_corto'];?></td>
				<td class="total" align="left"><?=number_format($result['valor']*$result['cantidad'],0,",",".");?></td>
				<td class="total" align="left"><?=$movimiento[0];?></td>
				<td class="total" align="left"><?=$movimiento[1];?></td>
				<td class="total" align="left"><?=number_format($result['inventariodetalle_cuenta'],2,",",".");?></td>
				<td class="total" align="left"><?=number_format($result['inventariodetalle_saldo'],0,",",".");?></td>
				<td class="total" align="left"><?=$result['inventariodetalle_obs'];?></td>
				
					
			</tr>
			
<?php		}
		}	
?>
			
			
			</tbody></table>

			<table width="100%"><tr><td align="center" colspan="13"></td></tr></tbody></table>
