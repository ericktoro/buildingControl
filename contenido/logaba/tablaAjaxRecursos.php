<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];
	 }	  
 
	  if (isset($_REQUEST['parametro']))
     {
          $parametro = $_REQUEST['parametro'];  
		  
				  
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
     $sql = "SELECT recurso.*, umedida.umedida_corto FROM recurso JOIN recursoumedida ON recurso.recurso_id = recursoumedida.recurso_id JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recurso.recurso_id = recurso.recurso_idpadre " ;
	 $sql.= " AND recurso_nombre LIKE '%$parametro%'";
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 
     }
//se empieza a armar la tabla:

?>
<fieldset>
<legend>Recursos Disponibles</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="<?=$color1;?>" height="25">
	    <td align="center">
		 Buscar :
		 <input type="text" class="cajas_form" name="var2temp"  size="15" onChange="enviarBusquedaRecurso(this.value,<?= $idRecurso; ?>);">
        </td>
	</tr>	
</table>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="<?=$color1;?>" height="25">
	  		<td width="10%" align="center">N</td>
	  		<td width="75%" align="center">Nombre</td>
			<td width="10%" align="center">U.M</td>
			<td width="5%" align="center"></td>
	</tr>
<?     
     $par ="even";    
     foreach($results AS $result)
     {	 
?>
    <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['recurso_id']; ?></td>
	   <td align="left"><?=$result['recurso_nombre']; ?></td>
	   <td align="center"><?=$result['umedida_corto']; ?></td>
	   <td align="center"><a href="javascript:agregarRecursoReferido(<?= $result['recurso_id']; ?>,<?= $idRecurso; ?>)"><img src="<?= IMAGENES_DIR ?>down.png" width="23px" height="23px" border="0" /></a> </td>
   </tr>
<? 
   //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     }
?>
</table>
<? include_once('paginacionTablaAjaxRecursos.php'); ?>
</fieldset>
<?
}
?>
