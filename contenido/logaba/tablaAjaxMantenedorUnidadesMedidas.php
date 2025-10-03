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
		
		
		$sql="SELECT * FROM umedida ";
		$resultado= $base2->Execute($sql);	
		$cuenta_registros=$resultado->RecordCount();
		$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
		$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
?>

	 	 
             <table width="100%"><tr><td align="left">
				 <form id="form5" action="?go=operacionUnidadMedida" method="post" >
				  <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
				 <input type="hidden" name="opcion" value="nuevo">
				 </form>
			 </td></tr></table>		
			 			 
             <center>
               <table class="table table-bordered table-striped">
               <tr height="20">
				  <th style="text-align: center" width="20%">Codigo</th>
                  <th style="text-align: center" width="40%">Nombre</th>
				  <th style="text-align: center" width="20%">Nombre Corto</th>
				  <th style="text-align: center" width="15%"></th>

               </tr>
<?   
foreach($results AS $result)
{
?>
               <tr height="20">
                   <td style="text-align: center"><?=$result['umedida_id']?> </td>
                   <td style="text-align: left"><?=$result['umedida_nombre']?> </td>
				   <td style="text-align: left"><?=$result['umedida_corto']?> </td>	
				   <td style="text-align: center">			   
				   <form id="form3" action="?go=operacionUnidadMedida" method=post >				   
				   <button class="btn btn-primary" name="modificar" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="<?=$result['umedida_id']?>">
				   </form>	
				   </td>				   	   	   
				  
				</tr>
<?
}
?>

              <tr><td colspan="4" style="text-align: center">Numero de registros encontrados: <?= $cuenta_registros ?></td></tr>
			</table>	
			
			  <? include_once('paginacionTablaAjaxMantenedorUnidadesMedidas.php'); ?>
<?

}
?>


