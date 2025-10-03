<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	 if (isset($_REQUEST['busqueda']))
     {
          $busqueda = $_REQUEST['busqueda'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 $fechaActual=date('Y-m-d');
	 
	 session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
 	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	 $perfilCodigo=$base->GetOne($sql);
	 // print $perfilCodigo;
	 $sql="SELECT 
			  `".$prefijo."remuneracion`.`empresa`.empresa_gerente
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			  INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (`".$prefijo."GESPRO`.`proyecto`.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
			WHERE
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
	 $gerenteConstr=$base->GetOne($sql);
	 //print $sql;
     //print $nombreUsuario;
     //paginar
	 	$TAMANO_PAGINA =50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  	
	 
	 if($perfilCodigo == 120){ $query="  subcontratodetalleversion_estado = 1 "; } //PROFESIONAL TERRENO 120
	 if($perfilCodigo == 60 || $perfilCodigo == 140 || $perfilCodigo == 170){ $query="  subcontratodetalleversion_estado = 2 "; }	 //PROFESIONAL 
	 if($perfilCodigo == 50){ $query=" subcontratodetalleversion_estado = 3 "; } //SUPERVISOR
	 if($perfilCodigo == 200){ $query="  subcontratodetalleversion_estado = 5 "; } //JEFE ADMINISTRATIVO
	 if($perfilCodigo == 80){ $query="  subcontratodetalleversion_estado = 7 "; }	 //GERENTE
	 if($perfilCodigo == 150){ $query="  (subcontratodetalleversion_estado = 7 OR subcontratodetalleversion_estado = 3) "; } //GERENTE/SUPERVISOR
	
	//print 'dddd'.$perfilCodigo;

	if($query<>''){	  
	$sql="SELECT
			".$prefijo."LOGOBR.subcontratoF.subcontrato_nombre,
			".$prefijo."LOGOBR.subcontratoF.subcontrato_id,
			".$prefijo."logistica.proveedor.proveedor_nombre,
			".$prefijo."LOGOBR.subcontratodetalleversion.subcontratodetalle_version,
			".$prefijo."LOGOBR.subcontratodetalleversion.subcontratodetalleversion_estado
			FROM
			".$prefijo."LOGOBR.subcontratodetalleversion
			INNER JOIN ".$prefijo."LOGOBR.subcontratoF ON ".$prefijo."LOGOBR.subcontratoF.subcontrato_id = ".$prefijo."LOGOBR.subcontratodetalleversion.subcontrato_id
			INNER JOIN ".$prefijo."logistica.proveedor ON ".$prefijo."logistica.proveedor.proveedor_id = ".$prefijo."LOGOBR.subcontratoF.proveedor_id
			WHERE $query AND ".$prefijo."LOGOBR.subcontratoF.proyecto_id = $idProyecto
						
			GROUP BY
			".$prefijo."LOGOBR.subcontratoF.subcontrato_id
			ORDER BY
			".$prefijo."LOGOBR.subcontratoF.subcontrato_id ASC";		  
	/*		
	if($busqueda != ''){ $sql.=" AND LOGOBR.subcontratoF.subcontrato_id = $busqueda OR subcontrato_nombre LIKE '%$busqueda%' "; 
	}		  
	$sql.="	ORDER BY
			  `subcontratoF`.subcontrato_nombre";
	*/
	
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	}
	 
	// print $sql;
	 //AND subcontrato_estado = $estado
	 
    //<a href="javascript:ventana(66)">.</a>
?>
<br><br>
<p>Detalle Ingresado</p>
<table class="table table-bordered table-striped">
    <tr >
	  		<th width="5%"  style="text-align: center">Folio</th>
	  		<th width="25%" style="text-align: center">SubContrato</th>
			<th width="10%" style="text-align: center">Fecha</th>
			<th width="25%" style="text-align: center">Proveedor</th>
			<th width="10%" style="text-align: center">Documentos</th>
			<th width="5%"  style="text-align: center"></th>
			<th width="5%"  style="text-align: center">Aprobar</th>
			<th width="5%"  style="text-align: center">Rechazar</th>
			<th width="5%"  style="text-align: center">Comentarios</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO	
	 if($query != ''){	 
     foreach($results as $result) 
     {	
	 
	 
	 if($result['subcontratodetalleversion_estado'] == 1) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs13('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',2,'.$pagina.')"><i class="icon-ok icon-white"></i></button>';
					/*$opcion2='<input name="" type="hidden" id="usuario"  value="'.$nombreUsuario.'"/>
							  <a href="javascript:ventanaDialegsAnexoSubContrato2('.$result['subcontrato_id'].')">
							  <img src="'.IMAGENES_DIR.'close.png" width="17px" height="17px" border="0" />
							  </a>';  	 */
					$opcion2='';		  
	 }
	 if($result['subcontratodetalleversion_estado'] == 2) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs13('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',3,'.$pagina.')"><i class="icon-ok icon-white"></i></button>';
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(95,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\','.$pagina.')"><i class="icon-minus icon-white"></i></button>';
	 }
	 if($result['subcontratodetalleversion_estado'] == 3) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs13('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',5,'.$pagina.')"><i class="icon-ok icon-white"></i></button>';
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(95,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\','.$pagina.')"><i class="icon-minus icon-white"></i></button>';
					
	 }
	 if($result['subcontratodetalleversion_estado'] == 5) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs13('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',7,'.$pagina.')"><i class="icon-ok icon-white"></i></button>';
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(95,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\','.$pagina.')"><i class="icon-minus icon-white"></i></button>';
					
	 }
	 if($result['subcontratodetalleversion_estado'] == 7) { 
	 				$opcion='<button class="btn btn-primary" type="button" onclick="ventanaDialegs13('.$result['subcontrato_id'].',\''.$nombreUsuario.'\',9,'.$pagina.')"><i class="icon-ok icon-white"></i></button>';
					$opcion2='<button class="btn btn-primary" type="button" onclick="ventana(95,'.$result['subcontrato_id'].',\''.$nombreUsuario.'\','.$pagina.')"><i class="icon-minus icon-white"></i></button>';
					
	 }

	 
	 
?>
  <tr>
       <td style="text-align: center"><?=$result['subcontrato_id']; ?></td>
	   <td style="text-align: left"><?=$result['subcontrato_nombre']; ?> </td>
	   <td style="text-align: center"><?=$result['subcontrato_fecha']; ?> </td>
	   <td style="text-align: left"><?=$result['proveedor_nombre']; ?></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(74,<?= $result['subcontrato_id']; ?>)"><i class="icon-list-alt icon-white"></i></button> </td>
	   <td style="text-align: center">
           <a href="anexoSubContratoPdf.php?idProceso=<?=$result['subcontrato_id'];?>&version=<?=$result['subcontratodetalle_version']?>">
          	 <img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0"/>
           </a>
        </td>
       <td style="text-align: center"><?=$opcion?></td>
       <td style="text-align: center"><?=$opcion2?></td>
  	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(96,<?= $result['subcontrato_id']; ?>)"><i class="icon-comment icon-white"></i></button>
  	   </td>
  </tr>
<?	
     }
     }
	 
?>
<tr><td colspan="9" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaMantenedorAnexoSubContratoVisar.php'); ?>


<?
}
?>