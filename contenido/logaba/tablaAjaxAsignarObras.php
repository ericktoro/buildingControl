<?php

include("../../lib/config.php");

//$base4->debug=true;

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "cargarObrasUsuario"))
{ 

	 if (isset($_REQUEST['idUsuario']))
     {
          $usuario = $_REQUEST['idUsuario'];
	 }
		 //PROYECTOS CARGADOS AL USUARIO
		 
		$sql="SELECT CONVERT(p.proyecto_codigocopre USING utf8) optionValue,
		 CONVERT(p.proyecto_nombre USING utf8) optionDisplay 
		 FROM  ".$prefijo."GESPRO.proyecto p
		  WHERE p.proyecto_codigo IN (SELECT ue.proyecto_codigo FROM 
		  ".$prefijo."LOGABA.accesobras ue WHERE ue.usuario_id='$usuario') ORDER BY p.proyecto_nombre";  
		  
		$cargados= $base9->GetArray($sql);
		 
		 //PROYECTOS TODOS
		 
		 $sql=" SELECT `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo,
				       `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
				FROM `".$prefijo."GESPRO`.`proyecto` 
				GROUP BY `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo
				ORDER BY `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre";  
		 // print $sql;
		 $proyectosTodos =$base9->GetArray($sql);
	
	?>
     <div id="contenido" >
	 <table class="table table-bordered table-striped" width="35%" >
	 <tr>
	 	<th style="text-align: center" colspan="2">
			Listado de Proyectos
		</th>
	 <tr>
        <?
    	foreach($proyectosTodos as $obras)
		{
			
			 $codigo = $obras['proyecto_codigo'];
			 //, CONVERT(p.proyecto_nombre USING utf8) optionDisplay
		   $sql="
			 SELECT 
				  ".$prefijo."GESPRO.proyecto.proyecto_codigo
				FROM
				  ".$prefijo."GESPRO.proyecto
				  INNER JOIN ".$prefijo."LOGABA.accesobras ON (".$prefijo."GESPRO.proyecto.proyecto_codigo = ".$prefijo."LOGABA.accesobras.proyecto_codigo)
				WHERE
				 ".$prefijo."LOGABA.accesobras.usuario_id = '$usuario' AND 
				  ".$prefijo."LOGABA.accesobras.proyecto_codigo =$codigo
			 ";  
		     $proyecto_codigo= $base4->GetOne($sql);	
			 			
			if($proyecto_codigo!='')
			{
				 $check="checked='checked'";
				 $accion=1;
			}	
			else 
			{ 
				 $check=" ";
				 $accion=0;
			}
			
			

		?>
        	 <tr>
				<td align="left">
           			<?=$obras[1]?>
				</td>
                <td align="left">
                	<input type="checkbox" <?= $check;?>  name="idObra"   onchange="asignarObraUsuario(<?=$codigo?>,<?=$accion?>);" />  
                </td>
			</tr>
	<?	}
	//$proyecto_codigo,$usuario,$accion
	
	?>
    
	</table>
	</div>
	<? 
}
?>