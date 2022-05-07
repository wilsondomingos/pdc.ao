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

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!--Header-part-->
<div id="header">
<h1><a href="dashboard.html">Lista de Consultas Marcadas</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
@component('componente_header')
 @endcomponent

<!--main-container-part-->
<div id="content">

<div class="container ">
<h3>Lista de Consultas Marcadas</h3>
<table class="table" style="margin-top: 3vh;">
  <thead>
    <tr>
   
      <th scope="col">Nome</th>
      <th scope="col">Género</th>
      <th scope="col">Grupo Sanguineo</th>
      <th scope="col">Alegico</th>
      <th scope="col">Consulta</th>
      <th scope="col">Data</th>
      <th scope="col">Médico</th>
   
    </tr>
  </thead>
  @foreach($Consulta as $consu)

  <tbody>
  
    <tr>
      
      <td>{{$consu->name}}</td>
      <td>{{$consu->genero}}</td>
      <td>{{$consu->G_sangueneo}}</td>
      <td>{{$consu->alergico}}</td>
      <td>{{$consu->Tipo}}</td>
      <td>{{$consu->data_marcacao}}</td>
      
      @foreach($Medico as $medico)
      @if($medico->especialidade_id==$consu->especialidade_id)
      <td>{{$medico->name}}</td>
      @endif
      @endforeach
      
    </tr>

  </tbody>

   @endforeach
</table>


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
