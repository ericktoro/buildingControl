<?PHP
//$base4->debug= true;

$sql="SELECT * FROM presupuestobase ";
$resultado= $base4->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base4->GetArray($sql);		 
		 
$contenido.='<table width="97%"><tr><td align="left" width="95%">
             <form id="form5" action="?go=operacionPresupuesto" method="post" >
             <input type="submit" name="nuevo" value="Nuevo" class="boton">
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td>
			 <td align="right" width="5%"><a href="javascript:ventana(2);" >
			       <img src="'.IMAGENES_DIR.'documents.png" border="0" width="30" height="30"/></a>
			   </td>
			 </tr></table>
			 ';		
			 			 
$contenido.='<center><table width="97%" id="theTable" cellpadding="0" cellspacing="0" class="sortable-onload-3-reverse rowstyle-alt colstyle-alt paginate-10 max-pages-7" >
               <thead>
               <tr>
				  <th class="sortable-text" width="20%">Codigo</th>
                  <th class="sortable-text" width="45%">Nombre</th>
				  <th class="sortable-text" width="20%">Estado</th>
				  <th width="5%"></th>
				  <th width="5%"></th>
				  <th width="5%"></th>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
if ($result['presupuestobase_activo'] == "A") { $estado="Activo"; }
else { $estado="Inactivo"; }
$contenido.=' <tr class="alt" height="25">
                   <td class="sized1">'.$result['presupuestobase_id'].' </td>
                   <td class="sized1">'.$result['presupuestobase_nombre'] .' </td>
				   <td class="sized1">'.$estado.' </td>
				   <td class="sized1"><input type="button" name="ver" value="Ver" class="boton" onClick="ventana(2,'.$result['presupuestobase_id'].');"></td>
				   <form id="form3" action="?go=operacionPresupuestoEdit" method=post >
				   <td class="sized1">
				   <input type="submit" name="modificar" value="Modificar" class="boton">
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['presupuestobase_id'].'">
				   </td>
				   </form>
				   <form id="form4" action="?go=operacionPresupuestoElim" method=post >
                   <td class="sized1">
			   	   <input type="submit" name="eliminar" value="Eliminar" class="boton">
				   <input type="hidden" name="opcion" value="eliminar">
                   <input type="hidden" name="id_get" value="'.$result['presupuestobase_id'].'">
				   </td> 
				   </form>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="7" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	

?>