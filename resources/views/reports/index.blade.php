@extends('bis::layout')

@section('titulo', 'BI - Relatórios')
@section('titulo-tela', 'Relatórios')
@section('icone-tela', 'fa-file-text-o')
@section('lead', 'Atalhos para os módulos analíticos do Business Intelligence')

@section('conteudo')
<div class="bloco">
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px;">
        @foreach($relatorios as $relatorio)
            <a href="{{ $relatorio['rota'] }}" class="botao claro" style="flex-direction: column; align-items: flex-start; min-height: 96px; padding: 14px;">
                <strong style="font-size: 1rem;">{{ $relatorio['nome'] }}</strong>
                <span style="color: var(--suave); font-weight: 500; margin-top: 4px; line-height: 1.35;">{{ $relatorio['descricao'] }}</span>
            </a>
        @endforeach
    </div>
</div>
@endsection
