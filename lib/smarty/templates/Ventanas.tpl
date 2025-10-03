<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<!--[if IE]><link rel="stylesheet" href="{$paginacion_alin_css}" type="text/css" /><!--><!---->

<link href="{$estilo_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$estilo_tabla}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$validacion_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$default_ventanas_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$estilo_ventanas_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$calendario_css}" rel="stylesheet" type="text/css" />
<link href="{$jquery_ui_css}" rel="stylesheet" type="text/css" />
<link href="{$jquery_bootstrap_css}" rel="stylesheet" type="text/css" media="screen" />
<link href="{$jquery_bootstrap_min_css}" rel="stylesheet" type="text/css" media="screen" />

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


{literal}
<script type="text/javascript" charset="ISO-8859-1">
var $j = jQuery.noConflict();
    
   $j(document).ready(function()
    {       
      $j('#start_date').datepicker(
      { dateFormat: 'yy-mm-dd',
        minDate: '-2Y',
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
	   $j("#demo img[title]").tooltip();
	   
	   $j("#demo :input").tooltip({
			position: "bottom right",
			events: {
					input: 'mouseover, mouseout',
					checkbox: 'mouseover, mouseout',
					date: 'mouseover, mouseout'
			}

		});
	   
  }); 
  
  

</script>{/literal}
</head>
<body {$script_body}>{$contenido}{$objeto_validacion} 

</body>
</html>
