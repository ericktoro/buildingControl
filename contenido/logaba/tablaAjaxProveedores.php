<?PHP

include("../../lib/config.php");
//$base8->debug=true;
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
	 
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];


	 $sql="SELECT proveedor_nombre, proveedor_rut, rubro.rubro_nombre FROM proveedor LEFT JOIN rubro ON proveedor.rubro_codigo = rubro.rubro_codigo";
	 if($var2temp != ""){ $sql.=" WHERE CONCAT(proveedor_nombre, proveedor_rut) LIKE '%$var2temp%'"; }
	 $resultas= $base9->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base9->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");



?>	

           <table width="100%"><tr><td align="left">
             <form id="form5" action="?go=operacionProveedor" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
		 
         <center><table class="table table-bordered table-striped">
               <tr heigh="20">
				  <th width="40%" style="text-align: center">Nombre</th>
                  <th width="15%" style="text-align: center">Rut</th>
				  <th width="25%" style="text-align: center">Rubro</th>
				  <th width="15%"></th>
               </tr>
<?  
foreach($results AS $result)
{
?>
               <tr height="20">
                   <td style="text-align: left"><?=$result['proveedor_nombre']?></td>
                   <td style="text-align: left"><?=$result['proveedor_rut']?></td>
				   <td style="text-align: left"><?=$result['rubro_nombre']?></td>
				   
				   <td style="text-align: center">
                   <form id="form3" action="?go=operacionProveedor" method=post >
	   
            	   <button class="btn btn-primary" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="<?=$result['proveedor_rut']?>">
			   
         		  </form>
            	   </td>
				   
				   </tr>
<?				   
}

?>

                <tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr>
				</table>	
                <? include_once('paginacionTablaAjaxProveedores.php'); ?>
<?

}
?>