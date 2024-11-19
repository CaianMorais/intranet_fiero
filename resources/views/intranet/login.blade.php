@extends("layout")

@section("content")

<div class="solutech_serivce_area serivce_bg pt-5">
    <div class="container">	
        <div class="row">
            <div class="col-lg-12">
                <div class="witr_section_title">
                    <div class="witr_section_title_inner text-start">
                        <h3>INTRANET</h3>
                        <div class="top-right-menu">
                            <ul class="social-icons text-right text_m_center">
                                <li><a style="color:gray" href="{{route('intranet.home')}}"><i class="fa-solid fa-house"></i> Início</a></li>
                                <li><a style="color:gray" href="https://portal.fiero.org.br" target="_blank"><i class="fa-regular fa-newspaper"></i> Portal</a></li>
                                <li><a style="color:gray" href="https://outlook.office.com/owa/fiero.org.br" target="_blank"><i class="fa-solid fa-envelope"></i> Webmail</a></li>
                                <li><a style="color:gray" href="http://suporte.fiero.org.br/ramal/" target="_blank"><i class="fa-solid fa-address-card"></i> Ramais</a></li>
                                <li><a style="color:gray" href="{{route('intranet.encontrar')}}"><i class="fa-solid fa-location-dot"></i> Endereço Unidades</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row contact_top">
        <div class="col-lg-12">
            <div class="witr_section_title">
                <div class="witr_section_title_inner text-center">
                    <h3>Administração do Intranet</h3>		
                    <p>Entre com seu usuário de máquina </p>		
                </div>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-6 col-sm-6">
            <div class="apartment_area">
                <form action="{{route('intranet.auth')}}" method="post" id="login-form">
                    @csrf
                    <div class="form-group row gap-3">
                        <div>
                            <h2 class="text-start">Usuário</h2>
                            <input class="form-control" type="text" id="user" name="user" autocomplete="off">
                        </div>
                        <div>
                        <h2 class="text-start">Senha</h2>
                            <input class="form-control" type="password" id="passwd" name="passwd" autocomplete="off">
                        </div>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" name="ok" class="btn btn-primary">Entrar</butto>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection