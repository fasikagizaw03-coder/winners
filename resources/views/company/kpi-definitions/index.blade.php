@extends('adminlte::page')

@section('title', __('KPI definitions'))

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <h1 class="mb-0">{{ __('KPI definitions') }}</h1>
        <div class="mb-2">
            <a href="{{ route('company.settings') }}" class="btn btn-default mr-1"><i class="fas fa-cog mr-1"></i>{{ __('Settings') }}</a>
            <a href="{{ route('company.kpi-sections.index') }}" class="btn btn-default mr-1">{{ __('Section groups') }}</a>
            <a href="{{ route('company.kpi-definitions.create') }}" class="btn btn-primary">{{ __('Add KPI') }}</a>
        </div>
    </div>
@stop

@section('content')
    @include('partials.flash')

    <div id="kpi-definitions-fragment">
        @include('company.kpi-definitions._panel')
    </div>
@stop

@push('js')
    <script>
        (function () {
            var fragment = document.getElementById('kpi-definitions-fragment');
            if (!fragment) return;

            function isKpiDefinitionsListUrl(url) {
                try {
                    var u = new URL(url, window.location.origin);
                    if (u.origin !== window.location.origin) return false;
                    return /\/company\/kpi-definitions\/?$/.test(u.pathname);
                } catch (e) {
                    return false;
                }
            }

            function loadFragment(url, pushState) {
                if (pushState === undefined) pushState = true;
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'text/html',
                    },
                    credentials: 'same-origin',
                })
                    .then(function (r) {
                        if (!r.ok) throw new Error('request failed');
                        return r.text();
                    })
                    .then(function (html) {
                        fragment.innerHTML = html;
                        if (pushState) {
                            var u = new URL(url, window.location.origin);
                            history.pushState({ kpiDefinitionsList: true }, '', u.pathname + u.search);
                        }
                    })
                    .catch(function () {
                        window.location.href = url;
                    });
            }

            fragment.addEventListener('click', function (e) {
                var a = e.target.closest('a');
                if (!a || !fragment.contains(a)) return;
                if (a.getAttribute('href') === '#' || a.getAttribute('href') === null) return;
                if (!isKpiDefinitionsListUrl(a.href)) return;
                e.preventDefault();
                loadFragment(a.href, true);
            });

            window.addEventListener('popstate', function () {
                loadFragment(window.location.href, false);
            });
        })();
    </script>
@endpush
