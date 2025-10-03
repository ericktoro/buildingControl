<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 

     if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
	 
	 	//paginar
	 	$TAMANO_PAGINA = 8;	 
		$pagina = $_REQUEST['pagina'];
		if (!$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	   
		
	 //QUERY LISTADO DATOS EN LA TABLA
     $sql = "SELECT r.*, u.umedida_corto FROM ".$prefijo."LOGABA.recurso AS r JOIN ".$prefijo."LOGABA.recursoumedida AS rec ON r.recurso_id = rec.recurso_id JOIN ".$prefijo."LOGABA.umedida AS u ON rec.umedida_id = u.umedida_id WHERE EXISTS (SELECT p.recurso_codigo FROM LOGPRE.partidarecurso AS p WHERE r.recurso_id = p.recurso_codigo AND p.partida_codigo = '$idPartida') AND rec.recursoumedida_tipo = 'p' " ;
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

//se empieza a armar la tabla:

?>
<fieldset>
<legend>Recursos Asignados</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="10%" align="center">N </td>
	  		<td width="55%" align="center">Nombre</td>
			<td width="10%" align="center">U.M</td>
			<td width="10%" align="center">Rendim.</td>
			<td width="10%" align="center">Perdida</td>
			<td width="5%" align="center"></td>
	</tr>
<?   
     $a=1;  
     $par ="even";    
     foreach($results AS $result)
     {	 
	 $sql ="SELECT partidarecurso_rendimiento, partidarecurso_rendimiento_perdida FROM partidarecurso WHERE partida_codigo = '$idPartida' AND recurso_codigo = ".$result['recurso_id'];
	 $rendimiento=$base4->GetRow($sql);
?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['recurso_id']; ?></td>
	   <td align="left"><?=$result['recurso_nombre']; ?></td>
	   <td align="center"><?=$result['umedida_corto']; ?></td>
	   <td align="center"><input type="text" class="cajas_form" value="<?= $rendimiento[0]; ?>" name="rendimiento<?= $a; ?>" size="5" onChange="enviarRendimiento(<?= $result['recurso_id'] ?>,<?= $idPartida ?>,this.value);"></td>
	  
	   <td align="center"><input type="text" class="cajas_form" value="<?= $rendimiento[1]; ?>" name="rendimientoPerd<?= $a; ?>" size="5" onChange="enviarRendimientoPerd(<?= $result['recurso_id'] ?>,<?= $idPartida ?>,this.value);"></td>
	   
	   <td align="center"><a href="javascript:borrarRecursoPartida(<?= $result['recurso_id']; ?>,<?= $idPartida; ?>)"><img src="<?= IMAGENES_DIR ?>up.png" width="23px" height="23px" border="0" /></a> </td>
   </tr>
<?
     $i++;
	 //cambio de colores de las filas
	 if ($color == $color1) $color = $color2; 
     else $color = $color1;  
     }
?>
</table>	
<? include_once('paginacionTablaAjaxPartidaRecursos.php'); ?>
</fieldset>
<?
}
?>
