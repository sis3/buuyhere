@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Tableau de bord</h1>
@stop
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

@section('content')
<p>Bienvenue sur votre tableau de bord.</p>
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
<script>
    $(document).ready(function () {
        $('#exa').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
            },
            "order": [[0, "desc"]]
        });
    });


    document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('userSearch');

    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            let searchValue = this.value.toLowerCase();
            let users = document.querySelectorAll('.user-item');

            users.forEach(function (user) {
                let text = user.textContent.toLowerCase();
                user.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });
    }
});
</script>
@stop

@section('footer')
<div class="float-right d-none d-sm-block">
    <b>Version</b> {{ config('app.version', '1.0.0') }}
</div>
<strong>Copyright &copy; {{ date('Y') }} <a href="https://premiumentreprise.com/">Premium Entreprise</a>.</strong> Tous
droits réservés.
@endsection
