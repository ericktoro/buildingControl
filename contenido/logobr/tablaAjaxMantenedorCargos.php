<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
	 $var2temp=$_REQUEST['var2temp'];
     
     //paginar
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
     
	 $sql=" SELECT 
			  cargos.cargos_sueldobase,
			  cargos.cargos_nombre,
			  cargos.cargos_codigo
			FROM
			  cargos
			WHERE
			  cargos.cargos_nombre LIKE '%$var2temp%'
			ORDER BY
			  cargos.cargos_nombre";

	 $resultado= $base3->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base3->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

?>

<p>Detalle</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr>
			<td width="100%" align="right"><a href="contenido/logobr/exportaciones/excelMantenedorCargos.php"><img src="imagenes/xls.png" width="50px" height="50px" border="0" /></a></td>
	</tr>
	 <tr>
			<td width="100%" align="left"><button class="btn btn-primary" type="button" onclick="mantenerCargo(0,<?= $pagina; ?>,0)"><i class="icon-plus icon-white"></i></button></td>
	</tr>
</table>
<table class="table table-bordered table-striped">
	<tr>
	  		<th width="5%"  style="text-align: center">Codigo</th>
	  		<th width="10%" style="text-align: center">Cargo</th>
			<th width="10%" style="text-align: center">Sueldo Base</th>
			<th width="7%"  style="text-align: center">Editar</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
?>
  <tr >
       <td style="text-align: center"><?=$result['cargos_codigo']; ?></td>
	   <td style="text-align: left"><?=$result['cargos_nombre']; ?> </td>
	   <td style="text-align: right"><?=formatoNumero($result['cargos_sueldobase'],0); ?></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="mantenerCargo(<?= $result['cargos_codigo']; ?>,<?= $pagina; ?>,1)"><i class="icon-edit icon-white"></i></button></td>
   </tr>
<?	
     }
	
?>
<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaAjaxMantenedorCargos.php'); ?>


<?
}
?>
