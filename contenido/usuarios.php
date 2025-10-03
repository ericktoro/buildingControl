<?php
//$base->debug= true;

$sql="SELECT usuario.*, perfil.perfil_nombre FROM usuario, perfil WHERE usuario.perfil_codigo = perfil.perfil_codigo AND usuario.usuario_codigo <> 'admin' ";
$resultado= $base->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base->GetArray($sql);
			 
$contenido.='<table width="97%"><tr><td align="left">
             <form id="form5" action="?go=operacionUsuario" method="post" >
             <input type="submit" name="nuevo" value="Nuevo" class="boton">
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
			 ';			 
			 
$contenido.='<table width="97%" id="theTable" cellpadding="0" cellspacing="0" class="sortable-onload-3-reverse no-arrow rowstyle-alt colstyle-alt paginate-10 max-pages-7" >
               <thead>
               <tr>
				  <th class="sortable-text" width="25%" >Nombres</th>
                  <th class="sortable-text" width="30%">E-Mail</th>
				  <th class="sortable-text" width="15%">Usuario</th>
				  <th class="sortable-text" width="15%">Nivel</th>
				  <th width="5%"></th>
				  <th width="5%"></th>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
$contenido.=' <tr class="alt" height="25">
                   <td class="sized1">'.$result['usuario_nombre'].' </td>
                   <td class="sized1">'.$result['usuario_email'] .' </td>
				   <td class="sized1">'.$result['usuario_codigo'].' </td>
				   <td class="sized1">'.$result['perfil_nombre'].' </td>
				   <form id="form3" action="?go=operacionUsuario" method=post >
				   <td class="sized1">
				   <input type="submit" name="modificar" value="Modificar" class="boton">
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['usuario_codigo'].'">
				   </td>
				   </form>
				   <form id="form4" action="?go=operacionUsuario" method=post >
                   <td class="sized1">
			   	   <input type="submit" name="eliminar" value="Eliminar" class="boton">
				   <input type="hidden" name="opcion" value="eliminar">
                   <input type="hidden" name="id_get" value="'.$result['usuario_codigo'].'">
				   </td> 
				   </form>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="7" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	

?>