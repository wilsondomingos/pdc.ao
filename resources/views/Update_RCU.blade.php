<!DOCTYPE html>
<html lang="en">
<head>
<title>Home</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}" />
<link rel="stylesheet" href="{{asset('css/bootstrap-responsive.min.css')}}" />
<link rel="stylesheet" href="{{asset('css/fullcalendar.css')}}" />
<link rel="stylesheet" href="{{asset('css/matrix-style.css')}}" />
<link rel="stylesheet" href="{{asset('css/matrix-media.css')}}" />
<link href="{{asset('font-awesome/css/font-awesome.css')}}" rel="stylesheet" />
<link rel="stylesheet" href="{{asset('css/jquery.gritter.css')}}" />
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
</head>
<body>

<!--Header-part-->
<div id="header">
<h1><a href="dashboard.html">Atualizar Registo Clinico</a></h1>
</div>
<!--close-Header-part--> 


<!--top-Header-menu-->
@component('componente_header')
 @endcomponent

<!--main-container-part-->
<div id="content">
<div class="container" >
<form style="margin-top: 5vh; margin-left: 3vw;" action="/update_RCU/{{$RCU->id}}" method="POST" enctype="multipart/form-data"  >
  @csrf
  <h2>Atualizar Registo Clinico</h2>
  <div class="col-12">
    <div class="col">
      
     

      <select type="text" name="user_id" class="form-control" >
        @guest
        @else
       <option value="{{ Auth::user()->id }}">{{ Auth::user()->name }}</option>
       @endguest
    </select>
    </div>
    <div class="col">
      <label for="genero">Género</label>
      <input type="text" class="form-control" name="genero" placeholder="Genero" value="{{$RCU->genero}}">
    </div>
    <div class="col">
      <label for="sangueneo">Grupo Sanguineo</label>
      <input type="text" class="form-control" name="sanguineo" placeholder="Grupo Sanguineo" value="{{$RCU->G_sangueneo}}">
    </div>
  </div>

  <div class="col-12">
    <div class="col-sm-10">
      <div class="form-check">
        <label for="alegico">É Alergico ?</label>
        <input class="form-check-input" type="radio" name="Alergico" id="gridRadios1" value="1" checked>
        <label class="form-check-label" for="gridRadios1">
          Sim
        </label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="Alergico" id="gridRadios2" value="0">
        <label class="form-check-label" for="gridRadios2">
         Não
        </label>
      </div>
      <div class="custom-file">
        <input type="file" class="custom-file-input" id="customFileLangHTML" name="boletin" value="{{$RCU->boletin_vacina}}">
        <label class="custom-file-label" for="customFileLangHTML" data-browse="Bestand kiezen">Boletin Importar</label>
      </div>

      <div class="custom-file">
        <input type="file" class="custom-file-input" id="customFileLangHTML" name="permissao_medica" value="{{$RCU->Permissao_medica}}">
        <label class="custom-file-label" for="customFileLangHTML" data-browse="Bestand kiezen">Permissão Médica</label>
      </div>
  </div>
  <button type="submit" class="btn btn-lg btn-primary" >Actualizar</button>
</form>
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
