<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
     $idProyecto=$_COOKIE['Obra'];
	 
		 if (isset($_REQUEST['idInventario']))
     {
         $idInventario = $_REQUEST['idInventario'];
	 }
    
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
		
	 $fechaHasta=date('Y-m-d');	

  $sql="SELECT 
		 `".$prefijo."LOGABA`.`recurso`.recurso_id,
		  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
		  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS fisico, 
		  
		inventariodetalle_cantidad AS cantidad, 
		  		
		  inventariodetalle_valor as valor,
		  inventariodetalle_cuenta, 
		 inventariodetalle_saldo,
		 inventariodetalle.tipomovimiento_id,
		  inventariodetalle_obs
		FROM
		  ".$prefijo."LOGOBR.movimientobodega
		  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
		  INNER JOIN ".$prefijo."LOGOBR.tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = ".$prefijo."LOGOBR.tipomovimiento.tipomovimiento_id)
		  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			INNER JOIN `inventariodetalle` ON (".$prefijo."LOGABA.recurso.recurso_id = `inventariodetalle`.recurso_id)
		  INNER JOIN `inventario` ON (`inventariodetalle`.inventario_id = `inventario`.inventario_id)
		WHERE  
		`".$prefijo."LOGOBR`.`inventario`.inventario_estado <> '' AND
		`".$prefijo."LOGOBR`.`inventariodetalle`.inventario_id = '$idInventario' AND 
		`".$prefijo."LOGOBR`.`inventario`.proyecto_id = '".$idProyecto."' AND 
		  (movimientobodega.proyecto_id = '".$idProyecto."') AND 
		  (movimientobodega.movimientobodega_fecha <= '".$fechaHasta."') 
		GROUP BY
		  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id";

  
	//print $sql;
	 $resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	$results2= $base8->GetArray($sql); 
	
	print_r($results);

	
	$regularizadopor=$base8->GetOne("SELECT concat(personal_nombre,' ',personal_apaterno) FROM ".$prefijo."remuneracion.personal WHERE personal_usuariosistema=(select inventario_aprobadopor from inventario where inventario_id='".$idInventario."')");
	?>

<table width="100%"><tr><td align="left"><?php if ($regularizadopor){
$bloquearEditar='  disabled="disabled" ';
echo "REGULARIZADO POR: ".$regularizadopor;}else{?>
<input type="button" id="visarInventario" onclick="visarInventario()"   value="Regularizar Inventario" class="boton">
<?php }
?>
				</td><td align="right"><a href="pdfFinalizadoInventario.php?fecha=<?=$fechaHasta?>&idProyecto=<?=$idProyecto?>&idInventario=<?=$idInventario?>" target="_blank"><img src="imagenes/pdf.png" width="25px" height="25px" border="0" /></a>
				</td></tr></tbody></table>
	
<table width="100%" cellpadding="0" cellspacing="0">
			<tr>
				<th width="5%">C&oacute;digo</th>
				<th width="20%">Detalle del Insumo</th>
				<th width="5%">VALOR $</th>
				<th width="10%">Total Stock<br />en Bodega</th>
				<th width="10%">Valorizaci&oacute;n<br />de Stock</th>
				<th width="10%">Cantidad <br />en Bodega</th>
				<th width="10%">Saldo</th>
				<th width="10%">Regularizaci&oacute;n</th>
				<th width="20%">Observaciones</th>
				
			</tr>
			
<?php 
	$sel="selected='selected'";
	foreach ($results as $result){	
		
		$sumaValorizado=$sumaValorizado+($result['valor']*$result['cantidad']);
	
		$sql="SELECT 
		  tipomovimiento_id,
		  tipomovimiento_nombre
		FROM
		  tipomovimiento
		WHERE
		tipomovimiento_reg = 1";
		$result3= $base8->GetArray($sql);
		if ($result['inventariodetalle_saldo']==0){
		$color8="";}
		?>
			<tr height="25" bgcolor="<?=$color8;?>">
				<td class="total" align="center"><?=$result['recurso_id'];?></td>	
				<td class="total" align="left"><?=$result['recurso_nombre'];?></td>
				<td class="total" align="right"><?=number_format($result['valor'],0,",",".");?></td>
				<td class="total" align="right"><?=number_format($result['fisico'],2,",",".")." ".$result['umedida_corto'];?></td>
				<td class="total" align="right"><?=number_format($result['valor']*$result['cantidad'],0,",",".");?></td>
				<td class="total" align="right"><input type="text" id="cuenta[<?=$result['recurso_id']?>]"  readonly="readonly" size="8" onblur="editarInventario(this.value,<?=$result['recurso_id'].",'cuenta',".$result['fisico'];?>);" value="<?=number_format($result['inventariodetalle_cuenta'],2,".","");?>"></td>
				<td class="total" align="right"><input type="text" id="saldo[<?=$result['recurso_id']?>]" readonly="readonly"  size="8" value="<?=number_format($result['inventariodetalle_saldo'],2,".","");?>"></td>
				<td class="total" align="right">
				<select id="regularizacion[<?=$result['recurso_id']?>]" <?=$bloquearEditar;?> onchange="editarInventario(this.value,<?=$result['recurso_id'].",'regularizacion'";?>);">
				<option value="0">Seleccione</option>
				<?php foreach ($result3 as $resultx){	?>
				<option value="<?=$resultx['tipomovimiento_id'];?>" <?php if ($resultx['tipomovimiento_id']==$result['tipomovimiento_id']){echo $sel;}?> ><?=$resultx['tipomovimiento_nombre'];?></option>
				<?php }?>
				</select>
				</td>
				<td class="total" align="right"><input <?=$bloquearEditar;?> type="text" id="obs[<?=$result['recurso_id']?>]" size="30" onblur="editarInventario(this.value,<?=$result['recurso_id'].",'obs'";?>);" value="<?=$result['inventariodetalle_obs'];?>"></td>
			</tr>
			
<?php		}
			
?>
			<tr height="25">
				<td colspan="4" class="total" align="right">TOTAL</td>
				<td  class="total" align="right"> <?=number_format($sumaValorizado,0,",",".");?></td>
				<td  class="total" align="right" colspan="2"><input type="hidden" id="idProyecto"   value="<?=$idProyecto;?>">
				<input type="hidden" id="fecha"   value="<?=$fechaHasta;?>"></td>		
			</tr>
			
			</tbody></table>

<table width="100%"><tr><td align="center"><?=$cuenta_registros;?> Registros Encontrados</td></tr></tbody></table>
<? 
include_once('paginacionTablaAjaxEditarInventario.php'); 
}
?>
