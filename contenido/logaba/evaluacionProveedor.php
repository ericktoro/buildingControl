<?PHP
//$base4->debug= true;
//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$ano = date('Y', strtotime(date('Y')." -1 year"));

$sql="  SELECT 
		  `proveedor`.proveedor_nombre,
		  `proveedor`.proveedor_id
		FROM
		  `proveedor`
		ORDER BY
		   `proveedor`.`proveedor_nombre`";
$menuProveedor = $base9->Execute($sql); 

$sql = "SELECT 
		  SUBSTRING(`periodo`.periodo_codigo,4,7) AS nombre,
		  SUBSTRING(`periodo`.periodo_codigo,4,7) AS evaluacion_periodo
		FROM
		  `periodo`
		WHERE SUBSTRING(`periodo`.periodo_codigo,4,7) >= $ano
		GROUP BY SUBSTRING(`periodo`.periodo_codigo,4,7)";
$menuPeriodo = $base3->Execute($sql); 

$sql=" SELECT 
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
		  ".$prefijo."GESPRO.proyecto.proyecto_codigo
		FROM
		  `".$prefijo."LOGABA`.`accesobras`
		  INNER JOIN ".$prefijo."GESPRO.proyecto ON (`".$prefijo."LOGABA`.`accesobras`.proyecto_codigo = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
		WHERE
		  
		  `".$prefijo."LOGABA`.`accesobras`.usuario_id = '$nombreUsuario'
		ORDER BY
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre";
$menuProyecto = $base3->Execute($sql); 


///////////////////////////////////// Operaciones ////////////////////////////////////
//eliminacion Usuario
if($operacion=="Guardar"){  

  include_once('evaluacionProveedorGuardar.php');
 
}

///////////////////////////////////// Opciones ////////////////////////////////////
//if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" id="guarda" type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
        <input name="operacion" type="hidden" class="boton" value="Guardar" />';  
    $titulo="Ingreso de ";

//}

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido='<div class="hero-unit">
            <center>
            <div STYLE="width:100%">

            <p>Evaluacion de Proveedores</p>
            <form id="validacion" name="form1" method="post" action="?go=evaluacionProveedor" >
			
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">
			   <tr height="25">
                 <td width="100%" align="center" colspan="5">Proyecto: '.$menuProyecto->GetMenu('proyecto_codigo',$proyecto_nombre,'0:Abastecimiento','','','id="proyecto_codigo" '.$disabled.' ').'
				 </td>
			   </tr>
               <tr height="25">
                 <td width="100%" align="center" colspan="5">Proveedor: '.$menuProveedor->GetMenu('proveedor_id',$nombreProveedor,true,'','','id="proveedor_id" '.$disabled.' class="validate-selection"').'
				                                             Periodo: '.$menuPeriodo->GetMenu('evaluacion_periodo',$nombrePeriodo,true,'','','id="evaluacion_periodo" '.$disabled.' class="validate-selection"').'</td>
			   </tr>
			   <tr height="25">
                 <td width="100%" align="center" colspan="5">Se debe evaluar con Nota de 1 a 7 cada uno de los puntos indicados en el cuadro a continuacion</td>
			   </tr>
			   <tr height="25">
				 <th width="10%" align="center" >ITEM</th>
				 <th width="50%" align="center" >PARAMETRO EVALUACION</th>
				 <th width="10%" align="center" >EVALUACION</th>
				 <th width="10%" align="center" >PROMEDIO</th>
				 <th width="10%" align="center" >RESULTADO PONDERADO</th>
		       </tr>
			   <tr height="25">
				 <th align="center" >1</th>
				 <th align="left" >Calidad</th>
				 <th align="center" >30% <input type="hidden" name="porcentaje1" id="porcentaje1" value="0.3" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center">1.1</td>
				 <td class="total1" align="left">Producto o Servicio acorde a Especificacion</td>
				 <td class="total1" align="center"><input type="text" name="input1" id="input1" class="input-small" value="0" size="2" onChange="promediar(1,5,5,1,1)" class="validate-number" ></td>
				 <td class="total1" align="left"></td>
				 <td class="total1" align="left"></td>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center" >1.2</td>
				 <td class="total1" align="left" >Productos sin Reclamos</td>
				 <td class="total1" align="center" ><input type="text" name="input2" id="input2" class="input-small" value="0" size="2" onChange="promediar(1,5,5,2,1)" class="validate-number"></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center" >1.3</td>
				 <td class="total1" align="left" >Ante Problemas o Fallas del Producto o Servicio el Proveedor Responde Rapidamente</td>
				 <td class="total1" align="center" ><input type="text" name="input3" id="input3" class="input-small" value="0" size="2" onChange="promediar(1,5,5,3,1)" class="validate-number"></td>
				 <td class="total1" align="center" ><input type="text" name="promedio1" id="promedio1" class="input-small" value="0" size="2" onKeyDown="return false"></td>
				 <td class="total1" align="center" ><input type="text" name="ponderado1" id="ponderado1" class="input-small" value="0" size="2" onKeyDown="return false"></td>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >1.4</td>
				 <td class="total1" align="left" >Entrega Supervisor Tecnica antes Durante o Despues de la Venta</td>
				 <td class="total1" align="center" ><input type="text" name="input4" id="input4" class="input-small" value="0" size="2" onChange="promediar(1,5,5,4,1)" class="validate-number"></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >1.5</td>
				 <td class="total1" align="left" >Entrega Certificacion de los Recursos que Provee</td>
				 <td class="total1" align="center" ><input type="text" name="input5" id="input5" class="input-small" value="0" size="2" onChange="promediar(1,5,5,5,1)" class="validate-number"></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			   
			   
			    <tr height="25">
				 <th align="center" >2</th>
				 <th align="left" >Costos</th>
				 <th align="center" >20% <input type="hidden" name="porcentaje2" id="porcentaje2" class="input-small" value="0.2" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >2.1</td>
				 <td class="total1" align="left" >Valores cotizados estan acorde al PPTO.</td>
				 <td class="total1" align="center" ><input type="text" name="input6" id="input6" class="input-small" value="0" size="2" onChange="promediar(6,8,3,1,2)" class="validate-number"></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center" >2.2</td>
				 <td class="total1" align="left" >Al Momento de la Negociacion es Flexible a los cambios de Precios</td>
				 <td class="total1" align="center" ><input type="text" name="input7" id="input7" class="input-small" value="0" size="2" onChange="promediar(6,8,3,1,2)"></td>
				 <td class="total1" align="center" ><input type="text" name="promedio2" id="promedio2" class="input-small" value="0" size="2" onKeyDown="return false"></td>
				 <td class="total1" align="center" ><input type="text" name="ponderado2" id="ponderado2" class="input-small" value="0" size="2" onKeyDown="return false"></td>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center" >2.3</td>
				 <td class="total1" align="left" >Lineas de Credito y Forma de Pago Acorde a las Compras Realizadas</td>
				 <td class="total1" align="center" ><input type="text" name="input8" id="input8" class="input-small" value="0" size="2" onChange="promediar(6,8,3,1,2)" class="validate-number"></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			   
			   
			    <tr height="25">
				 <th align="center" >3</th>
				 <th align="left" >Plazos</th>
				 <th align="center" >20% <input type="hidden" name="porcentaje3" id="porcentaje3" class="input-small" value="0.2" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >3.1</td>
				 <td class="total1" align="left" >Cumplimiento Plazos de Entrega Acordados del Producto o Servicio</td>
				 <td class="total1" align="center" ><input type="text" name="input9" id="input9" class="input-small" value="0" size="2" onChange="promediar(9,9,1,1,3)" class="validate-number"></td>
				 <td class="total1" align="center" ><input type="text" name="promedio3" id="promedio3" class="input-small" value="0" size="2" onKeyDown="return false"></td>
				 <td class="total1" align="center" ><input type="text" name="ponderado3" id="ponderado3" class="input-small" value="0" size="2" onKeyDown="return false"></td>
		       </tr>			   
			   
			   
			   <tr height="25">
				 <th align="center" >4</th>
				 <th align="left" >Servicio al Cliente</th>
				 <th align="center" >20% <input type="hidden" name="porcentaje4" class="input-small" id="porcentaje4" value="0.2" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>			   		   
			    <tr height="25">
				 <td class="total1" align="center" >4.1</td>
				 <td class="total1" align="left" >Entrega Servicio Post Venta de sus Productos o Servicios</td>
				 <td class="total1" align="center" ><input type="text" name="input10" class="input-small" id="input10" value="0" size="2" onChange="promediar(10,11,2,1,4)" class="validate-number"></td>
				 <td class="total1" align="center" ><input type="text" name="promedio4" class="input-small" id="promedio4" value="0" size="2" onKeyDown="return false"></td>
				 <td class="total1" align="center" ><input type="text" name="ponderado4" class="input-small" id="ponderado4" value="0" size="2" onKeyDown="return false"></td>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >4.2</td>
				 <td class="total1" align="left" >Flexibilidad para Cambio de Productos ante Fallas Presentadas por Estos al Momento de la Utilizacion</td>
				 <td class="total1" align="center" ><input type="text" name="input11" class="input-small" id="input11" value="0" size="2" onChange="promediar(10,11,2,1,4)" class="validate-number"></td>
				 <td class="total1" align="center" ></td>
				 <td class="total1" align="center" ></td>
		       </tr>
			   
			   
			   <tr height="25">
				 <th align="center" >5</th>
				 <th align="left" >Atencion del Vendedor</th>
				 <th align="center" >10% <input type="hidden" name="porcentaje5" class="input-small" id="porcentaje5" value="0.1" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>			   
			    <tr height="25">
				 <td class="total1" align="center" >5.1</td>
				 <td class="total1" align="left" >Atencion del Vendedor</td>
				 <td class="total1" align="center" ><input type="text" name="input12" class="input-small" id="input12" value="0" size="2" onChange="promediar(12,12,1,1,5)" class="validate-number"></td>
				 <td class="total1" align="center" ><input type="text" name="promedio5" class="input-small" id="promedio5" value="0" size="2" onKeyDown="return false"></td>
				 <td class="total1" align="center" ><input type="text" name="ponderado5" class="input-small" id="ponderado5" value="0" size="2" onKeyDown="return false"></td>
		       </tr>
			   
			    <tr height="25">
				 <td class="total1" align="center" ></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" >Resultado</td>
				 <td class="total1" align="center" ><input type="text" name="resultado" id="resultado" class="input-small" value="0" size="2" onKeyDown="return false"></td>
		       </tr>
			   
			   <tr height="25">
				  <th align="left">Comentarios</th>
				  <th align="left" colspan="4"><textarea rows="5" cols="90" class="input-xxlarge" name="comentario" id="comentario"></textarea></th>
			   </tr> 
			    <tr height="25">
				  <td align="center" colspan="5">'.$boton.'</td>
			   </tr> 
			   
		    </table>
			</form>
			</div>
			</div>';
			
			
?>