<?
//$base4->debug=true;

if (isset($_GET['idPresupuesto'])) { $idPresupuesto = $_GET['idPresupuesto']; }
else { $idPresupuesto = $_POST['idPresupuesto']; }
if (isset($_GET['idPartida'])) { $idPartida = $_GET['idPartida']; }
else { $idPartida = $_POST['idPartida']; }
if (isset($_GET['idCapitulo'])) { $idCapitulo = $_GET['idCapitulo']; }
else { $idCapitulo = $_POST['idCapitulo']; }
if (isset($_GET['var2temp'])) { $var2temp = $_GET['var2temp']; }
else { $var2temp = $_POST['var2temp']; }
if($var2){
$var2temp = "$var2";
}
if($var2temp){
$var2 = "%$var2temp%";
}
    if ($var2 != "") {
	 //QUERY LISTADO DATOS EN LA TABLA
     $sql = "SELECT c.cargos_nombre, c.cargos_codigo FROM ".$prefijo."remuneracion.cargos AS c WHERE NOT EXISTS (SELECT prs.cargo_id FROM ".$prefijo."LOGPRE.presupuestorecursos AS prs WHERE c.cargos_codigo = prs.cargo_id AND prs.presupuesto_id = '$idPresupuesto' AND prs.partida_codigo = '$idPartida' AND prs.capitulo_codigo = '$idCapitulo') " ;
	 $sql.= " AND c.cargos_nombre LIKE '$var2'";
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
     }

$contenido='<fieldset>
			<legend>Mano de Obra Disponibles  sss</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    			<tr bgcolor="#C1DAD7" height="25">
	    			<td align="center">
		 			<form id="form2" ACTION="?go=ingresaManoObraPresu" METHOD=POST >
			 		Buscar Por:
			 		<input type="text" class="cajas_form" name="var2temp" size="10">
			 		<input type="submit" class="boton" value="Buscar" name="viewnotes">
					<input type="hidden" value="'.$idPresupuesto.'" name="idPresupuesto">
					<input type="hidden" value="'.$idCapitulo.'" name="idCapitulo">
					<input type="hidden" value="'.$idPartida.'" name="idPartida">
         			</form>
        			</td>
				</tr>	
			</table>
			<table width="100%" id="theTable" cellpadding="0" cellspacing="0" class="sortable-onload-3-reverse rowstyle-alt colstyle-alt no-arrow paginate-6 max-pages-5" >
               <thead>
			   <tr>
					<th class="sortable-text" width="15%">N</th>
					<th class="sortable-text" width="40%">Nombre</th>
					<th class="sortable-text" width="15%">U.M</th>
					<th width="25%" align="center">Rendim.</th>
					<th width="5%"></th>
			   </tr>
			   </thead>
               <tbody>';
	 $x=1;     
	 if ($var2 != "") { 
     foreach($results as $result)
     {	 
$contenido.='<tr class="alt" height="25">
       				<td class="sized1">'.$result['cargos_codigo'].'</td> 
	   				<td class="sized1">'.$result['cargos_nombre'].'</td>
	   				<td class="sized1">DIA</td>
					<td align="center"><input type="text" id="cantidadRendimiento'.$x.'" size="4" /></td>
	   				<td align="center"><a href="javascript:ingresarManoObraPresu('.$result['cargos_codigo'].','.$x.','.$idCapitulo.','.$idPresupuesto.','.$idPartida.')"><img src="'.IMAGENES_DIR.'add.png" width="23px" height="23px" border="0" /></a> </td>
   			 </tr>';
///////////////////////////////////////////////////////////ingresarRecursoPresu
     $x=$x+1;
	 }
	 }
$contenido .='</tbody>';
$contenido .='<tr><td colspan="4" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
			 </fieldset>';

?>
