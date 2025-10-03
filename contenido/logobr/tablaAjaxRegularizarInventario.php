<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	
$recurso_codigo=$_REQUEST['recurso_codigo'];
$idInventario=$_REQUEST['idInventario'];
$idProyecto=$_COOKIE['Obra'];

session_start();
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];


 $sql=" SELECT 
		  (inventariodetalle.inventariodetalle_cantidad - inventariotemp.inventariotemp_cantidad) - COALESCE(SUM(inventariotempregularizacion.inventariotempregularizacion_cantidad), 0) AS cantidad
		FROM
		  inventariotemp
		  	LEFT JOIN inventariotempregularizacion ON (inventariotemp.recurso_codigo = inventariotempregularizacion.recurso_codigo)
			AND (inventariotemp.usuario_codigo = inventariotempregularizacion.usuario_codigo) 
			AND (`inventariotemp`.`proyecto_codigo`=inventariotempregularizacion.`proyecto_codigo`)         
			INNER JOIN inventariodetalle ON (inventariotemp.recurso_codigo = inventariodetalle.recurso_codigo) 
			AND (`inventariotemp`.`proyecto_codigo`=`inventariodetalle`.`proyecto_codigo`)
			INNER JOIN `inventario` ON (inventariodetalle.inventario_codigo = `inventario`.inventario_codigo)
			AND (`inventario`.`proyecto_codigo` = `inventariodetalle`.`proyecto_codigo`)
		WHERE
		  inventariotemp.recurso_codigo = $recurso_codigo AND 
		  inventariotemp.usuario_codigo = '$nombreUsuario' AND 
		  `inventario`.inventario_codigo = $idInventario";
$cantidad=$base8->GetOne($sql);
//print $sql;

$sql=" SELECT 
		  `tiporegularizacion`.tiporegularizacion_nombre,
		  `tiporegularizacion`.tiporegularizacion_codigo
		FROM
		  `tiporegularizacion`
		ORDER BY
		  `tiporegularizacion`.tiporegularizacion_nombre";
$menu_regularizacion=$base8->Execute($sql);


if($cantidad > 0){

?>

	<table width="100%" border="0" cellpadding="1" cellspacing="1">
    
        <tr>
             <td width="30%" align="left">Motivo:</td><input type="hidden" id="proyecto"  value="<?=$idProyecto?>">
             <td width="70%" align="left"><?=$menu_regularizacion->GetMenu('tiporegularizacion_codigo',$tiporegularizacion_nombre,false,'','','id="tiporegularizacion_codigo"')?> 
             	                          Folio: <input type="text" id="folio" class="input-mini"  size="8"></td>
          </tr>
        <tr>
             <td width="30%" align="left">Cantidad:</td>
             <td width="70%" align="left"><input type="text" id="cantidad" value="<?=$cantidad?>" size="10"></td>
          </tr>
        <tr>
             <td width="30%" align="left">Comentario:</td>
             <td width="70%" align="left"><textarea id="comentario"></textarea></td>
          </tr>
        <tr>
             <td width="100%" align="center" colspan="2"><button class="btn btn-primary" type="button" id="boton" onclick="guardarTempRegularizarInventario(<?=$recurso_codigo?>,<?=$idInventario?>,'<?=$nombreUsuario?>')"><i class="icon-ok icon-white"></i> Aceptar</button> </td>
          </tr>
    </table>
    </fieldset>
     
<?
}
	
}

?>