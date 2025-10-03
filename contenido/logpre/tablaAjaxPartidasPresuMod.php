<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
     if (isset($_REQUEST['idCapitulo']))
     {
          $idCapitulo = $_REQUEST['idCapitulo'];
     }
	 if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
	 }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
		  if($opcion == "eliminar"){ $bloquear='onkeydown="return false"'; }
	 }

		//paginar
	 	$TAMANO_PAGINA = 8;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
	 //QUERY LISTADO DATOS EN LA TABLA
     $sql="SELECT DISTINCT(pa.partida_codigo), pa.partida_nombre, um.umedida_corto FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr JOIN ".$prefijo."LOGPRE.partida AS pa ON pr.partida_codigo = pa.partida_codigo JOIN ".$prefijo."LOGABA.umedida AS um ON pa.umedida_codigo = um.umedida_id WHERE pa.capitulo_codigo = '$idCapitulo' AND pr.presupuesto_id = '$idPresupuesto'";
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

//se empieza a armar la tabla:

?>
<fieldset>
<legend>Partidas<a href="javascript:agregarPartidaPresupuesto(<?= $result['recurso_id']; ?>,<?= $idPartida; ?>)"><img src="<?= IMAGENES_DIR ?>new.png" width="23px" height="23px" border="0" /></a></legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="10%" align="center">N</td>
	  		<td width="45%" align="center">Nombre</td>
			<td width="10%" align="center">UM</td>
			<td width="15%" align="center">Cantidad</td>
			<td width="20%" align="center">$</td>
	</tr>
<?     
     $par ="even";    
     foreach($results AS $result)
     {	 
	 ////////////////////////////////RECURSOS/////////////////////////////////////
	 $sql = "SELECT * FROM presupuestorecursos WHERE presupuesto_id = '$idPresupuesto' AND capitulo_codigo = '$idCapitulo' AND partida_codigo = '".$result['partida_codigo']."' AND cargo_id = 0";
	 $resultado= $base4->Execute($sql);	
	 $cuenta_registros=$resultado->RecordCount();
	 $resultados=$base4->GetArray($sql);	
	    if($cuenta_registros > 0){ 
		    $sumaCantdadRecur=0;
			foreach($resultados AS $resulta)
			{
			$cantidadRecur = $resulta['recurso_precio'] * $resulta['presupuestorecursos_recursocantidad'];
			$sumaCantdadRecur = $sumaCantdadRecur + $cantidadRecur;
			$cantidadPartida=$resulta['presupuestorecursos_partidacantidad'];
			}
			$cantidadFinal=$cantidadFinal + $sumaCantdadRecur;
		}
		else { $sumaCantdadRecur = 0; $cantidadPartida = 0;}
	
	/////////////////////////////////////////////////////MANO DE OBRA	
	$sql = "SELECT * FROM presupuestorecursos WHERE presupuesto_id = '$idPresupuesto' AND capitulo_codigo = '$idCapitulo' AND partida_codigo = '".$result['partida_codigo']."' AND recurso_id = 0";
	 $resultadoss= $base4->Execute($sql);	
	 $cuenta_registros2=$resultadoss->RecordCount();
	 $resultados2=$base4->GetArray($sql);	
	    if($cuenta_registros2 > 0){ 
		    $sumaCantdadRecur2=0;
			foreach($resultados2 AS $resulte)
			{
			$cantidadRecur2 = $resulte['recurso_precio'] * $resulte['presupuestorecursos_recursocantidad'];
			$sumaCantdadRecur2 = $sumaCantdadRecur2 + $cantidadRecur2;
			$valorLey=$sumaCantdadRecur2 * 0.35;
			$totales=$valorLey + $sumaCantdadRecur2;
			$cantidadPartida2=$resulte['presupuestorecursos_partidacantidad'];
			}
			$cantidadFinal2=$cantidadFinal2 + $sumaCantdadRecur2;
		}
		else { $sumaCantdadRecur2 = 0; $totales= 0;}	
		/////////total//////
		$finals=$sumaCantdadRecur + $totales;
?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['partida_codigo']; ?></td>
	   <td align="left"><?=$result['partida_nombre']; ?></td>
	   <td align="center"><?=$result['umedida_corto']; ?></td>
	   <td align="center"><input type="text" id="cantidadPartida" onBlur="refrescarTablaRecursosPresuMod(<?=$result['partida_codigo']; ?>,this.value); refrescarTablaManoObraPresuMod(<?=$result['partida_codigo']; ?>,this.value); guardarPresupuestoRecursoMod(<?=$result['partida_codigo']; ?>,this.value,<?=$idCapitulo; ?>,'<?=$opcion; ?>')" size="4" value="<?=$cantidadPartida; ?>"  <?=$bloquear; ?> /></td>
	   <td align="left">$ <?=formatoNumero($finals); ?></td>
   </tr>
<?
    //cambio de colores de las filas
	$finales = $finales + $finals;
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     }
?>
   <tr height="25">
  	   <td align="center" colspan="4" class="sized1"></td>
	   <td align="left" class="sized1">$ <?= formatoNumero($finales); ?></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxPartidasPresuMod.php'); ?>
</fieldset>
<?
}
?>
