<?PHP
//$base->debug= true;

$sql="SELECT menu2.*, menu1.menu1_descripcion FROM menu2 JOIN menu1 ON menu2.menu1_codigo = menu1.menu1_codigo ";
$resultado= $base2->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base2->GetArray($sql);

$contenido.='<div class="hero-unit">
             <p>Mantenedor de Sub Menus</p>
             <table ><tr><td align="left">
             <form id="form5" action="?go=operacionSubMenus" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
			 ';		
			 			 
$contenido.='<center><table class="table table-bordered table-striped" >
               <thead>
               <tr>
                  <th style="text-align: center" width="50%">Descripcion</th>
				  <th style="text-align: center" width="20%">Menu</th>
				  <th width="15%"></th>
				  <th width="15%"></th>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
$contenido.=' <tr >
                   <td >'.$result['menu2_descripcion'] .' </td>
				   <td >'.$result['menu1_descripcion'] .' </td>
				   <form id="form3" action="?go=operacionSubMenus" method=post >
				   <td style="text-align: center">
				   <button class="btn btn-primary" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['menu2_codigo'].'">
				   </td>
				   </form>
				   <form id="form4" action="?go=operacionSubMenus" method=post >
                   <td style="text-align: center">
			   	   <button class="btn btn-primary" type="submit"><i class="icon-minus icon-white"></i> Eliminar</button>
				   <input type="hidden" name="opcion" value="eliminar">
                   <input type="hidden" name="id_get" value="'.$result['menu2_codigo'].'">
				   </td> 
				   </form>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	

?>