<?
//$base4->debug=true;

if (isset($_GET['idPresupuesto'])) { $idPresupuesto = $_GET['idPresupuesto']; }
else { $idPresupuesto = $_POST['idPresupuesto']; }
if (isset($_GET['idCapitulo'])) { $idCapitulo = $_GET['idCapitulo']; }
else { $idCapitulo = $_POST['idCapitulo']; }
if (isset($_GET['var2temp'])) { $idCapitulo = $_GET['var2temp']; }
else { $var2temp = $_POST['var2temp']; }
if($var2){
$var2temp = "$var2";
}
if($var2temp){
$var2 = "%$var2temp%";
}
    if ($var2 != "") {
	 //QUERY LISTADO DATOS EN LA TABLA
     $sql = "SELECT p.*, u.umedida_corto FROM 
     		 ".$prefijo."LOGPRE.partida AS p 
     		 JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  
     		 " ;
	 $sql.= " WHERE p.partida_nombre LIKE '$var2'";
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
     }

$contenido='
			<table >
    			<tr>
	    			<td style="text-align: center">
		 			<form id="form2" ACTION="?go=ingresarPartidaPresu" METHOD=POST >
			 		Buscar Por:
			 		<input type="text" class="cajas_form" name="var2temp" size="10">
			 		<button class="btn btn-primary" type="submit"><i class="icon-search icon-white"></i> Buscar</button>
					<input type="hidden" value="'.$idPresupuesto.'" name="idPresupuesto">
					<input type="hidden" value="'.$idCapitulo.'" name="idCapitulo">
         			</form>
        			</td>
				</tr>	
			</table>
			<table class="table table-bordered table-striped" >
               
			   <tr>
					<th style="text-align: center" width="15%">N</th>
					<th style="text-align: center" width="40%">Nombre</th>
					<th style="text-align: center" width="15%">U.M</th>
					<th style="text-align: center" width="25%">Cantidad</th>
					<th width="5%"></th>
			   </tr>
			   
               <tbody>';
	 $x=1;      
	 if ($var2 != "") {
     foreach($results AS $result)
     {
$contenido.='<tr>
       				<td style="text-align: center">'.$result['partida_codigo'].'</td> 
	   				<td style="text-align: left">'.$result['partida_nombre'].'</td>
	   				<td style="text-align: center">'.$result['umedida_corto'].'</td>
					<td style="text-align: center"><input type="text" class="input-mini" id="cantidadPartidad'.$x.'" size="4" /></td>
	   				<td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ingresarPartidaPresu('.$result['partida_codigo'].','.$x.','.$idCapitulo.','.$idPresupuesto.')"><i class="icon-plus icon-white"></i></button></td>
   			 </tr>';
///////////////////////////////////////////////////////////guardarPresupuestoRecurso
     $x=$x+1;
	 }
	 }
$contenido .='</tbody>';
$contenido .='<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
			  <td></td>
			  </fieldset>';

?>
