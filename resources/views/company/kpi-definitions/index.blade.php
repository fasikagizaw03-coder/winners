@extends('layouts.app')

@section('title', __('KPI definitions'))
@section('nav_title', __('KPI definitions'))

@section('content_header')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('KPI definitions') }}</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('company.settings') }}" class="btn btn-secondary">
                <i class="fas fa-cog"></i> {{ __('Settings') }}
            </a>
            <a href="{{ route('company.kpi-sections.index') }}" class="btn btn-secondary">
                <i class="fas fa-layer-group"></i> {{ __('Sections') }}
            </a>
            <a href="{{ route('company.kpi-definitions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> {{ __('Add KPI') }}
            </a>
        </div>
    </div>
@endsection

@section('content')
    @include('partials.flash')
    <div id="kpi-definitions-fragment">
        @include('company.kpi-definitions._panel')
    </div>
@endsection

@push('js')
<script>
(function () {
    var fragment = document.getElementById('kpi-definitions-fragment');
    if (!fragment) return;

    function isKpiListUrl(url) {
        try {
            var u = new URL(url, window.location.origin);
            return u.origin === window.location.origin && /\/company\/kpi-definitions\/?$/.test(u.pathname);
        } catch (e) { return false; }
    }

    function loadFragment(url, push) {
        if (push === undefined) push = true;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' }, credentials: 'same-origin' })
            .then(function (r) { if (!r.ok) throw new Error(); return r.text(); })
            .then(function (html) {
                fragment.innerHTML = html;
                if (push) {
                    var u = new URL(url, window.location.origin);
                    history.pushState({ kpiList: true }, '', u.pathname + u.search);
                }
            })
            .catch(function () { window.location.href = url; });
    }

    fragment.addEventListener('click', function (e) {
        var a = e.target.closest('a');
        if (!a || !fragment.contains(a) || !a.href || a.getAttribute('href') === '#') return;
        if (!isKpiListUrl(a.href)) return;
        e.preventDefault();
        loadFragment(a.href, true);
    });

    window.addEventListener('popstate', function () { loadFragment(window.location.href, false); });
})();
</script>
@endpush
