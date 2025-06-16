{{-- resources/views/partials/header.blade.php --}}

<div class="witr_section_title">
    <div class="witr_section_title_inner text-start">
        <h3>INTRANET</h3>
        <i class="fa-solid fa-clock fa-spin"></i> &nbsp;<span id="datetime"></span>
        <div class="top-right-menu">
            <ul class="social-icons text-right text_m_center">
                <li><a style="color:gray" href="{{route('intranet.home')}}"><i class="fa-solid fa-house"></i> Início</a></li>
                <li><a style="color:gray" href="https://portal.fiero.org.br" target="_blank"><i class="fa-regular fa-newspaper"></i> Portal</a></li>
                <li><a style="color:gray" href="https://outlook.office.com/mail/" target="_blank"><i class="fa-solid fa-envelope"></i> Webmail</a></li>
                <li><a style="color:gray" href="http://suporte.fiero.org.br/ramal/" target="_blank"><i class="fa-solid fa-address-card"></i> Ramais</a></li>
                <li><a style="color:gray" href="{{route('intranet.encontrar')}}"><i class="fa-solid fa-location-dot"></i> Endereço Unidades</a></li>
                @if (isset($notificacoes_ativas) && $notificacoes_ativas->isNotEmpty())
                    <li><a style="color:gray" href="{{ route('notificacoes.lista') }}"><i class="fa-solid fa-envelope fa-bounce" style="color: #e00000;"></i> Avisos ({{ $notificacoes_ativas->count() }})</a></li>
                @else 
                    <li><a style="color:gray" href="{{ route('notificacoes.lista') }}"><i class="fa-solid fa-envelope-open-text"></i> Avisos</a></li>
                @endif
            </ul>
        </div>
    </div>
</div>
