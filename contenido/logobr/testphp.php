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
     
	 $sql ="SELECT 
  `LOGABA`.`recurso`.recurso_id,
  `LOGABA`.`recurso`.recurso_nombre,
  `LOGABA`.`umedida`.umedida_corto,
  SALDO_FISICO($idProyecto,`LOGABA`.`recurso`.recurso_id,'$fechaHasta') AS fisico,
  SALDO_MONETARIO($idProyecto,`LOGABA`.`recurso`.recurso_id,'$fechaHasta') AS valorizado, 
  
  (SELECT 
  DATE_FORMAT(`movimientobodega`.movimientobodega_fecha,'%d-%m-%Y')
FROM
  `movimientobodega`
  INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
WHERE
  `movimientobodega`.proyecto_id = $idProyecto AND 
  `movimientobodegadetalle`.recurso_id =  `LOGABA`.`recurso`.recurso_id
ORDER BY
  `movimientobodega`.movimientobodega_fecha DESC LIMIT 1) AS FECHAULTIMOMOV,
   
  (SELECT
  `tipomovimiento`.tipomovimiento_id
FROM
  `movimientobodega`
  INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
WHERE
  `movimientobodega`.proyecto_id = $idProyecto AND 
  `movimientobodegadetalle`.recurso_id =  `LOGABA`.`recurso`.recurso_id
ORDER BY
  `movimientobodega`.movimientobodega_fecha DESC LIMIT 1) AS TIPO, 
  inventariodetalle_inventario,
  inventariodetalle_cuenta, 
 inventariodetalle_saldo,
 tipomovimiento_id,
  inventariodetalle_obs
FROM
  LOGABA.recurso
  INNER JOIN LOGABA.recursoumedida ON (LOGABA.recurso.recurso_id = LOGABA.recursoumedida.recurso_id)
  INNER JOIN LOGABA.umedida ON (LOGABA.recursoumedida.umedida_id = LOGABA.umedida.umedida_id)
  INNER JOIN `inventariodetalle` ON (LOGABA.recurso.recurso_id = `inventariodetalle`.recurso_id)
  INNER JOIN `inventario` ON (`inventariodetalle`.inventario_id = `inventario`.inventario_id)
WHERE `LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P' AND 
 `LOGOBR`.`inventariodetalle`.inventario_id = '$idInventario' AND
  ( `LOGOBR`.`inventario`.inventario_estado = 'F'  OR `LOGOBR`.`inventario`.inventario_estado = 'V') AND 
  SALDO_FISICO($idProyecto,`LOGABA`.`recurso`.recurso_id,'$fechaHasta')>0";
  
   $sql="SELECT 
 `LOGABA`.`recurso`.recurso_id,
  `LOGABA`.`recurso`.recurso_nombre,
  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS fisico, 
  
  SUM(if(tipomovimiento.tipomovimiento_es = 'S',(movimientobodegadetalle.movimientobodegadetalle_cantidadbase * movimientobodegadetalle.movimientobodegadetalle_punitario) *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase * movimientobodegadetalle.movimientobodegadetalle_punitario)) AS valorizado, 
  

  inventariodetalle_inventario,
  inventariodetalle_cuenta, 
 inventariodetalle_saldo,
 inventariodetalle.tipomovimiento_id,
  inventariodetalle_obs
FROM
  LOGOBR.movimientobodega
  INNER JOIN LOGOBR.movimientobodegadetalle ON (LOGOBR.movimientobodega.movimientobodega_id = LOGOBR.movimientobodegadetalle.movimientobodega_id)
  INNER JOIN LOGOBR.tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = LOGOBR.tipomovimiento.tipomovimiento_id)
  INNER JOIN `LOGABA`.`recurso` ON (LOGOBR.movimientobodegadetalle.recurso_id = `LOGABA`.`recurso`.recurso_id)
    INNER JOIN `inventariodetalle` ON (LOGABA.recurso.recurso_id = `inventariodetalle`.recurso_id)
  INNER JOIN `inventario` ON (`inventariodetalle`.inventario_id = `inventario`.inventario_id)
WHERE  
( `LOGOBR`.`inventario`.inventario_estado = 'F'  OR `LOGOBR`.`inventario`.inventario_estado = 'V') AND 
`LOGOBR`.`inventariodetalle`.inventario_id = '".$idInventario."' AND
  (movimientobodega.proyecto_id = '".$idProyecto."') AND 
  (movimientobodega.movimientobodega_fecha <= '".$fechaHasta."')  
GROUP BY
  LOGOBR.movimientobodegadetalle.recurso_id";
  
	//print $sql;
	$resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	$results2= $base8->GetArray($sql);
	
	

	$visadopor=$base8->GetOne("SELECT concat(personal_nombre,' ',personal_apaterno) FROM remuneracion.personal WHERE personal_usuariosistema=(select inventario_aprobadopor from inventario where inventario_id='".$idInventario."' AND 
	inventario_aprobadopor IS NOT NULL AND 
	inventario_aprobadopor <>'')");
	
	if ($cuenta_registros>0){
?>

<table width="100%"><tr><td align="left"><?php if ($visadopor){
$bloquearEditar=' readonly="readonly" ';
echo "VISADO POR: ".$visadopor;}else{?>
<input type="button" id="visar" onclick="visarInventario()"   value="Visar el Inventario" class="boton">
<?php }
?>
				</td><td align="right"><a href="pdfRegularizadoInventario.php?fecha=<?=$fechaHasta?>&idProyecto=<?=$idProyecto?>&idInventario=<?=$idInventario?>" target="_blank"><img src="imagenes/pdf.png" width="25px" height="25px" border="0" /></a>
				</td></tr></tbody></table>
<table width="100%" cellpadding="0" cellspacing="0">
			<tr>
				<th width="5%">C&oacute;digo</th>
				<th width="20%">Detalle del Insumo</th>
				<th width="5%">PMP</th>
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
		
		$sumaValorizado=$sumaValorizado+$result['valorizado'];
	
		$sql="SELECT 
  tipomovimiento_id,
  tipomovimiento_nombre
FROM
  tipomovimiento
WHERE
tipomovimiento_reg = 1";
		$result3= $base8->GetArray($sql);
		
		$sql="SELECT 
		  tipomovimiento_nombre
		FROM
		  tipomovimiento
		WHERE
		tipomovimiento_reg = 1 AND tipomovimiento_id ='".$result['tipomovimiento_id']."' ORDER BY tipomovimiento_nombre";
		$nombreRegularizacion= $base8->GetOne($sql);
		
		?>
			<tr height="25">
				<td class="total" align="center"><?=$result['recurso_id'];?></td>	
				<td class="total" align="left"><?=$result['recurso_nombre'];?></td>
				<td class="total" align="right"><?=number_format(($result['valorizado']/$result['fisico']),0,",",".");?></td>
				<td class="total" align="right"><?=number_format($result['fisico'],0,",",".")." ".$result['umedida_corto'];?></td>
				<td class="total" align="right"><?=number_format($result['valorizado'],2,",",".");?></td>
				<td class="total" align="right"><?=number_format($result['inventariodetalle_cuenta'],0,",",".");?></td>
				<td class="total" align="right"><?=number_format($result['inventariodetalle_saldo'],0,",",".");?></td>
				<td class="total" align="left">
				<?php if ($visadopor){echo $result['tipomovimiento_id'];}else{
				?><select id="regularizacion[<?=$result['recurso_id']?>]"  onchange="editarInventario(this.value,<?=$result['recurso_id'].",'regularizacion'";?>);">
				<option value="0">Seleccione</option>
				<?php foreach ($result3 as $resultx){	?>
				<option value="<?=$resultx['tipomovimiento_id'];?>" <?php if ($resultx['tipomovimiento_id']==$result['tipomovimiento_id']){echo $sel;}?> ><?=$resultx['tipomovimiento_nombre'];?></option>
				<?php }?>
				</select>
				<?php
				 }?>
				</td>
				<td class="total" align="right"><input type="text" id="obs[<?=$result['recurso_id']?>]" <?=$bloquearEditar;?> size="30" onblur="editarInventario(this.value,<?=$result['recurso_id'].",'obs'";?>);" value="<?=$result['inventariodetalle_obs'];?>"></td>
			</tr>
			
<?php		}
			
?>
			<tr height="25">
				<td colspan="4" class="total" align="right">TOTAL</td>
				<td  class="total" align="right"> <?=number_format($sumaValorizado,0,",",".");?></td>
				<td  class="total" align="right" colspan="4"><input type="hidden" id="idProyecto"   value="<?=$idProyecto;?>">
				<input type="hidden" id="fecha"   value="<?=$fechaHasta;?>"></td>		
			</tr>
			
			</tbody></table>
			<table width="100%"><tr><td align="center"><?=$cuenta_registros;?> Registros Encontrados</td></tr></tbody></table>
<?php 
			include_once('paginacionTablaAjaxEditarInventario.php'); 
			}else{
?>
			<table width="100%"><tr><td align="center">No Existe el Folio</td></tr></tbody></table>
<?php 
			}
}
?>
