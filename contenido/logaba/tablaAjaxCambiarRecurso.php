<?php
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
		if(isset($_REQUEST['buscar'])) 
		{
			 $buscar = $_REQUEST['buscar'];
		}
	    if(isset($_REQUEST['detalle_solicitud_id']))
		{
			$detalle_solicitud_id = $_GET['detalle_solicitud_id'];
		}
		if(isset($_REQUEST['idProceso']))
		{
			$idProceso = $_REQUEST['idProceso'];
		}
		
	    $TAMANO_PAGINA = 10;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  

		$sql="
		SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto 
		FROM ".$prefijo."logistica.recurso AS r 
		JOIN ".$prefijo."logistica.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
		JOIN ".$prefijo."logistica.umedida AS u ON rm.umedida_id = u.umedida_id";
		
		if($buscar  != "")
		{
			$sql.="  WHERE r.recurso_nombre LIKE '%$buscar%'";
		}
		
		$sql.="  ORDER BY recurso_nombre asc";
		
		$resultado= $base4->Execute($sql);
		$cuenta_registros=$resultado->RecordCount();
		$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		$results = $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
		


?>
<table align="center">
<tr>
        <th width="20%" align="center">
        	N
        </th>
        <th width="70%" align="left">
           Nombre
        </th>
        <th width="10%" align="left">
        	U.M. 
        </th>
         <th width="10%" align="right">
        	 
        </th>
</tr>
<?
foreach($results as $fila)
{
	?>	
        <tr>
            <td align="center">
                <?=$fila['recurso_id']?>
            </td>
            <td align="left">
              <?=$fila['recurso_nombre']?>
            </td>
            <td align="left">
                <?=$fila['umedida_corto']?>
            </td>
            <td align="right">
            	<a href="#" onClick="cambiarRecursoProcesoCompra(<?=$detalle_solicitud_id?>, <?=$fila['recurso_id']?>,<?=$idProceso?>)"><img src="<?=IMAGENES_DIR?>redo.png" width="23px" height="23px" border="0" /></a>
            </td>
        </tr>
    <?
}
?>
<tr>
	<td colspan="4" align="center">Registros Encontrados : <?=$cuenta_registros?></td>
</tr>
</table>
<?
 include_once('paginacionTablaAjaxCambiarRecurso.php');
}
?>