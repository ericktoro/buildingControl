<?php
//$base4->debug=true;
if (isset($_GET['raiz'])) { $raiz = $_GET['raiz']; }
else { $raiz = $_POST['raiz']; }
if (isset($_GET['idPartida'])) { $idPartida = $_GET['idPartida']; }
else { $idPartida = $_POST['idPartida']; }
if (isset($_GET['var2temp'])) { $var2temp = $_GET['var2temp']; }
else { $var2temp = $_POST['var2temp']; }
if($var2){
$var2temp = "$var2";
}
if($var2temp){
$var2 = "%$var2temp%";
}

	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$idProyecto=$_COOKIE['Obra'];
	
    if ($var2 != "") {
    	
     if($tipoRecurso == 0){
     $sql = "SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto 
     FROM ".$prefijo."LOGABA.recurso AS r 
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
     JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
     WHERE NOT EXISTS (SELECT prs.recursoreferido_id FROM ".$prefijo."LOGOBR.detallesolicitudmaterialtemp AS prs 
     WHERE r.recurso_id = prs.recursoreferido_id AND prs.usuario_id = '$nombreUsuario' AND obra_id = '$idProyecto') 
     AND rm.recursoumedida_tipo = 'P'" ;
	 $sql.= " AND r.recurso_nombre LIKE '$var2'";
     }

	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $results= $base4->GetArray($sql);
	 }
     

$contenido='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    			<tr height="25">
	    			<td align="center">
		 			<form id="form2" action="?go=ingresarMaterialSolicNuevo" method=post>
			 		Buscar Por:<input type="text" class="input-small" name="var2temp" size="10">
			 		<button class="btn btn-primary" name="viewnotes" type="submit"><i class="icon-search icon-white"></i> Buscar</button>
					<input type="hidden" value="'.$raiz.'" name="raiz">
					<input type="hidden" value="'.$idPartida.'" name="idPartida">
         			</form>
        			</td>
				</tr>	
			</table>
			<table class="table table-bordered table-striped" >
			   	<tr>
					<th style="text-align: center" width="15%">N</th>
					<th style="text-align: center" width="30%">Nombre</th>
					<th style="text-align: center" width="15%">U.M</th>
					<th style="text-align: center">Cantid.</th>
					<th style="text-align: center" width="15%"></th>
			   	</tr>
               	<tbody>';
	 $x=1;     
	 if ($var2 != "") {  
     foreach($results AS $result)
     {	 

	$contenido.='<tr height="25">
	       				<td style="text-align: center">'.$result['recurso_id'].'</td> 
		   				<td style="text-align: left">'.$result['recurso_nombre'].'</td>
		   				<td style="text-align: center">'.$result['umedida_corto'].'</td>
						<td style="text-align: center"><input type="text" class="input-mini" id="cantidadRendimiento'.$x.'" size="4" /></td>
		   				<td align="center"><button class="btn btn-primary" type="button" onclick="enviarSolicitudRecurso('.$result['recurso_id'].','.$x.','.$raiz.',\''.$nombreUsuario.'\','.$idProyecto.','.$idPartida.')"><i class="icon-plus icon-white"></i></button> </td>
	   			 </tr>';

///////////////////////////////////////////////////////////ingresarPartidaPresu
     $x=$x+1;
	 }
	 }
$fecha = date("Y-m-d");
$contenido .='	</tbody>';
$contenido .='
				<tr>
					<td colspan="5" style="text-align: center">Numero de registros encontrados:  '. $cuenta_registros . '</td>
				</tr>
				<tr>
					<td colspan="5" style="text-align: center">Observación: <textarea id="observacionRecurso"></textarea>
					<input type="hidden" value="'.$fecha.'" id="fecha"></input></td>
				</tr>
			</table>
			 ';

?>
