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
   	 //$sql="SELECT pa.*, ca.cargos_nombre, ca.cargos_sueldobase FROM ".$prefijo."LOGPRE.partidarecurso AS pa JOIN ".$prefijo."remuneracion.cargos as ca ON pa.cargo_codigo = ca.cargos_codigo WHERE pa.partida_codigo = '$idPartida' AND pa.cargo_codigo <> 0 AND pa.recurso_codigo = 0";
	 $sql="SELECT prs.*, c.cargos_nombre FROM ".$prefijo."LOGPRE.presupuestorecursos AS prs JOIN ".$prefijo."remuneracion.cargos AS c ON prs.cargo_id = c.cargos_codigo  WHERE prs.partida_codigo = '$idPartida' AND prs.cargo_id <> 0 AND prs.recurso_id = 0 AND prs.presupuesto_id = '$idPresupuesto'";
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
<tr><td align="right"><a href="javascript:ventana(7,<?= $idPresupuesto; ?>,<?= $idPartida; ?>)"><img src="<?= IMAGENES_DIR ?>add.png" width="23px" height="23px" border="0" /></a>
</td></tr></table>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="10%" align="center">N</td>
	  		<td width="35%" align="center">Nombre</td>
			<td width="10%" align="center">UM</td>
			<td width="10%" align="center">Rendimiento</td>
			<td width="10%" align="center">Cantidad</td>
			<td width="10%" align="center">$ Valor</td>
			<td width="15%" align="center">$ Total</td>
			<td width="5%" align="center"></td>
	</tr>
<?     
     $par ="even"; 
	 $i=0;   
     foreach($results AS $result)
     {	 
	 $cantidadRecur=$result['presupuestorecursos_partidacantidad'] * $result['presupuestorecursos_rendimiento'];
	 $valorFin=($result['presupuestorecursos_partidacantidad'] * $result['presupuestorecursos_rendimiento']) * $result['recurso_precio']; 
	 $valorUnitario = $result['presupuestorecursos_rendimiento'] * $result['recurso_precio'];

?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['partida_codigo']; ?></td>
	   <td align="left"><?=$result['cargos_nombre']; ?></td>
	   <td align="center">DIA</td>
	   <td align="center"><input type="text" id="factorRecurso<?=$i; ?>" value="<?=$result['presupuestorecursos_rendimiento']; ?>" size="6" onblur="cambiarFactorPresupuesto2(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,<?=$valor; ?>)"/></td>
	   <td align="center"><?= $cantidadRecur; ?></td>
	   <td align="center"><input type="text" id="precio<?=$i; ?>" value="<?= redondearNumero($result['recurso_precio']); ?>" size="6" onblur="cambiarValorPresupuesto2(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,<?=$valor; ?>)" /> </td>
	   <td align="left" title="Precio Unitario $ <?= formatoNumero(redondearNumero($valorUnitario)); ?>"><input type="hidden" id="totalPrecio<?=$i; ?>" value="<?= $valorFin; ?>"  />$ <?= formatoNumero($valorFin); ?></td>
	   <td align="center"><a href="javascript:borrarManoObraPresu(<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>)"><img src="<?=IMAGENES_DIR; ?>remove.png" width="23px" height="23px" border="0" /></a></td>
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
<? include_once('paginacionTablaAjaxManoObraPresu.php'); ?>
</fieldset>
<?
}
}
?>
