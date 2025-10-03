<?php
$idSubContrato=$_GET['idSubContrato'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fechaActual=date('Y-m-d');
$idProyecto=$_COOKIE['Obra'];
											////////perfil//////////
$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
$perfilCodigo=$base->GetOne($sql);

$query="SELECT MAX(subcontratodetalle_version)
FROM  `subcontratodetalleversion` where `subcontratodetalleversion`.`subcontrato_id` =".$idSubContrato."";
$versionMayor = $base8->GetOne($query);


 $sql=" SELECT 
			  `subcontratodetalleversion`.subcontratodetalle_version,
			   MAX(`subcontratodetalleversion`.subcontratodetalle_version) AS mayor
			FROM
			  `subcontratodetalleversion`
			WHERE
			  `subcontratodetalleversion`.subcontrato_id = ".$idSubContrato."
			GROUP BY
			  `subcontratodetalleversion`.subcontratodetalle_version";
	 $resultadox= $base8->Execute($sql);
	 $cuenta_registrosx=$resultadox->RecordCount();
	 $resultsx= $base8->GetArray($sql);
	 
$contenido='
			<br>

			<table class="table table-bordered table-striped">
			<tr>
					<th width="20%" style="text-align: center">Version</th>
					<th width="20%" style="text-align: center">Folio</th>
					<th width="20%" style="text-align: center">Anular Anexo Subcontrato</th>
			</tr>';	
	 
	 
	 
	 if($cuenta_registrosx > 0){

		 foreach($resultsx as $resultx){		 	
$contenido.='
		  <tr >
		  			<td style="text-align: center">'.$resultx['subcontratodetalle_version'].'</th>
					<td style="text-align: center">';
					
					
				
					$contenido.='	
					<a href="anexoSubContratoPdf.php?idProceso='.$idSubContrato.'&version='.$resultx['subcontratodetalle_version'].'">
					<img src="'.IMAGENES_DIR.'pdf.png" width="25px" height="25px" border="0" />
					</a>';
			
					
					
					$contenido.='
                    </td>
					<td style="text-align: center">
					
					
					<input name="" type="hidden"  value="'.$nombreUsuario.'" id="usuario"/>';
				if($versionMayor == $resultx['subcontratodetalle_version'] && $nombreUsuario=='cvalenzuela')
				{		
					$contenido.='
						<button class="btn btn-primary" type="button" onclick="ventanaDialegsAnexoSubContrato('.$idSubContrato.')"><i class="icon-minus icon-white"></i></button>';
					
				}
					
$contenido.='	    </td>
';		
		
		
		 }
	 
	 }
$contenido.='
<tr><td colspan="3" style="text-align: center">Anexos de Contrato encontrados:  '.$cuenta_registrosx.'</td>
			</tr>
</fieldset>';		 	 
?>