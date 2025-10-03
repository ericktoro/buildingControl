<?
//$base4->debug=true;

if (isset($_GET['idPresupuesto'])) { $idPresupuesto = $_GET['idPresupuesto']; }
else { $idPresupuesto = $_POST['idPresupuesto']; }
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
     $sql = "SELECT * FROM capitulo WHERE capitulo_activo = 'A' AND capitulo_tipo = 'P'" ;
	 $sql.= " AND capitulo_nombre LIKE '$var2'";
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
     }

$contenido='
             <br>
			<table >
    			<tr>
	    			<td align="center">
		 			<form id="form2" ACTION="?go=ingresarCapituloPresu" METHOD=POST >
			 		Buscar:
			 		<input type="text" class="cajas_form" name="var2temp" size="10">
			 		<button class="btn btn-primary" type="submit"><i class="icon-search icon-white"></i> Buscar</button>
					<input type="hidden" value="'.$idPresupuesto.'" name="idPresupuesto">
         			</form>
        			</td>
				</tr>	
			</table>
			<table class="table table-bordered table-striped" >
              
			   <tr>
					<th width="15%" style="text-align: center">N</th>
					<th width="80%" style="text-align: center">Nombre</th>
					<th width="5%"></th>
			   </tr>
			   
               <tbody>';
	 $x=1;      
	 if ($var2 != "") {
     foreach($results AS $result)
     {	 
$contenido.='<tr >
       				<td >'.$result['capitulo_codigo'].'</td> 
	   				<td >'.$result['capitulo_nombre'].'</td>
					<td align="center"><button class="btn btn-primary" type="button" onclick="ingresarCapituloPresu('.$result['capitulo_codigo'].','.$idPresupuesto.')"><i class="icon-plus icon-white"></i></button></td>
   			 </tr>';
///////////////////////////////////////////////////////////guardarPresupuestoRecurso
     $x=$x+1;
	 }
	 }
$contenido .='</tbody>';
$contenido .='<tr><td colspan="3" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
			';

?>
