<?php
include("../../lib/FrameWork.php");
    
    $idProyecto        = isset($_COOKIE['Obra'])   && $_COOKIE['Obra']!='' ? $_COOKIE['Obra'] : '';
    $action            = isset($_POST['action'])   && $_POST['action']!='' ? $_POST['action'] : '';
    $txtAbierto        = isset($_POST['txtAbierto'])       && $_POST['txtAbierto']!=''        ? $_POST['txtAbierto'] : '';
    $cbxNuevoProyecto  = isset($_POST['cbxNuevoProyecto']) && $_POST['cbxNuevoProyecto']!=''  ? $_POST['cbxNuevoProyecto'] : '';
    $txtLinkAbrir      = isset($_POST['txtLinkAbrir'])     && $_POST['txtLinkAbrir']!=''      ? $_POST['txtLinkAbrir'] : '';
    
    if($_POST['btGuardar']){
        if($txtAbierto!='' && $cbxNuevoProyecto!=''){
            $sql4 = "UPDATE ".$prefijo."LOGOBR.periodoproyecto SET periodoproyecto_estado = 'C' WHERE periodo_codigo ='$txtAbierto' AND obra_codigo = $idProyecto";
            $base8->Execute($sql4);
            $sql5 = "INSERT INTO ".$prefijo."LOGOBR.periodoproyecto (periodo_codigo,periodoproyecto_estado, obra_codigo)VALUES('$cbxNuevoProyecto','A',$idProyecto)";
            $base8->Execute($sql5);
        }elseif($cbxNuevoProyecto!='' && $txtAbierto==''){
            $sql5 = "INSERT INTO ".$prefijo."LOGOBR.periodoproyecto (periodo_codigo,periodoproyecto_estado, obra_codigo)VALUES('$cbxNuevoProyecto','A',$idProyecto)";
            $base8->Execute($sql5);
        }
        //$contenido .= $sql4;
    }elseif($action=='AbrirPeriodo'){
        if($txtLinkAbrir!='' && $txtAbierto!=''){
            $sql4 = "UPDATE ".$prefijo."LOGOBR.periodoproyecto SET periodoproyecto_estado = 'A' WHERE periodo_codigo ='$txtLinkAbrir' AND obra_codigo = $idProyecto ";
            $base8->Execute($sql4);
            
            $sql4 = "UPDATE ".$prefijo."LOGOBR.periodoproyecto SET periodoproyecto_estado = 'C' WHERE periodo_codigo ='$txtAbierto' AND obra_codigo = $idProyecto";
            $base8->Execute($sql4);
        }
    }
    
    $sql = "
        SELECT 
        	pe.periodo_codigo, 
        	pe.periodo_generado, 
        	pe.periodo_nombre, 
        	pe.periodo_orden, 
        	pp.periodoproyecto_estado, 
        	CASE WHEN pp.periodoproyecto_estado = 'C' OR pp.periodoproyecto_estado IS NULL THEN 'Cerrado' 
        	WHEN pp.periodoproyecto_estado = 'A' THEN 'Abierto' END AS desestado, 
        	pp.proyecto_codigo, 
        	pp.obra_codigo, 
        	pr.proyecto_nombre 
        FROM ".$prefijo."remuneracion.periodo AS pe 
        LEFT JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) 
        LEFT JOIN ".$prefijo."GESPRO.proyecto AS pr ON (pr.proyecto_codigo = pp.obra_codigo) 
        WHERE RIGHT(pe.periodo_codigo,4) >= 2012 
        AND pp.obra_codigo = $idProyecto 
        ORDER BY pe.periodo_orden ASC 
    ";
    
    $rs = $base8->GetArray($sql);
    $sql2 = "SELECT proyecto_codigo AS id, proyecto_nombre AS descripcion FROM ".$prefijo."GESPRO.proyecto WHERE proyecto_codigo!=''";
    $rs2 = $base11->GetArray($sql2);
    
    
    $sql3 = "
        SELECT 
            periodo_codigo AS id,
            periodo_nombre AS descripcion
        FROM ".$prefijo."remuneracion.periodo 
        WHERE RIGHT(periodo_codigo,4) >= 2012 
        AND periodo_codigo NOT IN (
            SELECT 
            	pe.periodo_codigo
            FROM ".$prefijo."remuneracion.periodo AS pe 
            LEFT JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) 
            LEFT JOIN ".$prefijo."GESPRO.proyecto AS pr ON (pr.proyecto_codigo = pp.obra_codigo) 
            WHERE RIGHT(pe.periodo_codigo,4) >= 2012 
            AND pp.obra_codigo = $idProyecto 
            ORDER BY pe.periodo_orden ASC 
        )";
    $rs3 = $base11->GetArray($sql3);
    
	$contenido .= '
    <fieldset>
    	<legend>Editar Periodos</legend>
        <form method="POST" action="" id="frm" name="frm">
    	<table width="60%" border="0" cellpadding="1" cellspacing="1" align="center">
            <thead>
                <tr>
                    <th>Proyecto</th>
                    <th>Codigo</th>
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th>&nbsp;</th>
                </tr>
            </thead>
            <tbody>';
            if(count($rs)>0){
                foreach($rs as $row){
                    
                    $codigo     = isset($row['periodo_codigo']) && $row['periodo_codigo']!='' ? $row['periodo_codigo'] : '';
                    $obra_codigo= isset($row['obra_codigo'])    && $row['obra_codigo']!=''    ? $row['obra_codigo'] : '';
                    $periodo    = isset($row['periodo_nombre']) && $row['periodo_nombre']!='' ? $row['periodo_nombre'] : '';
                    $estado     = isset($row['desestado'])      && $row['desestado']!=''      ? $row['desestado'] : '';
                    $proyecto   = isset($row['proyecto_nombre'])&& $row['proyecto_nombre']!=''? $row['proyecto_nombre'] : '';
                    $style      = isset($estado)                && $estado=='Abierto'         ? 'style="background-color: #FFC58A !important;"' : '';
                    
                    if($estado=='Abierto'){
                        $abierto= $codigo;
                    }
                    
                    $contenido .= "\n\t\t\t\t".'<tr>';
                    $contenido .= "\n\t\t\t\t\t".'<td '.$style.'>'.$proyecto.'</td>';
                    $contenido .= "\n\t\t\t\t\t".'<td '.$style.'>'.$codigo.'</td>';
                    $contenido .= "\n\t\t\t\t\t".'<td '.$style.'>'.$periodo.'</td>';
                    $contenido .= "\n\t\t\t\t\t".'<td '.$style.'>'.$estado.'</td>';
                    if($estado=='Abierto'){
                        $contenido .='<td>&nbsp;</td>';
                    }else{
                        $contenido .= "\n\t\t\t\t\t".'<td style="text-align:center;"><a href="#" onclick="AbrirPeriodo('."'".$codigo."'".')"><img src="imagenes/folder_open.gif" alt="Abrir Periodo" title="Abrir Periodo" /></a></td>';
                    }
                    
                    $contenido .= "\n\t\t\t\t".'</tr>';
                }
            }                
$contenido .= "\n\t\t\t".'</tbody>
        </table>
        <hr>
        <input type="hidden" id="txtAbierto" name="txtAbierto" value="'.$abierto.'" />
        <input type="hidden" id="txtLinkAbrir" name="txtLinkAbrir" value="" />
        <input type="hidden" id="action" name="action" value="" />
        <table border="0" cellpadding="1" cellspacing="1" align="center">
            <thead>
                <tr>
                    <th colspan="3">Abrir Nuevo Periodo</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Periodo:</td>
                    <td>'.FrameWork::combobox($rs3,'cbxNuevoProyecto','','').'</td>
                    <td><input type="submit" id="btGuardar" name="btGuardar" value="Guardar" /></td>
                </tr>
            </tbody>
        </table>
        </form>
     </fieldset>
    ';
?>