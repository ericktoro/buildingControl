<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['busqueda']))
     {
          $busqueda = $_REQUEST['busqueda'];
     }
     $idProyecto=$_COOKIE['Obra'];
     
     //paginar
	 	$TAMANO_PAGINA = 20;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
     
	 $sql="SELECT *, date_format(arriendo_fdesde,'%d-%m-%Y') AS arriendo_fdesde
	 	   , date_format(arriendo_fhasta,'%d-%m-%Y') AS arriendo_fhasta
	 	   , arriendoperiodo.arriendoperiodo_nombre
			FROM arriendo  
			INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id) 
			WHERE arriendo_nombre LIKE '%$busqueda%' AND proyecto_id = '$idProyecto' 
			AND arriendo_estado = 1  
			ORDER BY arriendo_nombre";
	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

?>
<fieldset> 
<legend>Detalle Ingresado</legend>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
<tr><td align="right"><a href="javascript:ventana(48)"><img src="<?= IMAGENES_DIR ?>add.png" width="23px" height="23px" border="0" /></a>
	</td>
</tr>
</table>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="<?=$color1;?>" height="25">
	  		<th width="10%" align="center">Codigo</th>
	  		<th width="25%" align="center">Arriendo</th>
			<th width="10%" align="center">O.C.</th>
			<th width="15%" align="center">Detalle O.C</th>
			<th width="10%" align="center">Valor Dia</th>
			<th width="15%" align="center">Fecha Desde/Hasta</th>
			<th width="10%" align="center">Periodo</th>
			<th width="5%" align="center"></th>
			<th width="5%" align="center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
     
?>
    <tr height="25">
		   <td class="total" align="center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendo_id']; ?></td>
		   <td class="total" align="left" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendo_nombre']; ?> </td>
		   <td class="total" align="center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['ordencompra_id']; ?> </td>
		   <td class="total" align="center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['detalleordencompra_id']; ?></td>
		   <td class="total" align="right" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=formatoNumero($result['arriendo_valordia']); ?></td>
		   <td class="total" align="center" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendo_fdesde']; ?> / <?=$result['arriendo_fhasta']; ?></td>
		   <td class="total" align="left" OnClick="refrescarTablaCargarArriendo(<?=$result['arriendo_id']; ?>)"><?=$result['arriendoperiodo_nombre']; ?></td>
		   <td class="total" align="center"><a href="javascript:eliminarArriendo(<?= $result['arriendo_id']; ?>,<?= $pagina; ?>)"><img src="<?= IMAGENES_DIR ?>delete.png" width="23px" height="23px" border="0" /></a> </td> 	  
    </tr>
<?	
    //cambio de colores de las filas
	//if ($color == $color1) $color = $color2; 
    //else $color = $color1;  
     }
	
?>
</table>	
<? include_once('paginacionTablaAjaxArriendos.php'); ?>
</fieldset>

<?
}
?>
