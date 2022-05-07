<!DOCTYPE html>
<html lang="en">
<head>
<title>Home</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/fullcalendar.css" />
<link rel="stylesheet" href="css/matrix-style.css" />
<link rel="stylesheet" href="css/matrix-media.css" />
<link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
<link rel="stylesheet" href="css/jquery.gritter.css" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!--Header-part-->
<div id="header">
<h1><a href="dashboard.html">Pessoal Clínico</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
@component('componente_header')
 @endcomponent

<!--main-container-part-->
<div id="content">
<div class="container" >

  <h2>Actualizar Registo Clinico de Utente</h2>
  <div class="col-12">
  <div class="container ">

<table class="table" style="margin-top: 3vh;">
  <thead>
    <tr>
   
      <th scope="col">Género</th>
      <th scope="col">Grupo Sanguineo</th>
      <th scope="col">Alergico</th>
      <th scope="col">Boletin de Vacina</th>
      <th scope="col">Permissão Médica</th>
      <th scope="col">Acção</th>
    </tr>
  </thead>
  @foreach($RCU as $rcu)
  @if($rcu->user_id== Auth::user()->id)

  <tbody>
  
    <tr>
      
      <td>{{$rcu->genero}}</td>
      <td>{{$rcu->G_sangueneo}}</td>
      <td>{{$rcu->alergico}}</td>
     
      <td><a type="button" class="btn btn-sm btn-outline-secondary" href="/download/{{$rcu->id}}">Download</a></td>
     
      <td><a type="button" class="btn btn-sm btn-outline-secondary" href="/permissao_medica/{{$rcu->id}}">Download</a></td>

      <td><a class="btn btn-success" href="editar_RCU/{{$rcu->id}}">Editar</a></td>
      
    </tr>

  </tbody>

  @endif
   @endforeach
</table>


</div>
  </div>
 

</div>
</div>

<div class="row-fluid">
  <div id="footer" class="span12"> 2019 &copy; Direitos Reservados <a href="http://themedesigner.in">Binary</a> </div>
</div>

<!--end-Footer-part-->

<script src="js/excanvas.min.js"></script> 
<script src="js/jquery.min.js"></script> 
<script src="js/jquery.ui.custom.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/jquery.flot.min.js"></script> 
<script src="js/jquery.flot.resize.min.js"></script> 
<script src="js/jquery.peity.min.js"></script> 
<script src="js/fullcalendar.min.js"></script> 
<script src="js/matrix.js"></script> 
<script src="js/matrix.dashboard.js"></script> 
<script src="js/jquery.gritter.min.js"></script> 
<script src="js/matrix.interface.js"></script> 
<script src="js/matrix.chat.js"></script> 
<script src="js/jquery.validate.js"></script> 
<script src="js/matrix.form_validation.js"></script> 
<script src="js/jquery.wizard.js"></script> 
<script src="js/jquery.uniform.js"></script> 
<script src="js/select2.min.js"></script> 
<script src="js/matrix.popover.js"></script> 
<script src="js/jquery.dataTables.min.js"></script> 
<script src="js/matrix.tables.js"></script> 
<!-- 
<script type="text/javascript">
  // This function is called from the pop-up menus to transfer to
  // a different page. Ignore if the value returned is a null string:
  function goPage (newURL) {

      // if url is empty, skip the menu dividers and reset the menu selection to default
      if (newURL != "") {
      
          // if url is "-", it is this page -- reset the menu:
          if (newURL == "-" ) {
              resetMenu();            
          } 
          // else, send page to designated URL            
          else {  
            document.location.href = newURL;
          }
      }
  }

// resets the menu selection upon entry to this page:
function resetMenu() {
   document.gomenu.selector.selectedIndex = 2;
} -->
</script>
</body>
</html>
