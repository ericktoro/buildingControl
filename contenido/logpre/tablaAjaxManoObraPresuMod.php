<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
	 if (isset($_REQUEST['valor']))
     {
          $valor = $_REQUEST['valor'];
     }
	 if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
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
   	 $sql="SELECT pa.*, ca.cargos_nombre, ca.cargos_sueldobase FROM ".$prefijo."LOGPRE.partidarecurso AS pa JOIN ".$prefijo."remuneracion.cargos as ca ON pa.cargo_codigo = ca.cargos_codigo JOIN presupuestorecursos AS prs ON pa.cargo_codigo = prs.cargo_id  WHERE pa.partida_codigo = '$idPartida' AND pa.cargo_codigo <> 0 AND pa.recurso_codigo = 0 AND prs.presupuesto_id = '$idPresupuesto'";
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

//se empieza a armar la tabla:
if ($idPartida != 'undefined') {
?>
<fieldset>
<legend>Mano de Obra</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="10%" align="center">N </td>
	  		<td width="30%" align="center">Nombre</td>
			<td width="10%" align="center">UM</td>
			<td width="10%" align="center">Rendimiento</td>
			<td width="10%" align="center">Cantidad</td>
			<td width="15%" align="center">$ Valor</td>
			<td width="15%" align="center">$ Total</td>
	</tr>
<?     
     $par ="even"; 
	 $i=0;   
     foreach($results AS $result)
     {	 
	 $cantidadRecur=$valor * $result['partidarecurso_rendimiento'];
	 $valorFin=($valor * $result['partidarecurso_rendimiento']) * $result['cargos_sueldobase']; 
?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['partidarecurso_id']; ?></td>
	   <td align="left"><?=$result['cargos_nombre']; ?></td>
	   <td align="center">DIA</td>
	   <td align="center"><input type="text" id="factorRecurso<?=$i; ?>" value="<?=$result['partidarecurso_rendimiento']; ?>" size="8" onblur="cambiarFactorObraManoMedidaMod(this.value,<?=$result['cargo_codigo']; ?>,<?=$idPartida; ?>,<?=$valor; ?>); cambiarFactorPresupuesto2Mod(this.value,<?=$result['cargo_codigo']; ?>,<?=$idPartida; ?>,<?=$valor; ?>)"/></td>
	   <td align="center"><input type="hidden" id="cantidad<?=$i; ?>" nombre="cantidad<?=$i; ?>" onBlur="IngresarCantidad(this.value,<?=$i; ?>);" value="<?= $cantidadRecur; ?>" size="4" /><?= $cantidadRecur; ?></td>
	   <td align="center"><input type="text" id="precio<?=$i; ?>" value="<?= formatoNumero(round($result['cargos_sueldobase'])); ?>" size="8" onblur="cambiarPrecioManoObraMod(this.value,<?=$result['cargo_codigo']; ?>,<?=$idPartida; ?>,<?=$valor; ?>); cambiarValorPresupuesto2Mod(this.value,<?=$result['cargo_codigo']; ?>,<?=$idPartida; ?>,<?=$valor; ?>)" /> </td>
	   <td align="left"><input type="hidden" id="totalPrecio<?=$i; ?>" value="<?= $valorFin; ?>"  />$ <?= formatoNumero($valorFin); ?></td>
  </tr>
<?
    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
	
	$sumaFinal=$sumaFinal+$valorFin;
	$i=$i+1;
     }
	 
	if($cuenta_registros > 0){
	$valorLey=$sumaFinal * 0.35;
	$totales=$valorLey + $sumaFinal;
?>	
   <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center">x</td>
	   <td align="left">LEYES SOCIALES 35%</td>
	   <td align="center">DIA</td>
	   <td align="center"></td>
	   <td align="center"></td>
	   <td align="center">35</td>
	   <td align="left">$ <?= formatoNumero($valorLey); ?></td>
  </tr>

<?	
	}
?>
  <tr height="25">
  	   <td align="center" colspan="6"></td>
	   <td align="left">
	   <input type="hidden" id="cantidadColumnas" value="<?=$i; ?>" size="1" onkeydown="return false" />
	   <input type="hidden" id="totalSuma" value="<?= $totales; ?>" size="8" onkeydown="return false" />$ <?= formatoNumero($totales); ?></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxManoObraPresuMod.php'); ?>
</fieldset>
<?
}
}
?>
