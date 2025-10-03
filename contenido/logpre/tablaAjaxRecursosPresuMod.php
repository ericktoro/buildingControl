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
	/*
	 //QUERY LISTADO DATOS EN LA TABLA
     $sql="SELECT r.recurso_nombre, r.recurso_id, r.recurso_precio, 
     pr.partidarecurso_rendimiento, u.umedida_corto  
     FROM ".$prefijo."LOGABA.recursoumedida AS rm 
     JOIN ".$prefijo."LOGABA.recurso AS r ON rm.recurso_id = r.recurso_id 
     JOIN ".$prefijo."LOGPRE.partidarecurso AS pr ON rm.recurso_id = pr.recurso_codigo 
     JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
     JOIN ".$prefijo."LOGPRE.presupuestorecursos AS pre ON r.recurso_id = pre.recurso_id  
     WHERE rm.recursoumedida_tipo = 'P' AND pr.partida_codigo = '$idPartida' 
     AND pre.presupuesto_id = '$idPresupuesto'";
     */
     $sql="SELECT presu.*, rec.recurso_nombre , rec.recurso_precio, um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."LOGABA.recurso AS rec ON presu.recurso_id = rec.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON rec.recurso_id = rm.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS um ON rm.umedida_id = um.umedida_id
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto' 
     AND rm.recursoumedida_tipo = 'P'";
     print $sql;
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

//se empieza a armar la tabla:
if ($idPartida != 'undefined') {
?>
<fieldset>
<legend>Recursos</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="10%" align="center">N</td>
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
	 $valorFin=($valor * $result['partidarecurso_rendimiento']) * $result['recurso_precio']; 
?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['recurso_id']; ?></td>
	   <td align="left"><?=$result['recurso_nombre']; ?></td>
	   <td align="center"><?=$result['umedida_corto']; ?></td>
	   <td align="center"><input type="text" id="factorRecurso<?=$i; ?>" value="<?=$result['partidarecurso_rendimiento']; ?>" size="8" onblur="cambiarFactorRecMedidaMod(this.value,<?=$result['recurso_id']; ?>,<?=$idPartida; ?>,<?=$valor; ?>); cambiarFactorPresupuestoMod(this.value,<?=$result['recurso_id']; ?>,<?=$idPartida; ?>,<?=$valor; ?>)"/></td>
	   <td align="center"><input type="hidden" id="cantidad<?=$i; ?>" nombre="cantidad<?=$i; ?>" onBlur="IngresarCantidad(this.value,<?=$i; ?>);" value="<?= $cantidadRecur; ?>" size="4" /><?= $cantidadRecur; ?></td>
	   <td align="center"><input type="text" id="precio<?=$i; ?>" value="<?= formatoNumero(round($result['recurso_precio'])); ?>" size="8" onblur="cambiarPrecioRecursoMod(this.value,<?=$result['recurso_id']; ?>,<?=$idPartida; ?>,<?=$valor; ?>); cambiarValorPresupuestoMod(this.value,<?=$result['recurso_id']; ?>,<?=$idPartida; ?>,<?=$valor; ?>)" /> </td>
	   <td align="left"><input type="hidden" id="totalPrecio<?=$i; ?>" value="<?= $valorFin; ?>"  />$ <?= formatoNumero($valorFin); ?></td>
  </tr>
<?
    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
	
	$sumaFinal=$sumaFinal+$valorFin;
	$i=$i+1;
     }
	//$i=$i-1;
?>
  <tr height="25">
  	   <td align="center" colspan="6"></td>
	   <td align="left">
	   <input type="hidden" id="cantidadColumnas" value="<?=$i; ?>" size="1" onkeydown="return false" />
	   <input type="hidden" id="totalSuma" value="<?= $sumaFinal; ?>" size="8" onkeydown="return false" />$ <?= formatoNumero($sumaFinal); ?></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxRecursosPresuMod.php'); ?>
</fieldset>
<?
}
}
?>
