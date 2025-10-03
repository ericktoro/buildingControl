<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
     }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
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
     $sql="SELECT DISTINCT(pr.capitulo_codigo), c.capitulo_nombre, pr.partida_codigo FROM presupuestorecursos AS pr JOIN capitulo AS c ON pr.capitulo_codigo = c.capitulo_codigo WHERE pr.presupuesto_id = '$idPresupuesto'";
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

//se empieza a armar la tabla:

?>
<fieldset>
<legend>Capitulos</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="10%" align="center">Nº</td>
	  		<td width="70%" align="center">Nombre</td>
			<td width="20%" align="center">$</td>
	</tr>
<?     
     $par ="even";    
     foreach($results AS $result)
     {	 
	 $sql = "SELECT * FROM presupuestorecursos WHERE presupuesto_id = '$idPresupuesto' AND capitulo_codigo = '".$result['capitulo_codigo']."' AND cargo_id = 0";
	 $resultado= $base4->Execute($sql);	
	 $cuenta_registros=$resultado->RecordCount();
	 $resultados=$base4->GetArray($sql);	
	    if($cuenta_registros > 0){ 
		    $sumaCantdadRecur=0;
			foreach($resultados AS $resulta)
			{
			$cantidadRecur = $resulta['recurso_precio'] * $resulta['presupuestorecursos_recursocantidad'];
			$sumaCantdadRecur = $sumaCantdadRecur + $cantidadRecur; 
			}
			$cantidadFinal=$cantidadFinal + $sumaCantdadRecur;
		}
		else { $sumaCantdadRecur = 0; }
		
	/////////////////////////////////////////////////////MANO DE OBRA	
	$sql = "SELECT * FROM presupuestorecursos WHERE presupuesto_id = '$idPresupuesto' AND capitulo_codigo = '".$result['capitulo_codigo']."' AND recurso_id = 0";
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
		
		
		$pag="";
?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['capitulo_codigo']; ?></td>
	   <td align="left"><a href="#" onClick="refrescarTablaPartidasPresuMod(<?=$result['capitulo_codigo']; ?>,'<?=$pag; ?>','<?=$opcion; ?>'); refrescarTablaRecursosPresuMod(); refrescarTablaManoObraPresuMod()"><?=$result['capitulo_nombre']; ?></a></td>
	   <td align="left">$ <?=formatoNumero($finals); ?></td>
   </tr>
<?
	$finales = $finales + $finals;
    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     }
?>
  <tr height="25">
  	   <td align="center" colspan="2"></td>
	   <td align="left">$ <?= formatoNumero($finales); ?></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxCapitulosMod.php'); ?>
</fieldset>
<?
}
?>
