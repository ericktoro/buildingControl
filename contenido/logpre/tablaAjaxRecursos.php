<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
 
	  if (isset($_REQUEST['parametro']))
     {
          $parametro = $_REQUEST['parametro'];
		  
		if (isset($_REQUEST['consulta']))
     	{
        	  $consulta = $_REQUEST['consulta'];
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
		 if ($consulta == 0){
		 //QUERY LISTADO DATOS EN LA TABLA
		 $sql = "SELECT r.*, u.umedida_corto FROM ".$prefijo."LOGABA.recurso AS r JOIN ".$prefijo."LOGABA.recursoumedida AS rec ON r.recurso_id = rec.recurso_id JOIN ".$prefijo."LOGABA.umedida AS u ON rec.umedida_id = u.umedida_id WHERE NOT EXISTS (SELECT p.recurso_codigo FROM ".$prefijo."LOGPRE.partidarecurso AS p WHERE r.recurso_id = p.recurso_codigo AND p.partida_codigo = '$idPartida' AND p.recurso_codigo <> 0) AND rec.recursoumedida_tipo = 'p' " ;
		 $sql.= " AND r.recurso_nombre LIKE '%$parametro%'";
		 $resultas= $base4->Execute($sql);
		 $cuenta_registros=$resultas->RecordCount();
		 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
		 }
		 if ($consulta == 1){
		 //QUERY LISTADO DATOS EN LA TABLA
		 $sql = "SELECT cg.cargos_codigo, cg.cargos_nombre FROM remuneracion.cargos AS cg WHERE NOT EXISTS (SELECT p.cargo_codigo FROM ".$prefijo."LOGPRE.partidarecurso AS p WHERE cg.cargos_codigo = p.cargo_codigo AND p.partida_codigo = '$idPartida' AND p.recurso_codigo = 0)" ;
		 $sql.= " AND cg.cargos_nombre LIKE '%$parametro%'";
		 $sql.= " ORDER BY cg.cargos_nombre";
		 $resultas= $base4->Execute($sql);
		 $cuenta_registros=$resultas->RecordCount();
		 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
		 }
     }
//se empieza a armar la tabla:
    if ($consulta == 0 || $consulta == "undefined"){ $value=0; }
	if ($consulta == 1){ $value=1; $checked="checked=checked"; }
?>
<fieldset>
<legend>Recursos Disponibles</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	    <td align="center">
		 Buscar :
		 <input type="text" class="cajas_form" name="var2temp"  size="15" onChange="enviarBusqueda(<?= $idPartida; ?>,this.value);">
         <label><input type="checkbox" name="filtro" id="filtro" value="checkbox" <?= $checked; ?> onClick="cambiarFiltro();" />Mano de Obra</label> 
		 <input type="hidden" name="filtro2" id="filtro2" value="<?= $value; ?>" size="1" />
		</td>
	</tr>	
</table>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	  		<td width="10%" align="center">N </td>
	  		<td width="75%" align="center">Nombre</td>
			<td width="10%" align="center">U.M</td>
			<td width="5%" align="center"></td>
	</tr>
<?     
     $par ="even";    
     foreach($results AS $result)
	 if ($consulta == 0){
     {	 
?>
    <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['recurso_id']; ?></td>
	   <td align="left"><?=$result['recurso_nombre']; ?></td>
	   <td align="center"><?=$result['umedida_corto']; ?></td>
	   <td align="center"><a href="javascript:agregarRecursoPartida(<?= $result['recurso_id']; ?>,<?= $idPartida; ?>,<?= $consulta; ?>)"><img src="<?= IMAGENES_DIR ?>down.png" width="23px" height="23px" border="0" /></a> </td>
   </tr>
<? 
   //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     }
	 }
	 
	 $par ="even";    
     foreach($results AS $result)
	 if ($consulta == 1){
     {	 
?>
    <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['cargos_codigo']; ?></td>
	   <td align="left"><?=$result['cargos_nombre']; ?></td>
	   <td align="center">DIA</td>
	   <td align="center"><a href="javascript:agregarRecursoPartida(<?= $result['cargos_codigo']; ?>,<?= $idPartida; ?>,<?= $consulta; ?>)"><img src="<?= IMAGENES_DIR ?>down.png" width="23px" height="23px" border="0" /></a> </td>
   </tr>
<? 
   //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     }
	 }
?>
</table>
<? include_once('paginacionTablaAjaxRecursos.php'); ?>
</fieldset>
<?
}
?>
