<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
	 if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];
     }
	 if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
     }
	 if (isset($_REQUEST['raiz']))
     {
          $raiz = $_REQUEST['raiz'];
     }
	 if (isset($_REQUEST['idRecursoUnico']))
     {
          $idRecursoUnico = $_REQUEST['idRecursoUnico'];
     }
	 if ($raiz == 'undefined' || !$raiz) {
		$raiz = 1; }
	    //print $raiz;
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
   	 $sql="SELECT r.recurso_nombre, r.recurso_id, prs.presupuestorecursos_rendimiento, prs.recurso_precio, u.umedida_corto, prs.presupuestorecursos_id, prs.presupuestorecursos_partidacantidad, prs.presupuestorecursos_rendimiento_perdida, prs.presupuestorecursos_id, prs.recurso_idpadre_unico FROM LOGPRE.presupuestorecursos AS prs JOIN LOGABA.recurso AS r ON prs.recurso_id = r.recurso_id JOIN LOGABA.recursoumedida AS rm ON prs.recurso_id = rm.recurso_id JOIN LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id WHERE rm.recursoumedida_tipo = 'P' AND prs.partida_codigo = '$idPartida' AND prs.presupuesto_id = '$idPresupuesto' AND prs.recurso_idpadre = '$idRecurso' AND prs.recurso_idpadre_unico = '$idRecursoUnico'";
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 
	 $sql="SELECT recurso_idpadre, recurso_idpadre_unico FROM presupuestorecursos WHERE partida_codigo = '$idPartida' AND presupuesto_id = '$idPresupuesto' AND recurso_id = '$idRecurso'";
	 $idRecursoPadre=$base4->GetRow($sql);
	 
	 $sql="SELECT recurso_nombre FROM recurso WHERE recurso_id = '$idRecurso'";
	 $nombreRecurso=$base2->GetOne($sql);
//se empieza a armar la tabla:
if ($idRecurso != 'undefined') {
//print $idPartida." ".$idRecurso." ".$raiz." ".$idRecursoPadre[1];
?>
<fieldset>
<legend>Sub Recursos</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
<tr>
<td align="left" width="50%"><a href="javascript:refrescarTablaRecursosSubPresu(<?=$idPartida; ?>,<?=$idRecursoPadre[0]; ?>,<?=$raiz=$raiz-1; ?>,<?=$idRecursoPadre[1]; ?>)"><img src="<?= IMAGENES_DIR ?>up.png" width="23px" height="23px" border="0" /> Recurso: <?= $nombreRecurso; ?></a>
</td>
<td align="right" width="50%">Nivel: <?= $raizz=$raiz+1;?>
</td>
</tr></table>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="5%" align="center">Nº</td>
	  		<td width="25%" align="center">Nombre</td>
			<td width="5%" align="center">UM</td>
			<td width="5%" align="center"></td>
			<td width="10%" align="center">Rendim.</td>
			<td width="10%" align="center">Perdida</td>
			<td width="10%" align="center">Cantidad</td>
			<td width="10%" align="center">$ Valor</td>
			<td width="15%" align="center">$ Total</td>
			<td width="5%" align="center"></td>
	</tr>
<?     
     $i=1;
     $par ="even";  
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	 

	 $cantidadRecurReal=$result['presupuestorecursos_partidacantidad'] * ($result['presupuestorecursos_rendimiento'] + $result['presupuestorecursos_rendimiento_perdida']);
	 $sql = "SELECT COUNT(recurso_id) FROM presupuestorecursos WHERE recurso_idpadre = '".$result['recurso_id']."' AND partida_codigo = '$idPartida' AND presupuesto_id = '$idPresupuesto' AND cargo_id = '0' AND recurso_idpadre_unico = '".$result['presupuestorecursos_id']."'";
	 $cantidadSubRecursos=$base4->GetOne($sql);
	 ////////////////////////////////////LISTADO RECURSOS SIN RAICES
	 if($cantidadSubRecursos == 0) {
	 $valorFinal=0;
	 $valorFin=0;
	 $sumaFinales=0;
	 $valorFinales=0;
	 $valorFinala=0;
	 $sumaFinales=0;
	 $cantidadRecur=$result['presupuestorecursos_partidacantidad'] * ($result['presupuestorecursos_rendimiento'] + $result['presupuestorecursos_rendimiento_perdida']);
	 $valorFinal=($result['presupuestorecursos_partidacantidad'] * ($result['presupuestorecursos_rendimiento'] + $result['presupuestorecursos_rendimiento_perdida'])) * $result['recurso_precio']; 
     $valor=$result['recurso_precio'];
	 }
     /////////////////////////////////////LISTADO RECURSOS CON RAICES

	 if($cantidadSubRecursos > 0) {
	 $Entra=0;
	 $valorFina=0;
	 $valorFinal=0;
	 $valorFin=0;
	 $sumaFinales=0;
	 $valorFinales=0;
	 $valorFinala=0;
	 $sumaFinales=0;
	 $sql="SELECT presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_precio, presupuestorecursos_partidacantidad, recurso_id, presupuestorecursos_id FROM presupuestorecursos WHERE partida_codigo = '$idPartida' AND presupuesto_id = '$idPresupuesto' AND cargo_id = '0' AND recurso_idpadre = '".$result['recurso_id']."' AND recurso_idpadre_unico = '".$result['presupuestorecursos_id']."'";
	 $resultadas= $base4->Execute($sql);
	 $cuenta_registros2=$resultadas->RecordCount();
	 $resultos= $base4->GetArray($sql);
	 foreach($resultos AS $resultz)
     {	 
	 
	 $valorFin= $valorFin + (($resultz['presupuestorecursos_partidacantidad'] * ($resultz['presupuestorecursos_rendimiento'] + $resultz['presupuestorecursos_rendimiento_perdida']) * $resultz['recurso_precio'])); 
	 $valor=$valorFin;	 
	 $valorFinal=$valorFin * $cantidadRecurReal;
	 
	 $sql="SELECT presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_precio, presupuestorecursos_partidacantidad, presupuestorecursos_id, recurso_id FROM presupuestorecursos WHERE partida_codigo = '$idPartida' AND presupuesto_id = '$idPresupuesto' AND cargo_id = '0' AND recurso_idpadre = '".$resultz['recurso_id']."' AND recurso_idpadre_unico = '".$resultz['presupuestorecursos_id']."'";
	 
	 $resultadass= $base4->Execute($sql);
	 $cuenta_registros3=$resultadass->RecordCount();
	 $resultoss= $base4->GetArray($sql);
	 if($cuenta_registros3 > 0) {
	 $Entra=1;
	 foreach($resultoss AS $resultzs)
     {
	 $valorFinales= $valorFina + (($resultzs['presupuestorecursos_partidacantidad'] * ($resultzs['presupuestorecursos_rendimiento'] + $resultzs['presupuestorecursos_rendimiento_perdida'])) * $resultzs['recurso_precio']); 
	 $sumaFinales=$sumaFinales+$valorFinales;		 
	 }	 
	 $sql="SELECT presupuestorecursos_rendimiento, presupuestorecursos_rendimiento_perdida, recurso_precio, presupuestorecursos_partidacantidad, presupuestorecursos_id, recurso_id, presupuestorecursos_recursocantidad FROM presupuestorecursos WHERE partida_codigo = '$idPartida' AND presupuesto_id = '$idPresupuesto' AND cargo_id = '0' AND recurso_idpadre = '".$result['recurso_id']."' AND recurso_idpadre_unico = '".$result['presupuestorecursos_id']."'";
	 $resultus= $base4->GetArray($sql);
	 
	 foreach($resultus AS $resultu)
     {	 
	 $sql="SELECT COUNT(recurso_id) FROM presupuestorecursos WHERE partida_codigo = '$idPartida' AND presupuesto_id = '$idPresupuesto' AND cargo_id = '0' AND recurso_idpadre = '".$resultu['recurso_id']."' AND recurso_idpadre_unico = '".$resultu['presupuestorecursos_id']."'";
	 $cantidad=$base4->GetOne($sql);
	 if($cantidad == 0) {
	 $valorFina= $valorFina + (($resultu['presupuestorecursos_partidacantidad'] * ($resultu['presupuestorecursos_rendimiento'] + $resultu['presupuestorecursos_rendimiento_perdida']) * $resultu['recurso_precio'])); 
	// print "<br>entra1 ".$valorFina." recurso - ".$resultu['recurso_id'] ;
	 }
	 
	 if($cantidad > 0) {
	 //$sumaFinales * 
	 $valorFinala=$sumaFinales * $resultu['presupuestorecursos_recursocantidad'];
	// print "<br>entra2 ".$valorFinala." recurso - ".$resultu['recurso_id']." cant - ".$resultu['presupuestorecursos_recursocantidad'];
	 }
	 }   	 
	 } //FIN if $cuenta_registros3	
	 
	 if($Entra==1){
	 $valor=$valorFina + $valorFinala;
	 $valorFinal=$valor * $cantidadRecurReal; }	 
	 }
	 }
	   
	 
     $sumaFinal=$sumaFinal+$valorFinal;
?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['recurso_id']; ?></td>
	   <td align="left" onclick="refrescarTablaRecursosSubPresu(<?=$idPartida; ?>,<?=$result['recurso_id']; ?>,<?=$raiz=$raiz+2; ?>,<?=$result['presupuestorecursos_id']; ?>)"><?=$result['recurso_nombre']; ?> (<?=$cantidadSubRecursos;?>)</td>
	   <td align="center"><?=$result['umedida_corto']; ?></td>
	   <td align="center"><? if($raiz < 3) { ?><a href="javascript:ventana(8,<?= $idPresupuesto; ?>,<?= $idPartida; ?>,<?=$result['recurso_id']; ?>,<?=$result['presupuestorecursos_id']; ?>,<?= $raiz; ?>)"><img src="<?=IMAGENES_DIR; ?>accept.png" width="23px" height="23px" border="0" /></a><? } ?></td>
	   <td align="center"><input type="text" id="factorRecurso<?=$i; ?>" value="<?=$result['presupuestorecursos_rendimiento']; ?>" size="4" onblur="cambiarFactorPresupuesto3(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,<?=$idRecurso; ?>,<?=$idRecursoUnico; ?>,<?= $raiz=$raiz-1; ?>)"/></td>
	   <td align="center"><input type="text" id="factorRecursoPer<?=$i; ?>" value="<?=$result['presupuestorecursos_rendimiento_perdida']; ?>" size="4" onblur="cambiarFactorPresupuesto3Perd(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,<?=$idRecurso; ?>,<?=$idRecursoUnico; ?>,<?= $raiz; ?>)"/></td>
	   <td align="center"><?= $cantidadRecurReal; ?></td>
	   <td align="center"><input type="text" id="precio<?=$i; ?>" value="<?= formatoNumero(round($valor)); ?>" size="6" onblur="cambiarValorPresupuesto3(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,<?=$idRecurso; ?>,<?=$idRecursoUnico; ?>,<?= $raiz; ?>)" /> </td>
	   <td align="left"><input type="hidden" id="totalPrecio<?=$i; ?>" value="<?= $valorFinal; ?>"  />$ <?= formatoNumero($valorFinal); ?></td>
 	   <td align="center"><a href="javascript:borrarRecursoPresu(<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,<?=$idRecursoUnico; ?>,<?= $raiz; ?>)"><img src="<?=IMAGENES_DIR; ?>remove.png" width="23px" height="23px" border="0" /></a></td>
  </tr>
<?
    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
	
	
	$raiz=$raiz-1;
	 }
	$i=$i+1;
?>
  <tr height="25">
  	   <td align="center" colspan="8"></td>
	   <td align="left">
	   <input type="hidden" id="totalSuma" value="<?= $sumaFinal; ?>" size="8" onkeydown="return false" />$ <?= formatoNumero($sumaFinal); ?></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxRecursosPresu.php'); ?>
</fieldset>
<?
}
}
?>
