<?
//$base4->debug=true;

if (isset($_GET['idPresupuesto'])) { $idPresupuesto = $_GET['idPresupuesto']; }
else { $idPresupuesto = $_POST['idPresupuesto']; }
if (isset($_GET['proyecto_codigo'])) { $proyecto_codigo = $_GET['proyecto_codigo']; }
else { $proyecto_codigo = $_POST['proyecto_codigo']; }

    if ($proyecto_codigo != "") {
	 //QUERY LISTADO DATOS EN LA TABLA
     $sql = "SELECT c.*, p.presupuestocapitulo_id, pr.presupuesto_version FROM capitulo AS c 
     JOIN presupuestocapitulo AS p ON c.capitulo_codigo = p.capitulo_id 
     JOIN presupuesto AS pr ON pr.presupuesto_id = p.presupuesto_id 
     WHERE c.capitulo_activo = 'A' AND c.capitulo_tipo = 'P'" ;
	 $sql.= " AND pr.proyecto_codigo = '$proyecto_codigo'";
	 //print $sql;
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
     }
     
		$sql = "SELECT proyecto_nombre, proyecto_codigo FROM proyecto ORDER BY proyecto_nombre";
		$menu_proyectos = $base6->Execute($sql);
	
$contenido='
			<table class="table table-bordered table-striped">
    			<tr height="25">
	    			<td style="text-align: center">
		 			<form id="form2" ACTION="?go=ingresarCapituloPresuExis" METHOD=POST >
			 		Proyecto:
			 		'.$menu_proyectos->GetMenu('proyecto_codigo',$nombreProyecto,false,'','','').'
			 		<button class="btn btn-primary" type="submit"><i class="icon-search icon-white"></i> Buscar</button>
					<input type="hidden" value="'.$idPresupuesto.'" name="idPresupuesto">
         			</form>
        			</td>
				</tr>	
			</table>
			<table class="table table-bordered table-striped" >
               <thead>
			   <tr>
					<th style="text-align: center" width="15%">N</th>
					<th style="text-align: center" width="20%">Version</th>
					<th style="text-align: center" width="60%">Nombre</th>
					<th style="text-align: center" width="5%"></th>
			   </tr>
			   </thead>
               <tbody>';
	 $x=1;      
	 if ($proyecto_codigo != "") {
     foreach($results AS $result)
     {	 
$contenido.='<tr>
       				<td style="text-align: center">'.$result['capitulo_codigo'].'</td>
       				<td style="text-align: center">'.$result['presupuesto_version'].'</td> 
	   				<td style="text-align: center">'.$result['capitulo_nombre'].'</td>
					<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ingresarCapituloPresuExis('.$result['capitulo_codigo'].','.$idPresupuesto.','.$result['presupuestocapitulo_id'].')"><i class="icon-plus icon-white"></i></button></td>
   			 </tr>';
///////////////////////////////////////////////////////////guardarPresupuestoRecurso
     $x=$x+1;
	 }
	 }
$contenido .='</tbody>';
$contenido .='<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
			 ';

?>
