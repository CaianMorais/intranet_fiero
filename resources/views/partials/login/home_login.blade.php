{{-- resources/views/partials/login/home_login.blade.php --}}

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