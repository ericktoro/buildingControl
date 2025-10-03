<?php 

include ("../../lib/config.php");

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "mostrarTabla"))

{
	     $fechaActual=date('Y-m-d');
					 
         $start_date  = isset($_POST['start_date'])  ? $_POST['start_date'] : $_GET['start_date'];
		 $buscar  = isset($_POST['buscar'])  ? $_POST['buscar'] : $_GET['buscar'];
		 
		 if($start_date <> ''){ $fechaMostrar = $start_date; } else { $fechaMostrar = $fechaActual; }
		 
		$idProyecto=$_COOKIE['Obra'];
		$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];	    	  	 

		
	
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
				  ingresosalida.proyecto_codigo = $idProyecto ";
		if($buscar <> ''){ $sql.= " AND personal.personal_apaterno LIKE '%$buscar%' "; }
		$sql.= "ORDER BY
				  personal.personal_apaterno,
				  personal.personal_nombres";
		$resultado= $base3->Execute($sql);
		$cuenta_registros=$resultado->RecordCount();
		$results = $base3->GetArray($sql);	
		//print $sql;			  

	 	$results= $base3->GetArray($sql);	
       
       ?>    	
       		<div id="detalle4" style="text-align: center;">Busqueda: 
                                                           <input type="text" name="start_date" id="start_date" placeholder="Seleccione Fecha" onkeydown="return false" value="<?=$fechaMostrar?>" />
                                                           <input type="text" name="busqueda" id="busqueda" placeholder="Apellido Paterno" value="<?=$buscar?>" />
                                                           <button class="btn btn-primary" onclick="listarManoObraFecha2();"><i class="icon-search icon-white"></i> Cargar</button>
                                                           </div>

       	
           <table class="table table-striped table-bordered ">
           	   <tr>           	   	 
                 <th style="text-align: center">ID</th>
			     <th style="text-align: center">Personal</th>
			     <th style="text-align: center">Rut</th>
		 	     <th style="text-align: center">Turno (1=AM, 2=PM, 3=Dia)</th>
		 	     <th style="text-align: center">N Partida</th>
	           </tr>
            
            <?
            $x=0;
            
            foreach ($results as $key => $result){
            $x++;					
		    ?>
				   
			  <tr>
		  	  	 <td style="text-align: center"><?=$result['personal_rut']?></td>
			     <td style="text-align: left"><?=$result['personal_nombres']?> <?=$result['personal_apaterno']?> <?=$result['personal_amaterno']?></td>
			     <td style="text-align: left"><?=$result['personal_rut']?>-<?=$result['personal_dv']?></td>
			     <td style="text-align: center"><input type="text" id="turno<?=$x?>" placeholder="N Turno" class="input-small" value="" onBlur="actualizarCargaManoObra(<?=$result['personal_rut']?>,this.value,1,<?=$x?>);" /></td>
			     <td style="text-align: center"><input type="text" id="partida<?=$x?>" placeholder="N Partida" class="input-small" value="" onBlur="actualizarCargaManoObra(<?=$result['personal_rut']?>,this.value,2,<?=$x?>);"/></td>
			  </tr>
	          
	        <?            
            }            
            ?>  
              
 	
        <?   
           
    

?>             
           	 </table>



<? 

}

?>





