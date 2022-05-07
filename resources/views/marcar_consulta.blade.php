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



<form style="margin-top: 5vh; margin-left: 3vw;" action="{{asset('marcar')}}" method="POST" enctype="multipart/form-data"  >
  @csrf
  <h2>Marcar Consulta</h2>
  <div class="col-12">
    <div class="col">
      
<div class="container ">

<h5>Equipa Médica</h3>
<hr>
<table class="table" style="margin-top: 3vh;">
  <thead>
    <tr>
   
      <th scope="col">Médico</th>
      <th scope="col">Especialidade</th>
      <th scope="col">Telefone</th>
      <th scope="col">Email</th>
   
    </tr>
  </thead>
  @foreach($Medico as $med)
    @foreach($especialidade as $esp)
    @if($med->especialidade_id==$esp->id)
  <tbody>
  
    <tr>
      
      <td>{{$med->name}}</td>
      <td>{{$esp->Tipo}}</td>
      <td>{{$med->telefone}}</td>
      <td>{{$med->email}}</td>
   
      
    </tr>

  </tbody>
  @endif
   @endforeach
   @endforeach
</table>


<h5>Meu Registo Clinico</h3>
  <div class="container">
    @include('flash::message')


</div>
<hr>
<table class="table" style="margin-top: 3vh;">
  <thead>
    <tr>
   
    
      <th scope="col">Género</th>
      <th scope="col">Grupo Sanguineo</th>
      <th scope="col">Boletin de Vacina</th>
     
      <th scope="col">Alergico</th>
   
    </tr>
  </thead>
  @if(isset($RCU))
  @foreach($RCU as $med)
 
  <tbody>
  
    <tr>
      

      <td>{{$med->genero}}</td>
      <td>{{$med->G_sangueneo}}</td>
      <td><a type="button" class="btn btn-sm btn-outline-secondary" href="/download/{{$med->id}}">Download</a></td>
  
      <td>{{$med->alergico}}</td>
   
      
    </tr>

  </tbody>
  <input type="hidden" name="registro_clinico__utente_id" id="" value="{{$med->id}}">
   @endforeach
   
   @endif

</table>


</div>

      <select type="text" name="user_id" class="form-control" required >
        @guest
        @else
        <option value="">Pessoal Médico</option>
        @foreach($Medico as $us)
     
       <option value="{{ $us->id }}">{{  $us->name }}</option>
       
       @endforeach
       @endguest
    </select>

    <select type="text" name="especialidade_id" class="form-control" required>
        @guest
        @else
        <option value="">Especialidade Médica</option>
        @foreach($especialidade as $esp)
       <option value="{{ $esp->id }}">{{  $esp->Tipo }}</option>
       @endforeach
       @endguest
    </select>
    
    <input type="date" name="data_macacao" id="" placeholder="Data de Marcação" required>
    @if(isset($med->Permissao_medica))
    <input type="hidden" name="Permissao_medica" value="{{$med->Permissao_medica}}">
@endif
    <div class="row">
    <div class="col">
     
    </div>
    <div class="col">
      
    </div>
  </div>

  
  
  <button type="submit" class="btn btn-lg btn-primary" >Marcar</button>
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
