<?php
//$base8->debug=true;
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/ 
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
    $fechaFinal = date('Y-m-d', strtotime(date('Y-m-d')." + 1 month"));

	
	$sql="DELETE FROM anexodetalletemp WHERE usuario_id = '$nombreUsuario'";
	$base8->Execute($sql);

	
			$sql = "SELECT 
					CONCAT(subcontratoF.subcontrato_nombre, ' (FOLIO - ', subcontratoF.subcontrato_id, ') ') AS FIELD_1,
					subcontratoF.subcontrato_id
					FROM
					subcontratoF
					LEFT JOIN `subcontratodetalleversion` ON (`subcontratodetalleversion`.subcontrato_id = subcontratoF.subcontrato_id)
					WHERE
					subcontratoF.proyecto_id = $idProyecto AND 
					subcontratoF.subcontrato_estado >= 6 AND 
					subcontrato_estado < 11 and (`subcontratodetalleversion`.subcontratodetalleversion_estado = 9 OR 
					`subcontratodetalleversion`.subcontratodetalleversion_estado IS NULL )
					GROUP BY subcontratoF.subcontrato_id
					ORDER BY
					subcontratoF.subcontrato_nombre";
					
					
			$menu_subcontratos = $base8->Execute($sql);
	

	$contenido='
				<div class="hero-unit">
			    <p>Ingreso Sub Contrato</p>
			    <center>
				Seleccione Subcontrato: 
				'.$menu_subcontratos->GetMenu('subcontrato_id',$subcontrato_nombre,true,'','','id="subcontrato_id" title="Seleccione Subcontratista"').'
				<br>
				<button class="btn btn-primary" id="Aceptar" type="button" onclick="refrescarTablaIngresoAnexoSubContrato(1)" title="Activara el modulo para Ingresar un Anexo de Subcontrato (Partidas, Cantidades, Precios)"><i class="icon-ok icon-white"></i> Aceptar</button> 
                <br>
                <div id="detalle"></div>
                </center>
				</div>';
				

?>