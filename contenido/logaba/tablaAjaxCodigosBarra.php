<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['var2temp']))
     {
          $var2temp = $_REQUEST['var2temp'];
	 }	  
 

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


	$sql="SELECT DISTINCT(recurso.recurso_id),recurso.recurso_nombre, familia.familia_nombre, umedida.umedida_corto, recurso.recurso_codigobarra  FROM recurso JOIN familia ON recurso.familia_id = familia.familia_id JOIN recursoumedida ON recurso.recurso_id = recursoumedida.recurso_id JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recursoumedida.recursoumedida_tipo = 'P'";
	if($var2temp != ""){ $sql.=" AND recurso.recurso_nombre LIKE '%$var2temp%' "; } 
	$sql.=" ORDER BY recurso.recurso_nombre";	
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	
	// print $sql;

//se empieza a armar la tabla:

?>


<table class="table table-bordered table-striped">
     <tr height="20">
	  		<th width="10%" style="text-align: center">Codigo</th>
	  		<th width="30%" style="text-align: center">Nombre</th>
			<th width="30%" style="text-align: center">Familia</th>
			<th width="10%" style="text-align: center">UM</th>
			<th width="15%" style="text-align: center"></th>
			<th width="5%" style="text-align: center"></th>
	</tr>
<?     
   
     foreach($results AS $result)
     {	 
?>
    <tr height="20">
       <td style="text-align: center"><?=$result['recurso_id']; ?></td>
	   <td style="text-align: left"><?=$result['recurso_nombre']; ?></td>
	   <td style="text-align: left"><?=$result['familia_nombre']; ?></td>
	   <td style="text-align: center"><?=$result['umedida_corto']; ?> - <?=$result['recurso_codigobarra']?></td>
       <td style="text-align: center">	   
	   <img src="http://barcode.tec-it.com/barcode.ashx?code=Code128&modulewidth=fit&data=<?=$result['recurso_codigobarra']?>&dpi=96&imagetype=jpg&rotation=0&color=&bgcolor=&fontcolor=&quiet=0&qunit=mm&download=true" alt="Generador de código de barra"/>
	   </td> 
       <td style="text-align: center"><a href="contenido/logaba/exportaciones/xlsListadoCodigoBarra.php?"><img src="<?= IMAGENES_DIR ?>xls.png" width="25px" height="25px" border="0" /></a></td>
   </tr>
<? 

     }

?>
<tr height="25">
       <td style="text-align: center" colspan="5">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>
<? include_once('paginacionTablaAjaxMantenedorRecursos.php'); ?>

<?
}
?>
