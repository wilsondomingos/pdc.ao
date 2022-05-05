
<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
  @guest
  <li class=""><a title="" href="{{asset('login')}}"><i class="icon icon-share-alt"></i> <span class="text">Fazer login</span></a></li>
    
 
    <li class=""><a title="" href="{{asset('register')}}"><i class="icon icon-share-alt"></i> <span class="text">Registar</span></a></li>    
                 @else
    <li  class="dropdown" id="profile-messages" ><a title="" href="#" data-toggle="dropdown" data-target="#profile-messages" class="dropdown-toggle"><i class="icon icon-user"></i> 
	<span class="text">{{ Auth::user()->name }}</span>
  <span class="text">Número: {{ Auth::user()->numero }}</span>
	<b class="caret"></b></a>
   
    </li>
   
   


    <li class=""> <a class="dropdown-item text-white" href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();"><i class="icon icon-cog"></i> <span class="text">{{ __('Sair') }}</span></a></li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>        
    @endguest

   
  </ul>
 
</div>

<!--sidebar-menu-->
<div id="sidebar"><a href="#" class="visible-phone"><i class="icon icon-home"></i> Dashboard</a>
  <ul>
    <li class="active"><a href="{{('/')}}"><i class="icon icon-home"></i> <span>Home</span></a> </li>
 
    <li class="submenu"> <a href="#"><i class="icon icon-info-sign"></i> <span>Tarefas</span> 
	<span class="label label-important">10</span></a>
      <ul>
      @guest
        @else
      @if ((Auth::user()))
      <li><a href="{{('/especialidade')}}">Especialidades Medica</a></li>
      @endif
      @endguest
      @guest
        @else
      @if ((Auth::user()->controlo_acesso_id == 1))
      <li><a href="{{('/marcar_consulta')}}">Marcar Consulta</a></li>
      @endif
      @endguest

      @guest
        @else
      @if ((Auth::user()))
        <li><a href="{{('/Minhas_Consultas')}}">Consultas</a></li>
        @endif
      @endguest

      @guest
        @else
      @if ((Auth::user()))
        <li><a href="tarefa2.html">Actualizar</a></li>
        @endif
      @endguest

        @guest
        @else
      @if ((Auth::user()->controlo_acesso_id == 1))
      <li><a href="{{('/RCU')}}">RCU</a></li>
      @endif
      @endguest
        
        @guest
        @else
        @if ((Auth::user()->controlo_acesso_id == 3))
		<li><a href="{{('/pessoal_clinico')}}">Registar Pessoal clinico </a></li>
    @endif
    @endguest
    @guest
        @else
      @if ((Auth::user()))
		<li><a href="tarefa5.html">Actualizar registo de pessoal clinico</a></li>
    @endif
      @endguest

    @guest
        @else
    @if ((Auth::user()->controlo_acesso_id == 3))
		<li><a href="{{('/Especificar_especialidade')}}">Especificar as especialidade  </a></li>
    @endif
    @endguest


    @guest
        @else
      @if ((Auth::user()))
		<li><a href="tarefa7.html">horario de atendimento para o pessoal clinico</a></li>
    @endif
      @endguest
    @guest
        @else
      @if ((Auth::user()))
		<li><a href="tarefa8.html">Gerir marcação de consultas/exames </a></li>
    @endif
      @endguest
    @guest
        @else
      @if ((Auth::user()))
		<li><a href="tarefa9.html">Consultar RCU</a></li>
    @endif
      @endguest

    @if ((Auth::user()))
		<li><a href="{{('/Actualizar_registo_clinico')}}">Actualizar RCU</a></li>
    @endif

    

      </ul>
    </li>

  </ul>
</div>