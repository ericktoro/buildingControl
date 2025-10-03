<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
     }
	  if (isset($_REQUEST['parametro']))
     {
          $parametro = $_REQUEST['parametro'];
		  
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
     $sql = "SELECT p.*, u.umedida_corto FROM ".$prefijo."LOGPRE.partida AS p JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM ".$prefijo."LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql.= " AND p.partida_nombre LIKE '%$parametro%'";
	 //$results= $base4->GetArray($sql);
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
     }
//se empieza a armar la tabla:

?>
<fieldset>
<legend>Partidas Disponibles</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="#C1DAD7" height="25">
	    <td align="center">
		 Buscar :
		 <input type="text" class="cajas_form" name="var2temp"  size="15" onChange="enviarBusquedaPartida(<?= $idPresupuesto; ?>,this.value);">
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
     {	 
?>
  <tr height="25" style="background-color:<?= $color; ?>" onMouseOver="this.style.backgroundColor='<?= $color3; ?>'" onMouseOut="this.style.backgroundColor='<?= $color; ?>'">
       <td align="center"><?=$result['partida_codigo']; ?></td>
	   <td align="left"><?=$result['partida_nombre']; ?></td>
	   <td align="center"><?=$result['umedida_corto']; ?></td>
	   <td align="center"><a href="javascript:agregarPartidaPresupuesto(<?= $result['partida_codigo']; ?>,<?= $idPresupuesto; ?>)"><img src="<?= IMAGENES_DIR ?>down.png" width="23px" height="23px" border="0" /></a> </td>
   </tr>
<?
    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
     }
?>
</table>	
<? include_once('paginacionTablaAjaxPartidas.php'); ?>
</fieldset>
<?
}
?>
