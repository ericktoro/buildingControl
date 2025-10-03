<?PHP

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//creacion objeto active record
//$base->debug=true;
$fechaActual=date('Y-m-d');
$idProyecto=$_COOKIE['Obra'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

///////////////////////////////////// Opciones ////////////////////////////////////
	
		
$sql = "SELECT 
		  personal.personal_codigo,
		  personal.personal_rut,
		  personal.personal_dv,
		  personal.personal_nombres,
		  personal.personal_apaterno,
		  personal.personal_amaterno,
		  personal.personal_fnacimiento,
		  personal.personal_direccion,
		  personal.comuna_codigo,
		  personal.nacionalidad_codigo,
		  nacionalidad.nacionalidad_nombre,
		  cargos.cargos_sueldobase
		FROM
		  nacionalidad
		  INNER JOIN personal ON (nacionalidad.nacionalidad_codigo = personal.nacionalidad_codigo)
		  INNER JOIN ingresosalida ON (personal.personal_codigo = ingresosalida.personal_codigo)
		  INNER JOIN cargos ON (ingresosalida.cargos_codigo = cargos.cargos_codigo)
		WHERE
		  ingresosalida.proyecto_codigo = $idProyecto
		ORDER BY
		  personal.personal_apaterno,
		  personal.personal_nombres";
$resultado= $base3->Execute($sql);
$cuenta_registros=$resultado->RecordCount();
$results = $base3->GetArray($sql);	

		
			
/*		
$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ $accion="disabled=disabled"; }
else{ $accion=""; } 
	*/
	//print $sql;
//$script_body='onload="periodosDate();"';	
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<div class="hero-unit">
             <p>Cargar Mano de Obra</p>
             <center>             
	         <table border="0" cellpadding="1" cellspacing="1" align="center">
	             <tr>
	            	<td width="50%" align="right">Fecha </td>
	            	<td width="50%" align="left"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'" /></td>
	          	 </tr>
	         </table><br>
	         <table class="table table-bordered table-striped">
	             <tr>
	                <th width="5%"  style="text-align: center">Ingresar</th>
	                <th width="40%"  style="text-align: center">Personal</th>
	                <th width="20%"  style="text-align: center" >Turno</th>
	                <th width="35%"  style="text-align: center" >Partida</th>
	             </tr>';
	
	$x=0;             
	foreach($results as $result){
		
	$x++; 	
		
	$sql = "SELECT 
			  turno.turno_nombre,
			  turno.turno_id
			FROM
			  turno
			ORDER BY
			  turno.turno_nombre";
    $menu_turno = $base8->Execute($sql);
	
	$sql="SELECT p.partida_nombre, pp.presupuestopartida_id, 

		(SELECT 
           ".$prefijo."LOGOBR.avance.avance_porcentaje
       FROM
           ".$prefijo."LOGOBR.avance
       WHERE
           ".$prefijo."LOGOBR.avance.presupuestopartida_id =  pp.presupuestopartida_id
       ORDER BY
           ".$prefijo."LOGOBR.avance.avance_id DESC
       LIMIT 1) as avance,

        DATEDIFF('$fechaActual',(SELECT 
  	       ".$prefijo."LOGOBR.avance.avance_fecha
	    FROM
  			".$prefijo."LOGOBR.avance
		WHERE
  			".$prefijo."LOGOBR.avance.presupuestopartida_id = pp.presupuestopartida_id
		ORDER BY
  			".$prefijo."LOGOBR.avance.avance_id DESC
		LIMIT 1)) AS fecha

		FROM presupuestopartida AS pp 
		JOIN partida AS p ON pp.partida_id = p.partida_codigo
		JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$idProyecto' 
        AND presupuesto_version = (SELECT
		MAX(presupuesto_version) FROM presupuesto  WHERE
		proyecto_codigo = '$idProyecto')
		
		HAVING (avance < 100) OR (avance IS NULL) OR (fecha <= 30)
	
        ORDER BY p.partida_nombre ";		
		$menu_partidas = $base4->Execute($sql);		
		             
	             
$contenido.='    <tr>
                    <td style="text-align:center;" ><input type="checkbox" name="'.$x.'" value="'.$x.'"></td>
	                <td align="center" >'.$result['personal_apaterno'].' '.$result['personal_amaterno'].' '.$result['personal_nombres'].'
	                                    <input type="hidden" id="personal'.$x.'" name="personal'.$x.'" value="'.$result['personal_codigo'].'">
	                                    <input type="hidden" id="sueldo'.$x.'" name="sueldo'.$x.'" value="'.$result['cargos_sueldobase'].'"></td>
	                <td align="center" >'.$menu_turno->GetMenu('turno'.$x.'',$nombreTurno,false,'','','id="turno'.$x.'"').'</td>
	                <td align="center" ><input type="text" class="input-medium" placeholder="Codigo Partida" id="idPartida'.$x.'" name="idPartida'.$x.'" onBlur="cargarPartidaBusqueda(this.value,'.$x.')" > - 
	                                    '.$menu_partidas->GetMenu('partida'.$x.'',$nombrePartida,false,'','','id="partida'.$x.'"').'</td>
	             </tr>';	             
            
	}		 
			 
$contenido.='  
	         <tr height="50">
				<td width="100%" style="text-align: center" colspan="4">
				                                <input type="hidden" id="numerox" name="numerox" value="'.$cuenta_registros.'" >
				                                <button class="btn btn-primary" '.$accion.' type="button" id="generar" onclick="cargarManoObraDiario()"><i class="icon-ok icon-white"></i> Guardar</button></td>
			 </tr>
	         </table>
	        
	         </div>';
  
?>
