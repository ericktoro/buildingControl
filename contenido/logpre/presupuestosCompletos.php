<?PHP
//$base4->debug= true;

$sql="SELECT p.*, pr.proyecto_nombre FROM ".$prefijo."LOGPRE.presupuesto AS p JOIN ".$prefijo."GESPRO.proyecto AS pr ON p.proyecto_codigo = pr.proyecto_codigo  ";
$resultado= $base4->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base4->GetArray($sql);
	 	 
$contenido.='<div class="hero-unit">
             <p>Mantenedor de Presupuestos</p>
             <table><tr><td align="left" width="95%">
             <form id="form5" action="?go=operacionPresupuestoCompletoNew" method="post" >
             <button class="btn btn-primary" type="submit"><i class="icon-plus icon-white"></i> Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td>
			 </tr></table>
			 ';		
			 			 
$contenido.='<center><table class="table table-bordered table-striped" >
               <thead>
               <tr>
				  <th width="5%" style="text-align: center">Codigo</th>
				  <th width="20%" style="text-align: center">Nombre</th>
				  <th width="15%" style="text-align: center">Obra</th>
                  <th width="10%" style="text-align: center">Version</th>
				  <th width="20%" style="text-align: center">Fecha</th>
				  <!--<th width="5%"></th> -->
				  <th width="15%" style="text-align: center"></th>
				  <th width="15%" style="text-align: center"></th>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
if ($result['presupuestobase_activo'] == "A") { $estado="Activo"; }
else { $estado="Inactivo"; }
$contenido.=' <tr>
                   <td >'.$result['presupuesto_id'].' </td>
                   <td >'.$result['presupuesto_nombre'] .' </td>
                   <td >'.$result['proyecto_nombre'] .' </td>
                   <td >'.$result['presupuesto_version'] .' </td>
				   <td >'.$result['presupuesto_fecha'] .' </td>
				   <!--<td class="sized1"><input type="button" name="ver" value="Ver" class="boton" onClick="ventana(2,'.$result['presupuesto_id'].');"></td> -->
				   <td ><button class="btn btn-primary" type="button" onClick="ventana(12,'.$result['presupuesto_id'].');"><i class="icon-edit icon-white"></i> Mantencion</button></td>
				   <form id="form3" action="?go=operacionPresupuestoCompletoEdit" method=post >
				   <td >
				   <button class="btn btn-primary" type="submit"><i class="icon-edit icon-white"></i> Modificar</button>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['presupuesto_id'].'">
				   </td>
				   </form>
				  
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="7" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
              </div>';	

?>