<?PHP
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 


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
		

		$sql="SELECT * FROM capitulo ORDER BY capitulo_nombre";
		$resultado= $base4->Execute($sql);	
		$cuenta_registros=$resultado->RecordCount();
		$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		$results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
?>

	       <table ><tr><td align="left">
             <form id="form5" action="?go=operacionCapitulo" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
				
			 			 
             <table class="table table-bordered table-striped">
               <tr >
				  <th width="10%" style="text-align: center">Codigo</th>
                  <th width="55%" style="text-align: center">Nombre</th>
				  <th width="20%" style="text-align: center">Estado</th>
				  <th width="15%"></th>
               </tr>

<?
foreach($results AS $result)
{
if ($result['capitulo_activo'] == "A") { $estado="Activo"; }
else { $estado="Inactivo"; }
?>

				<tr>
                   <td align="center"><?=$result['capitulo_codigo']?></td>
                   <td align="left"><?=$result['capitulo_nombre']?> </td>
				   <td align="left"><?=$estado?></td>				   
				   
				   <td style="text-align: center">
				   <form id="form3" action="?go=operacionCapitulo" method="post" >
				   <button class="btn btn-primary" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="<?=$result['capitulo_codigo']?>">				   
				   </form>
				   	</td>		   
				   </tr>
<?
}
?>

               <tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr>
			 </table>	
			 
			 <? include_once('paginacionTablaAjaxMantenedorCapitulos.php'); ?>
<?
}
?>