<?php 
//$base4->debug=true;

$personal_nif = $_GET['personal_nif'];
$pagina = $_GET['pagina'];
$fecha = $_GET['fecha'];
$idManoObra = $_GET['idManoObra'];
$idProyecto = $_COOKIE['Obra'];
$turno = $_GET['turno'];
$obra = $_GET['obra'];

if($idManoObra > 0){
	$sql="SELECT `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id,
	  	  `".$prefijo."LOGPRE`.`partida`.partida_codigo,
	  	  `".$prefijo."LOGPRE`.`partida`.partida_nombre
		  FROM
	  	  `manoobra`
	  	  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`manoobra`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
	  	   INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		  WHERE `manoobra`.manoobra_id = $idManoObra";
	$results=$base8->GetRow($sql);
}
//print $sql;
//print $personal_nif.',\''.$fecha.'\','.$idProyecto.','.$idManoObra.','.$turno;

$ascc="#";

$contenido='<form name=radios> 
		    <fieldset>
		    <legend>Datos</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">

    		  <tr height="25">
	  		     <th width="100%" align="center" colspan="3">Turno</th>
	  		  </tr>
			  <tr>
			  	 <td align="center" colspan="3" valign="top"><input type="text" id="idPartidas" size="5" onBlur="traerPartidaPresup(this.value,'.$idProyecto.')" value="'.$results['partida_codigo'].'"> <input type="hidden" id="idPartida" size="5" value="'.$results['presupuestopartida_id'].'"><input type="text" id="partida" onkeypress="autocompletar(6,this.value)" onkeyup="autocompletar(6,this.value)" onclick="autocompletar(6,this.value)"  size="30" value="'.$results['partida_nombre'].'"/><p id="response2"></p></td>
			  </tr>			  
			  <tr height="25">
				<td width="100%" align="center" colspan="3"><input type="button" id="generar" class="boton" value="Aceptar" onclick="operacionManoObra('.$pagina.','.$personal_nif.',\''.$fecha.'\','.$obra.','.$idManoObra.','.$turno.')"/></td>
			</tr>
			</table>
			</fieldset>
			</form>';


?>