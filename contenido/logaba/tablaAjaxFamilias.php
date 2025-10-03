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
	 
	 $fechaActual=date('Y-m-d');
	 
	    $TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
	 
	 
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	
	 
	$sql="SELECT familia.*, clase.clase_nombre FROM familia JOIN clase ON familia.clase_id = clase.clase_id ORDER BY familia_nombre";
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 
	 
	 ?>
	 <table><tr><td align="left">
             <form id="form5" action="?go=operacionFamilia" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
			 
	 <table class="table table-bordered table-striped">
               <tr>
				  <th width="15%" style="text-align: center">Codigo</th>
                  <th width="30%" style="text-align: center">Nombre</th>
				  <th width="20%" style="text-align: center">Nombre Corto</th>
				  <th width="20%" style="text-align: center">Clase</th>
				  <th width="15%" ></th>

               </tr>
	<?
	foreach($results AS $result)
	{
	?>
			   <tr height="20" >
					   <td style="text-align: center"><?=$result['familia_id']?> </td>
					   <td style="text-align: left"><?=$result['familia_nombre']?> </td>
					   <td style="text-align: left"><?=$result['familia_corto']?> </td>
					   <td style="text-align: left"><?=$result['clase_nombre']?></td>	 
			   
					   <td align="center">
					   <form id="form3" action="?go=operacionFamilia" method=post >
					   <button class="btn btn-primary" name="modificar" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
					   <input type="hidden" name="opcion" value="modificar">
					   <input type="hidden" name="id_get" value="<?=$result['familia_id']?>">
					   </form>
					   </td>

				</tr>
	<?
	}
	?>
	
		        <tr><td colspan="5" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr></table>
	 
	 
	 <?php  include_once('paginacionTablaAjaxFamilias.php'); ?> 

	 
	 
	<? 
	 
	
	 }
	 
?>	 
