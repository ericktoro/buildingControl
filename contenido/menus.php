<?PHP
//$base->debug= true;

$sql="SELECT * FROM menu1 ";
$resultado= $base2->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base2->GetArray($sql);


//$script_body='onload="cargarIndicadores()"';
	 	 
$contenido.='<div class="hero-unit">
             <p>Mantenedor de Menus</p>
             <table ><tr><td align="left">
             <form id="form5" action="?go=operacionMenus" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
			 ';		
			 			 
$contenido.='<center><table class="table table-bordered table-striped">
               <thead>
               <tr>
                  <th width="50%" style="text-align: center">Descripcion</th>
				  <th width="20%" style="text-align: center" >Sub Menus</th>
				  <th width="15%"></th>
				  <th width="15%"></th>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
$sql="SELECT COUNT(menu1_codigo) AS suma FROM menu2 WHERE menu1_codigo = ".$result['menu1_codigo'];
$suma=$base2->GetOne($sql);
$contenido.=' <tr class="alt" height="25">
                   <td >'.$result['menu1_descripcion'] .' </td>
				   <td >'.$suma.' </td>
				   <form id="form3" action="?go=operacionMenus" method=post >
				   <td style="text-align: center">
				   <button class="btn btn-primary" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['menu1_codigo'].'">
				   </td>
				   </form>
				   <form id="form4" action="?go=operacionMenus" method=post >
                   <td style="text-align: center">
			   	   <button class="btn btn-primary" type="submit"><i class="icon-minus icon-white"></i> Eliminar</button>
				   <input type="hidden" name="opcion" value="eliminar">
                   <input type="hidden" name="id_get" value="'.$result['menu1_codigo'].'">
				   </td> 
				   </form>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
              </div>';	

?>