<?
//$base4->debug=true;

if (isset($_GET['idPresupuesto'])) { $idPresupuesto = $_GET['idPresupuesto']; }
else { $idPresupuesto = $_POST['idPresupuesto']; }
if (isset($_GET['idCapitulo'])) { $idCapitulo = $_GET['idCapitulo']; }
else { $idCapitulo = $_POST['idCapitulo']; }
if (isset($_GET['proyecto_codigo'])) { $proyecto_codigo = $_GET['proyecto_codigo']; }
else { $proyecto_codigo = $_POST['proyecto_codigo']; }
if (isset($_GET['nivel'])) { $nivel = $_GET['nivel']; }
else { $nivel = $_POST['nivel']; }

    if ($proyecto_codigo != "") {
	 //QUERY LISTADO DATOS EN LA TABLA
	  if($nivel==0){
	     $sql = "SELECT p.*, u.umedida_corto, prs.presupuesto_version, pr.presupuestopartida_id AS rec 
	     		 FROM ".$prefijo."LOGPRE.partida AS p 
	     		 JOIN ".$prefijo."LOGPRE.presupuestopartida AS pr ON p.partida_codigo = pr.partida_id
	     		 JOIN ".$prefijo."LOGPRE.presupuesto AS prs ON pr.presupuesto_id = prs.presupuesto_id
	     		 JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id ";
		 $sql.= "WHERE prs.proyecto_codigo = '$proyecto_codigo'";
		 //print $sql;
	  }
	  if($nivel==1){
	  	$sql = "SELECT p.*, u.umedida_corto, prs.presupuesto_version, pr.presupuestorecursos_id AS rec
	     		FROM ".$prefijo."LOGPRE.partida AS p 
	     		JOIN ".$prefijo."LOGPRE.presupuestorecursos AS pr ON p.partida_codigo = pr.recurso_id 
	     		JOIN ".$prefijo."LOGPRE.presupuesto AS prs ON pr.presupuesto_id = prs.presupuesto_id
	     		JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id ";
		 $sql.= "WHERE prs.proyecto_codigo = '$proyecto_codigo'";
	  }
      if($nivel==2){
	  	$sql = "SELECT p.*, u.umedida_corto, prs.presupuesto_version, pr.presupuestorecursos_id2 AS rec
	     		FROM ".$prefijo."LOGPRE.partida AS p 
	     		JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS pr ON p.partida_codigo = pr.recurso_id 
	     		JOIN ".$prefijo."LOGPRE.presupuesto AS prs ON pr.presupuesto_id = prs.presupuesto_id
	     		JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id ";
		 $sql.= "WHERE prs.proyecto_codigo = '$proyecto_codigo'";
	  }
	 
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
     }
     
     $sql = "SELECT proyecto_nombre, proyecto_codigo FROM proyecto ORDER BY proyecto_nombre";
	 $menu_proyectos = $base6->Execute($sql);
	 
	 $menuNivel='<select name="nivel">
	 				<option value="0"></option>
	 			 	<option value="1">Nivel 1</option>
	 			 	<option value="2">Nivel 2</option>
	 			 </select>';

$contenido='
			<table >
    			<tr>
	    			<td style="text-align: center">
		 			<form id="form2" ACTION="?go=ingresarPartidaPresuExis" METHOD=POST >
			 		Proyecto:
			 		'.$menu_proyectos->GetMenu('proyecto_codigo',$nombreProyecto,false,'','','').'
			 		Nivel: '.$menuNivel.'
			 		<button class="btn btn-primary" type="submit"><i class="icon-search icon-white"></i> Buscar</button>
					<input type="hidden" value="'.$idPresupuesto.'" name="idPresupuesto">
					<input type="hidden" value="'.$idCapitulo.'" name="idCapitulo">
         			</form>
        			</td>
				</tr>	
			</table>
			<table class="table table-bordered table-striped" >
               
			   <tr>
					<th style="text-align: center" width="40%">Nombre</th>
					<th style="text-align: center" width="15%">V</th>
					<th style="text-align: center" width="15%">U.M</th>
					<th width="20%" align="center">Cantidad</th>
					<th width="5%"></th>
			   </tr>
			   
               <tbody>';
	 $x=1;      
	 if ($proyecto_codigo != "") {
     foreach($results AS $result)
     {	 
$contenido.='<tr > 
	   				<td style="text-align: left">'.$result['partida_nombre'].'</td>
	   				<td style="text-align: center">'.$result['presupuesto_version'].'</td>
	   				<td style="text-align: center">'.$result['umedida_corto'].'</td>
					<td style="text-align: center"><input type="text" class="input-mini" id="cantidadPartidad'.$x.'" size="4" /></td>
	   				<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ingresarPartidaPresuExis('.$result['partida_codigo'].','.$x.','.$idCapitulo.','.$idPresupuesto.','.$result['rec'].', '.$nivel.')"><i class="icon-plus icon-white"></i></button></td>
   			 </tr>';
///////////////////////////////////////////////////////////guardarPresupuestoRecurso
     $x=$x+1;
	 }
	 }
$contenido .='</tbody>';
$contenido .='<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
			 ';

?>
