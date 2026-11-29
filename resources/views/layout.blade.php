<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', $identidade['nome'] ?? 'Business Intelligence')</title>
    <link rel="stylesheet" href="{{ url('/intranet/styles/font-awesome.css') }}">
    @if(!empty($temaBuritiAtivo) && !empty($temaBuritiAssets))
        @foreach($temaBuritiAssets as $href)
            <link rel="stylesheet" type="text/css" href="{{ $href }}">
        @endforeach
    @endif
    <style>
        :root {
            --cor: {{ $identidade['cor'] ?? '#1e4d8c' }};
            --destaque: {{ $identidade['destaque'] ?? '#2f6fed' }};
            --clara: {{ $identidade['clara'] ?? '#e8eef8' }};
            --nav: #15222b; --nav-texto: #e8eef3; --fundo: #e8edf0;
            --tinta: #1a242b; --suave: #5b6b76; --linha: #cfd8df;
            --ok: #17663f; --ok-fundo: #e5f6ec; --erro: #9b2c2c; --erro-fundo: #fdeceb;
            --ambar: #b86e00; --cor-tela: var(--cor); --superficie: #fff;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Segoe UI", sans-serif; font-size: 14px; color: var(--tinta);
            background: radial-gradient(900px 360px at 8% -8%, color-mix(in srgb, var(--clara) 80%, transparent), transparent 55%), linear-gradient(180deg, #f3f6f8, var(--fundo)); }
        .app { display: flex; min-height: 100vh; }
        .lateral { width: 248px; flex: none; background: linear-gradient(180deg, color-mix(in srgb, var(--cor) 35%, #15222b), var(--nav)); color: var(--nav-texto); position: sticky; top: 0; height: 100vh; overflow: auto; }
        .marca { display: flex; align-items: center; justify-content: center; color: #fff; text-decoration: none; padding: 14px; border-bottom: 1px solid rgba(255,255,255,.08); }
        .marca .marca-texto { display: none; }
        .icone { width: 40px; height: 40px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center;
            background: linear-gradient(145deg, var(--destaque), var(--cor)); color: #fff; box-shadow: 0 8px 18px color-mix(in srgb, var(--cor) 35%, transparent); }
        .modulo { padding: 8px 10px; }
        .modulo-nome { width: 100%; display: flex; margin: 0; padding: 8px; color: #8aa0ad; font-size: 11px; letter-spacing: .08em; text-transform: uppercase; font-weight: 700; }
        .modulo a { display: flex; align-items: center; gap: 10px; color: var(--nav-texto); text-decoration: none; border-radius: 10px; padding: 8px 10px; }
        .modulo a i { width: 18px; text-align: center; }
        .modulo a:hover { background: color-mix(in srgb, var(--cor) 42%, rgba(255,255,255,.08)); color: #fff; }
        .modulo a.ativo { background: color-mix(in srgb, var(--cor) 68%, #060b10); color: #fff; font-weight: 700; box-shadow: inset 3px 0 0 var(--destaque, var(--cor)); }
        .miolo { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        main { padding: 18px 20px 28px; flex: 1; }
        .cabeca-tela { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: -18px -20px 16px; padding: 14px 16px 14px 20px;
            background: linear-gradient(120deg, color-mix(in srgb, var(--clara) 70%, #fff), var(--superficie) 55%); border-bottom: 1px solid var(--linha); border-left: 4px solid var(--cor-tela); }
        .identidade-tela { display: flex; align-items: center; gap: 12px; }
        .marca-tela { width: 46px; height: 46px; border-radius: 14px; display: grid; place-items: center; background: linear-gradient(145deg, var(--destaque), var(--cor-tela)); color: #fff; font-size: 18px; box-shadow: 0 10px 20px color-mix(in srgb, var(--cor-tela) 28%, transparent); }
        .cabeca-tela h1 { margin: 0; font-size: 1.25rem; } .cabeca-tela .lead { margin: 2px 0 0; color: var(--suave); }
        .acoes-tela { display: flex; flex-wrap: wrap; gap: 8px; margin-left: auto; }
        .botao { display: inline-flex; align-items: center; gap: 8px; background: var(--cor-tela); color: #fff; border: 0; border-radius: 10px; padding: 8px 12px; font: inherit; text-decoration: none; cursor: pointer; }
        .botao.claro { background: var(--superficie); color: var(--cor-tela); border: 1px solid color-mix(in srgb, var(--cor-tela) 35%, var(--linha)); }
        .flash { border-radius: 12px; padding: 12px 14px; margin: 0 0 16px; } .flash.ok { background: var(--ok-fundo); color: var(--ok); } .flash.erro { background: var(--erro-fundo); color: var(--erro); }
        .bloco { background: var(--superficie); border: 1px solid var(--linha); border-radius: 14px; padding: 14px 16px; margin: 0 0 12px; border-top: 3px solid var(--cor-tela); box-shadow: 0 10px 24px rgba(21,34,43,.04); }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; align-items: end; }
        .form-grid label { display: grid; gap: 4px; font-size: .8rem; font-weight: 700; color: var(--suave); }
        .form-grid input, .form-grid select, .form-grid textarea { min-height: 36px; padding: 6px 8px; border: 1px solid var(--linha); border-radius: 8px; font: inherit; background: var(--superficie); }
        .form-grid .acoes { grid-column: 1 / -1; display: flex; justify-content: flex-end; gap: 8px; }
        /* Compat formulários legado do BI */
        .bi-shell table.tablecadastro, .bi-shell table.table-default { width: 100%; border-collapse: collapse; background: var(--superficie); border: 1px solid var(--linha); border-radius: 12px; overflow: hidden; margin: 0 0 12px; }
        .bi-shell .formdktd, .bi-shell .titulo-tabela-listagem { background: var(--clara); color: var(--cor); font-weight: 700; padding: 10px 12px; }
        .bi-shell .formmdtd, .bi-shell td { padding: 8px 10px; border-bottom: 1px solid var(--linha); vertical-align: top; }
        .bi-shell select.geral, .bi-shell .bi-shell-select { min-height: 34px; padding: 6px 8px; border: 1px solid var(--linha); border-radius: 8px; font: inherit; }
        .bi-shell .btn-green, .bi-shell button[type="submit"] { display: inline-flex; align-items: center; gap: 8px; background: var(--cor-tela); color: #fff; border: 0; border-radius: 10px; padding: 8px 14px; font: inherit; cursor: pointer; }
        .bi-shell .btn.btn-default, .bi-shell a.btn { display: inline-flex; align-items: center; gap: 8px; background: var(--superficie); color: var(--cor-tela); border: 1px solid color-mix(in srgb, var(--cor-tela) 35%, var(--linha)); border-radius: 10px; padding: 8px 12px; text-decoration: none; }
        .bi-shell .separator { height: 12px; }
        .bi-shell .campo_obrigatorio { color: var(--erro); }
        @media (max-width: 860px) { .lateral { display: none; } }
    </style>
    @includeIf('buriti-ui::estilos')
    @stack('styles')
</head>
<body class="{{ $temaBuritiBodyClass ?? '' }}">
@php
    $grupos = $menuGrupos ?? [];
    $pathAtual = trim(request()->path(), '/');
@endphp
<div class="app">
    <aside class="lateral" id="buriti-lateral" data-buriti-lateral>
        <a class="marca" href="{{ $homeModulo ?? url('/bis') }}" title="{{ $identidade['nome'] ?? 'BI' }}">
            <span class="icone"><i class="fa {{ $identidade['icone'] ?? 'fa-chart-line' }}"></i></span>
        </a>
        @foreach($grupos as $grupo)
            <nav class="modulo">
                <div class="modulo-nome">{{ $grupo['nome'] }}</div>
                @foreach($grupo['itens'] as $item)
                    @php
                        $alvo = trim($item['url'], '/');
                        $ativo = $pathAtual === $alvo
                            || ($alvo !== 'bis' && str_starts_with($pathAtual, $alvo.'/'))
                            || ($alvo === 'bis' && $pathAtual === 'bis');
                    @endphp
                    <a href="{{ url($item['url']) }}" class="@if($ativo) ativo @endif" title="{{ $item['rotulo'] }}">
                        <i class="fa {{ $item['icone'] }}"></i> <span>{{ $item['rotulo'] }}</span>
                    </a>
                @endforeach
            </nav>
        @endforeach
    </aside>
    <div class="miolo">
        @php
            $homeModulo = $homeModulo ?? url('/bis');
            $nomeModulo = $nomeModulo ?? ($identidade['nome'] ?? 'Business Intelligence');
            $descricaoModulo = $descricaoModulo ?? ($identidade['descricao'] ?? null);
            $menuGrupos = $menuGrupos ?? ($grupos ?? []);
        @endphp
        @includeIf('buriti-ui::topo')
        <main class="bi-shell">
            @if(session('ok') || session('success')) <p class="flash ok">{{ session('ok') ?? session('success') }}</p> @endif
            @if(session('erro') || session('error')) <p class="flash erro">{{ session('erro') ?? session('error') }}</p> @endif
            <header class="cabeca-tela">
                <div class="identidade-tela">
                    <span class="marca-tela"><i class="fa @yield('icone-tela', $identidade['icone'] ?? 'fa-chart-line')"></i></span>
                    <div>
                        <h1>@hasSection('titulo-tela')@yield('titulo-tela')@else@yield('migalha', 'Painel')@endif</h1>
                        @hasSection('lead')<p class="lead">@yield('lead')</p>@endif
                    </div>
                </div>
                <div class="acoes-tela">
                    @yield('acoes-topo')
                    @includeWhen(View::exists('buriti-ui::informes-modulo'), 'buriti-ui::informes-modulo')
                </div>
            </header>
            @yield('conteudo')
        </main>
        @includeIf('buriti-ui::rodape', ['moduloRodape' => $identidade['nome'] ?? 'Business Intelligence'])
    </div>
</div>
@stack('scripts')
@stack('end')
</body>
</html>
