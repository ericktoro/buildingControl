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
	 	$TAMANO_PAGINA = 300;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  

    $sql="SELECT * FROM recursoreferido WHERE recursoreferido_id > '10000000' ";
	if($var2temp != ""){ $sql.=" AND CONCAT(recursoreferido_id, recursoreferido_nombre) LIKE '%$var2temp%' "; }
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	
	// print $sql;

//se empieza a armar la tabla:

?>

<table width="97%" border="0" cellpadding="1" cellspacing="1" align="center">
   		 <tr height="20">
			  <th width="15%">Codigo</th>
              <th width="80%">Nombre</th>
			  <th width="5%"></th>
         </tr>
<?     
   
     foreach($results AS $result)
     {	 
?>
     <tr height="20">
                   <td class="total" align="center"><?=$result['recursoreferido_id']?> </td>
                   <td class="total" align="left"><?=$result['recursoreferido_nombre']?> </td>				   
				   <form id="form" action="?go=operacionRecursoReferidoEdit" method=post >	
				   <td class="total">			   
				   <input type="submit" name="modificar" value="Modificar" class="boton">
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="<?=$result['recursoreferido_id']?>">
				   </td>				  
				   </form>			    

	  </tr>
<? 

     }

?>
<tr height="25">
       <td class="total" align="center" colspan="3">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>
<? include_once('paginacionTablaAjaxMantenedorRecursosReferidos.php'); ?>

<?
}
?>
