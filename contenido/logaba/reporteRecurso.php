<?PHP
//$base2->debug= true;

$familia_id=$_POST['familia_id'];

if($familia_id == ""){ $familia_id=1; }

$sql="SELECT recurso.*, familia.familia_nombre, umedida.umedida_nombre FROM recurso JOIN familia ON recurso.familia_id = familia.familia_id JOIN recursoumedida ON recurso.recurso_id = recursoumedida.recurso_id JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recursoumedida.recursoumedida_tipo = 'P' ";
if ($familia_id != "") $sql.=" AND familia.familia_id = '$familia_id' ";
$resultado= $base2->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base2->GetArray($sql);		 	
			 
$sql = "SELECT familia_nombre, familia_id FROM familia ORDER BY familia_nombre";
		$menu_familia = $base2->Execute($sql);	
$sql = "SELECT familia_nombre FROM familia WHERE familia_id = '$familia_id'";				 
		$nombreFamilia = $base2->GetOne($sql);	 
$contenido.='<fieldset>
			<legend>Recursos Listado</legend>
			<table width="100%"><tr><td align="center" width="90%">
            <form id="form2" ACTION="?go=reporteRecurso" METHOD=POST >
			 Filtrar :
			 '.$menu_familia->GetMenu('familia_id',$nombreFamilia,true,'','',''.$disabled.'id="familia_id"').'
			 <input type="submit" class="boton" value="Buscar" name="viewnotes">
             </form>
			</td >
			<td align="right" width="10%"><a href="operacionPdf.php?familia_id='.$familia_id.'" >
			       <img src="'.IMAGENES_DIR.'pdf.png" border="0" width="30" height="30"/></a>
			   </td>
			</tr></table>';			 		 
			 			 
$contenido.='<table width="95%" id="theTable[1]" cellpadding="0" cellspacing="0" class="sortable-onload-3-reverse rowstyle-alt colstyle-alt paginate-10 max-pages-7" >
               <thead>
               <tr>
				  <th class="sortable-text" width="10%">Codigo</th>
                  <th class="sortable-text" width="30%">Nombre</th>
				  <th class="sortable-text" width="30%">Familia</th>
				  <th class="sortable-text" width="30%">Unidad Medida</th>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
$contenido.=' <tr class="alt" height="25">
                   <td class="sized1">'.$result['recurso_id'].' </td>
                   <td class="sized1">'.$result['recurso_nombre'] .' </td>
				   <td class="sized1">'.$result['familia_nombre'] .' </td>
				   <td class="sized1">'.$result['umedida_nombre'] .' </td>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="5" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	

$contenido .='</fieldset>';
			  
			  


?>