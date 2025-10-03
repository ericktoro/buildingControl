<?
//$base4->debug=true;

if (isset($_GET['idPresupuesto'])) { $idPresupuesto = $_GET['idPresupuesto']; }
else { $idPresupuesto = $_POST['idPresupuesto']; }
if (isset($_GET['idPartida'])) { $idPartida = $_GET['idPartida']; }
else { $idPartida = $_POST['idPartida']; }
if (isset($_GET['idCapitulo'])) { $idCapitulo = $_GET['idCapitulo']; }
else { $idCapitulo = $_POST['idCapitulo']; }
if (isset($_GET['tipoRecurso'])) { $tipoRecurso = $_GET['tipoRecurso']; }
else { $tipoRecurso = $_POST['tipoRecurso']; }
if (isset($_GET['idRecursoPadreUnica'])) { $idRecursoPadreUnica = $_GET['idRecursoPadreUnica']; }
else { $idRecursoPadreUnica = $_POST['idRecursoPadreUnica']; }
if (isset($_GET['raiz'])) { $raiz = $_GET['raiz']; }
else { $raiz = $_POST['raiz']; }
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
	 /*
     $sql = "SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto FROM ".$prefijo."LOGABA.recurso AS r JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id WHERE r.recurso_id != '$idRecurso'";
	 $sql.= " AND r.recurso_nombre LIKE '$var2'";
	*/
    if($tipoRecurso == 0){
	 //QUERY LISTADO DATOS EN LA TABLA
	 /*
     $sql = "SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto 
     FROM ".$prefijo."LOGABA.recurso AS r 
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
     JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
     WHERE NOT EXISTS (SELECT prs.recurso_id FROM ".$prefijo."LOGPRE.presupuestorecursos AS prs 
     WHERE r.recurso_id = prs.recurso_id AND prs.presupuesto_id = '$idPresupuesto' 
     AND prs.partida_codigo = '$idPartida' AND prs.capitulo_codigo = '$idCapitulo') " ;
	 $sql.= " AND (r.recurso_nombre LIKE '$var2' OR r.recurso_id LIKE '$var2') ";
	 */
	 $sql = "SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto 
     FROM ".$prefijo."LOGABA.recurso AS r 
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
     JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
     WHERE  (r.recurso_nombre LIKE '$var2' OR r.recurso_id LIKE '$var2')";
     }
     if($tipoRecurso == 1){
	 $sql = "SELECT c.cargos_nombre, c.cargos_codigo FROM ".$prefijo."remuneracion.cargos AS c WHERE NOT EXISTS (SELECT prs.cargo_id FROM ".$prefijo."LOGPRE.presupuestorecursos AS prs WHERE c.cargos_codigo = prs.cargo_id AND prs.presupuesto_id = '$idPresupuesto' AND prs.partida_codigo = '$idPartida' AND prs.capitulo_codigo = '$idCapitulo') " ;
	 $sql.= " AND c.cargos_nombre LIKE '$var2'";
	 }
     if($tipoRecurso == 2){
	 $sql="SELECT p.partida_nombre, p.partida_codigo, u.umedida_corto 
	 FROM ".$prefijo."LOGPRE.partida AS p JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
	 WHERE p.partida_nombre LIKE '$var2' ORDER BY p.partida_nombre";	 
     }
	 	
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
     }
     
$menuSeleccion='<select name="tipoRecurso" class="input-small">
					<option value=0>Insumo</option>
					<option value=1>M.Obra</option>
					<option value=2>Partida</option>
				</select>';     

$contenido='
			<table >
    			<tr>
	    			<td align="center">
		 			<form id="form2" ACTION="?go=ingresaRecursosSubPresu" METHOD=POST >
			 		Buscar Por:<input type="text" class="input-mini" name="var2temp" size="10">
			 				   '.$menuSeleccion.'
			 		<button class="btn btn-primary" type="submit"><i class="icon-search icon-white"></i> Buscar</button>
					<input type="hidden" value="'.$idPresupuesto.'" name="idPresupuesto">
					<input type="hidden" value="'.$idCapitulo.'" name="idCapitulo">
					<input type="hidden" value="'.$idPartida.'" name="idPartida">
					<input type="hidden" value="'.$idRecurso.'" name="idRecurso">
					<input type="hidden" value="'.$idRecursoPadreUnica.'" name="idRecursoPadreUnica">
					<input type="hidden" value="'.$raiz.'" name="raiz">
         			</form>
        			</td>
				</tr>	
			</table>
			<table class="table table-bordered table-striped">
               
			   <tr>
					<th style="text-align: center" width="15%">N</th>
					<th style="text-align: center" width="40%">Nombre</th>
					<th style="text-align: center" width="15%">U.M</th>
					<th style="text-align: center" width="25%">Rendim.</th>
					<th width="5%"></th>
			   </tr>
			   
               <tbody>';
	 $x=1;     
	 if ($var2 != "") { 
     foreach($results AS $result)
     {	 
      if($tipoRecurso == 0){
$contenido.='<tr>
       				<td style="text-align: center">'.$result['recurso_id'].'</td> 
	   				<td style="text-align: left">'.$result['recurso_nombre'].'</td>
	   				<td style="text-align: center">'.$result['umedida_corto'].'</td>
					<td style="text-align: center"><input type="text" class="input-mini" id="cantidadRendimiento'.$x.'" size="4" /></td>
	   				<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ingresarRecursoSubPresu('.$result['recurso_id'].','.$x.','.$idCapitulo.','.$idPresupuesto.','.$idPartida.','.$idRecursoPadreUnica.','.$raiz.',1)"><i class="icon-plus icon-white"></i></button></td>
   			 </tr>';
      }
      if($tipoRecurso == 1){
$contenido.='<tr>
       				<td style="text-align: center">'.$result['cargos_codigo'].'</td> 
	   				<td style="text-align: left">'.$result['cargos_nombre'].'</td>
	   				<td style="text-align: center">DIA</td>
					<td style="text-align: center"><input type="text" class="input-mini" id="cantidadRendimiento'.$x.'" size="4" /></td>
	   				<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ingresarManoObraSubPresu('.$result['cargos_codigo'].','.$x.','.$idCapitulo.','.$idPresupuesto.','.$idPartida.','.$idRecursoPadreUnica.','.$raiz.')"><i class="icon-plus icon-white"></i></button></td>
   			 </tr>';     	     	
      }
     if($tipoRecurso == 2){
$contenido.='<tr>
       				<td style="text-align: center">'.$result['partida_codigo'].'</td> 
	   				<td style="text-align: center">'.$result['partida_nombre'].'</td>
	   				<td style="text-align: center">'.$result['umedida_corto'].'</td>
					<td style="text-align: center"><input type="text" class="input-mini" id="cantidadRendimiento'.$x.'" size="4" /></td>
	   				<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ingresarRecursoSubPresu('.$result['partida_codigo'].','.$x.','.$idCapitulo.','.$idPresupuesto.','.$idPartida.','.$idRecursoPadreUnica.','.$raiz.',2)"><i class="icon-plus icon-white"></i></button></td>
			</tr>';     	
     }
///////////////////////////////////////////////////////////ingresarRecursoPresu 
     $x=$x+1;
	 }
	 }
$contenido .='</tbody>';
$contenido .='<tr><td colspan="5" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
			 ';

?>
