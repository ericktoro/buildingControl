<?php
//$base->debug= true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
$perfilCodigo=$base->GetOne($sql);



//$sql = "SELECT menu1.menu1_codigo, menu1.menu1_etiqueta, COUNT(acceso.perfil_codigo) AS FIELD_1 FROM acceso INNER JOIN menu2 ON (acceso.menu2_codigo=menu2.menu2_codigo) AND (acceso.menu1_codigo=menu2.menu1_codigo) INNER JOIN menu1 ON (menu2.menu1_codigo=menu1.menu1_codigo) WHERE (acceso.perfil_codigo = '$perfilCodigo') AND (menu1.menu1_oculto = 'N') GROUP BY menu1.menu1_codigo, menu1.menu1_etiqueta ORDER BY menu1.menu1_codigo";
$sql = "SELECT menu1.* FROM menu1 JOIN acceso ON menu1.menu1_codigo = acceso.menu1_codigo JOIN perfil ON acceso.perfil_codigo = perfil.perfil_codigo WHERE acceso.perfil_codigo = '$perfilCodigo' AND acceso.permiso_codigo = 1 AND menu1.menu1_oculto = 'N' GROUP BY menu1.menu1_codigo ORDER BY menu1.menu1_descripcion ";
$results= $base2->GetArray($sql);


	$menu .= '
        <style>
            body{
                font-size: 12px !important;
            }
        </style>
        <div class="navbar">
          <div class="navbar-inner">
            <div class="container">
              <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </a>
              <div class="nav-collapse">
                <ul class="nav">';
		
foreach($results AS $result)
{  		
		//$sql="SELECT menu2.* FROM menu2 JOIN acceso ON menu2.menu2_codigo = acceso.menu2_codigo WHERE menu2.menu1_codigo = ".$result['menu1_codigo']." GROUP BY menu2.menu2_codigo ORDER BY menu2.menu2_descripcion";
		$sql="SELECT menu2.* FROM menu2 JOIN acceso ON menu2.menu2_codigo = acceso.menu2_codigo 
		      JOIN perfil ON acceso.perfil_codigo = perfil.perfil_codigo 
		      WHERE menu2.menu1_codigo = ".$result['menu1_codigo']." AND acceso.perfil_codigo = '$perfilCodigo' 
		      GROUP BY menu2.menu2_codigo ORDER BY menu2.menu2_descripcion";
		 
		$resultas= $base2->GetArray($sql);
						$menu .='
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">'.$result['menu1_descripcion'].' <b class="caret"></b></a>
                                <ul class="dropdown-menu">';
                              
                                    foreach($resultas as $row2){
                                        $menu .='<li><a href="'.$row2['menu2_pagina'].'">'.$row2['menu2_descripcion'].'</a></li>';
                                    }
                                
                        $menu   .='
                                </ul>
                            </li>
                            <!-- <li class="divider-vertical"></li> -->
                        ';
}		
	
 $menu .='
                </ul>
                
              </div><!-- /.nav-collapse -->
            </div>
          </div><!-- /navbar-inner -->
        </div><!-- /navbar -->
        
        
';

?>