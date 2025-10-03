<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>  
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta HTTP-EQUIV="Cache-Control" CONTENT ="no-cache" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="assets/css/bootstrap-responsive.css" rel="stylesheet">
<title>{$titulo_web}</title>

<!--[if IE]><link rel="stylesheet" href="{$paginacion_alin_css}" type="text/css" /><!--><!---->

<link href="{$estilo_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$default_ventanas_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$estilo_ventanas_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$jquery_ui_css}" rel="stylesheet" type="text/css" />
<link href="{$jquery_bootstrap_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$jquery_bootstrap_min_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$fileinput_css}" rel="stylesheet" type="text/css" />
<link href="{$fileinput_min_css}" rel="stylesheet" type="text/css" />

<script language="JavaScript" type="text/javascript" src="{$menu_js}"></script>
<script language="JavaScript" type="text/javascript" src="{$prototype}"></script>
<script language="JavaScript" type="text/javascript" src="{$jquery}"></script> 

<!--<script language="JavaScript" type="text/javascript" src="{$json}"></script>-->
<script language="JavaScript" type="text/javascript" src="{$paginacion}"></script>
<script language="JavaScript" type="text/javascript" src="{$tablas}"></script>
<script language="JavaScript" type="text/javascript" src="{$validacion}"></script>
<script language="JavaScript" type="text/javascript" src="{$efectos}"></script>
<script language="JavaScript" type="text/javascript" src="{$windows}"></script>
<script language="JavaScript" type="text/javascript" src="{$windows_efectos}"></script>
<script language="JavaScript" type="text/javascript" src="{$date}"></script>
<script language="JavaScript" type="text/javascript" src="{$jquery_data}"></script>
<script language="JavaScript" type="text/javascript" src="{$ventanas_prototype}"></script>
<script language="JavaScript" type="text/javascript" src="{$scriptaculous}"></script>
<script language="JavaScript" type="text/javascript" src="{$funciones_sistema}"></script>
<script language="JavaScript" type="text/javascript" src="{$funciones_logaba}"></script>
<script language="JavaScript" type="text/javascript" src="{$funciones_logpre}"></script>
<script language="JavaScript" type="text/javascript" src="{$funciones_logobr}"></script>
<script language="JavaScript" type="text/javascript" src="{$jquery_ui}"></script>
<script language="JavaScript" type="text/javascript" src="{$tools_jquery}"></script>
<script language="JavaScript" type="text/javascript" src="{$flash_player}"></script> 
<script language="JavaScript" type="text/javascript" src="{$jquery_bootstrap}"></script> 
<script language="JavaScript" type="text/javascript" src="{$jquery_bootstrap_min}"></script> 
<script language="JavaScript" type="text/javascript" src="{$jquery_bootstrap_transition}"></script> 
<script language="JavaScript" type="text/javascript" src="{$jquery_bootstrap_dropdown}"></script> 
<script language="JavaScript" type="text/javascript" src="{$jquery_bootstrap_tab}"></script> 
<script language="JavaScript" type="text/javascript" src="{$jquery_bootstrap_application}"></script>
<script language="JavaScript" type="text/javascript" src="{$jquery_bootstrap_collapse}"></script>
<script language="JavaScript" type="text/javascript" src="{$jquery_bootstrap_modal}"></script> 
<script language="JavaScript" type="text/javascript" src="{$fileinput_js}"></script>
<script language="JavaScript" type="text/javascript" src="{$fileinput_min_js}"></script>
<script language="JavaScript" type="text/javascript" src="{$fileinput_es_js}"></script>

<!--<script src="http://www.bci.cl/common/include/valores.js"></script>-->

{literal}
<script type="text/javascript" charset="ISO-8859-1">
var $j = jQuery.noConflict();
    
   $j(document).ready(function()
    {       
      $j('#start_date').datepicker(
      { dateFormat: 'yy-mm-dd',
        minDate: '-3Y',
        maxDate: '+5Y', 
        changeMonth: true,
        changeYear: true,
        numberOfMonths: 1,
        dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 
                     'Junio', 'Julio', 'Agosto', 'Septiembre', 
                     'Octubre', 'Noviembre', 'Diciembre'],
        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr',
                          'May', 'Jun', 'Jul', 'Ago', 
                           'Sep', 'Oct', 'Nov', 'Dic']  
      });                              
	   $j("#demo td[title]").tooltip({
			position: "bottom right"
		});
	   $j("#demo img[title]").tooltip({
			position: "center right"
		});
	   
	   $j("#demo :input").tooltip({
			position: "center right",
			events: {
					input: 'mouseover, mouseout',
					checkbox: 'mouseover, mouseout',
					date: 'mouseover, mouseout'
			}

		});
		
		
  }); 

</script>
{/literal}
{literal} <script type="text/javascript">function sortCompleteCallback(tableId) {tablePaginater.showPage(tableId); } </script>{/literal}


</head>
<body {$script_body} >



            <div class="container-fluid " >

		    <div class="row-fluid label-inverse ">
		    	<div class="span6 letra_superior">
		    	    USUARIO:[{$nombre}] || OBRA:[{$obra}] || PERIODO:[{$periodo}] <br><br>
		    	      
		    	        
		    	        <a href="?go=home" class="btn btn-primary "><i class="icon-home icon-white"></i> Inicio</a>
		    	        <a href="../innet/fluid.php" class="btn btn-primary"><i class="icon-globe icon-white"></i> Intranet</a>
		    	        <a href="/buildingcontrol/salir.php" class="btn btn-primary "><i class="icon-off icon-white"></i> Salir</a>
		    	      
		    	   
						  <a href="#" onclick="AbrirObra()" return false;" class="btn btn-primary"><i class="icon-road icon-white"></i> Proyectos</a>
                    <div style="display: none; width: 560px !important; height:500px;" id="modalObra" class="modal">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h3 id="tText">Proyectos</h3>
                        </div>
                        <div class="modal-body" style="height:400px;">
                            {$obras_listado}
                        </div>
                	</div> 
		        
		    	</div>
			    <div class="span6">
			   		  <img src="{$copre_logo}"  width="320" height="60" >
			    </div>
		    </div>
	    </div>
	    <div class="container-fluid">
			    <div class="row-fluid">
			    	<div class="span12">{$menu}</div>
			    </div>
			    <div class="row-fluid">
			    	<div class="span12">{$contenido}</div>
				 
			    </div>
	    </div>

<div  id="myModalAcept" class="modal hide fade"> 
            <div class="modal-header">
            	<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
            </div><br>    
            <div class="modal-body">                
                	<div id="mantenedorBitacora"></div>   
                
	                          
            </div>
</div>
 <div id="alert"><center><br><br><span id="dialogo"></span></center></div>  






</body>
</html>

