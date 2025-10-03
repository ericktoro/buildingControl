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


	$sql="SELECT DISTINCT(recurso.recurso_id),recurso.recurso_nombre, familia.familia_nombre, umedida.umedida_corto  FROM recurso JOIN familia ON recurso.familia_id = familia.familia_id JOIN recursoumedida ON recurso.recurso_id = recursoumedida.recurso_id JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recursoumedida.recursoumedida_tipo = 'P'";
	if($var2temp != ""){ $sql.=" AND recurso.recurso_nombre LIKE '%$var2temp%' "; } 
	$sql.=" ORDER BY recurso.recurso_nombre";	
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	
	// print $sql;

//se empieza a armar la tabla:

?>

             <table width="100%"><tr><td align="left">
             <form id="form5" action="?go=operacionRecursoNew" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
			 
             <table width="100%"><tr><td align="right">
                  <a href="contenido/logaba/exportaciones/xlsListadoRecursos.php"><img src="<?= IMAGENES_DIR ?>xls.png" width="50px" height="50px" border="0" /></a>
			 </td></tr></table>

<table class="table table-bordered table-striped">
     <tr height="20">
	  		<th width="10%" style="text-align: center">Codigo</th>
	  		<th width="35%" style="text-align: center">Nombre</th>
			<th width="30%" style="text-align: center">Familia</th>
			<th width="10%" style="text-align: center">UM</th>
			<th width="15%" style="text-align: center"></th>
	</tr>
<?     
   
     foreach($results AS $result)
     {	 
?>
    <tr height="20">
       <td style="text-align: center"><?=$result['recurso_id']; ?></td>
	   <td style="text-align: left"><?=$result['recurso_nombre']; ?></td>
	   <td style="text-align: left"><?=$result['familia_nombre']; ?></td>
	   <td style="text-align: center"><?=$result['umedida_corto']; ?></td>
       <td style="text-align: center">	   
	   <form id="form3" action="?go=operacionRecursoEdit" method=post >		   
		<button class="btn btn-primary" name="modificar" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
		<input type="hidden" name="opcion" value="modificar">
		<input type="hidden" name="id_get" value="<?=$result['recurso_id']?>">	  		
	   </form>	
	   </td> 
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
