<?PHP
//$base4->debug= true;

$sql="SELECT p.*, pr.proyecto_nombre FROM ".$prefijo."LOGPRE.presupuesto AS p JOIN ".$prefijo."GESPRO.proyecto AS pr ON p.proyecto_codigo = pr.proyecto_codigo  ";
$resultado= $base4->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base4->GetArray($sql);
	 	 
$contenido.='<table width="97%"><tr><td align="left" width="95%">
             <form id="form5" action="?go=operacionPresupuestoCompletoNew" method="post" >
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
				  <th class="sortable-numeric" width="5%">Codigo</th>
				  <th class="sortable-text" width="25%">Nombre</th>
				  <th class="sortable-text" width="20%">Obra</th>
                  <th class="sortable-text" width="15%">Version</th>
				  <th class="sortable-text" width="20%">Fecha</th>
				  <!--<th width="5%"></th> -->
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
                   <td class="sized1">'.$result['presupuesto_id'].' </td>
                   <td class="sized1">'.$result['presupuesto_nombre'] .' </td>
                   <td class="sized1">'.$result['proyecto_nombre'] .' </td>
                   <td class="sized1">'.$result['presupuesto_version'] .' </td>
				   <td class="sized1">'.$result['presupuesto_fecha'] .' </td>
				   <!--<td class="sized1"><input type="button" name="ver" value="Ver" class="boton" onClick="ventana(2,'.$result['presupuesto_id'].');"></td> -->
				   <td class="sized1"><input type="button" name="mantencion" value="Mantencion" class="boton" onClick="ventana(12,'.$result['presupuesto_id'].');"></td>
				   <form id="form3" action="?go=operacionPresupuestoCompletoEdit" method=post >
				   <td class="sized1">
				   <input type="submit" name="modificar" value="Modificar" class="boton">
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['presupuesto_id'].'">
				   </td>
				   </form>
				   <form id="form4" action="?go=operacionPresupuestoCompletoNew" method=post >
                   <td class="sized1">
			   	   <input type="submit" name="eliminar" value="Eliminar" class="boton">
				   <input type="hidden" name="opcion" value="eliminar">
                   <input type="hidden" name="id_get" value="'.$result['presupuesto_id'].'">
				   </td> 
				   </form>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="7" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	

?>