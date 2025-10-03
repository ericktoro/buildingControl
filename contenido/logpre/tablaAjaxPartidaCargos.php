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
     $sql = "SELECT cg.cargos_codigo, cg.cargos_nombre FROM ".$prefijo."remuneracion.cargos AS cg WHERE EXISTS (SELECT p.cargo_codigo FROM LOGPRE.partidarecurso AS p WHERE cg.cargos_codigo = p.cargo_codigo AND p.partida_codigo = '$idPartida' AND p.recurso_codigo = 0) " ;
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

//se empieza a armar la tabla:

?>
<fieldset>
<legend>Cargos Asignados</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="10%" align="center">N�</td>
	  		<td width="55%" align="center">Nombre</td>
			<td width="20%" align="center">U.M</td>
			<td width="10%" align="center">Rendimiento</td>
			<td width="5%" align="center"></td>
	</tr>
<?   
     $a=1;  
     $par ="even";    
     foreach($results AS $result)
     {	 
	 $sql ="SELECT partidarecurso_rendimiento FROM partidarecurso WHERE partida_codigo = '$idPartida' AND cargo_codigo = ".$result['cargos_codigo'];
	 $rendimiento=$base4->GetOne($sql);
?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['cargos_codigo']; ?></td>
	   <td align="left"><?=$result['cargos_nombre']; ?></td>
	   <td align="center">DIA</td>
	   <td align="center"><input type="text" class="cajas_form" value="<?= $rendimiento; ?>" name="rendimiento<?= $a; ?>" size="5" onChange="enviarRendimiento2(<?= $result['cargos_codigo'] ?>,<?= $idPartida ?>,this.value);"></td>
	   <td align="center"><a href="javascript:borrarRecursoCargo(<?= $result['cargos_codigo']; ?>,<?= $idPartida; ?>)"><img src="<?= IMAGENES_DIR ?>up.png" width="23px" height="23px" border="0" /></a> </td>
   </tr>
<?
     $i++;
	 //cambio de colores de las filas
	 if ($color == $color1) $color = $color2; 
     else $color = $color1;  
     }
?>
</table>	
<? include_once('paginacionTablaAjaxPartidaCargos.php'); ?>
</fieldset>
<?
}
?>
