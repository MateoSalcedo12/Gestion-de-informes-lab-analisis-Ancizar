{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in!') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}

@extends('adminlte::page')

@section('title', 'Home')

@section('content_header')
    <h1>Dashboard</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h4 class="mb-0">Informes</h4>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm">Descargar</button>
                    <button class="btn btn-outline-secondary btn-sm">Compartir</button>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">Columnas</button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <span class="dropdown-item-text small">(Demo)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <div class="input-group" style="max-width: 360px;">
                            <span class="input-group-text">Filtros</span>
                            <input type="text" class="form-control" placeholder="Buscar...">
                        </div>
                        <button class="btn btn-link btn-sm">Gráfico</button>
                        <div class="badge bg-light text-dark border">Fecha de Estado Actual: Ago 29 - Sep 4</div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:42px;"><input type="checkbox"></th>
                                    <th>Código de la Muestra</th>
                                    <th>Nº Muestra</th>
                                    <th>Propuesta Comercial</th>
                                    <th>Identificación</th>
                                    <th>Tipo de Muestra</th>
                                    <th>Empresa Solicitante</th>
                                    <th>Fecha de Colección</th>
                                    <th>Hora</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="checkbox"></td>
                                    <td><a href="#">2020486</a></td>
                                    <td>599815-1/2025.0</td>
                                    <td>COTIZACIÓN MADRE 2025</td>
                                    <td>ARD - Código LAA 0177-25</td>
                                    <td>Agua residual - BOG</td>
                                    <td>UNIVERSIDAD MARIANA</td>
                                    <td>12 Ago. 2025</td>
                                    <td>18:00</td>
                                </tr>
                                <tr>
                                    <td><input type="checkbox"></td>
                                    <td><a href="#">2020488</a></td>
                                    <td>599819-1/2025.0</td>
                                    <td>COTIZACIÓN MADRE 2025</td>
                                    <td>ARD - Código LAA 0178-25</td>
                                    <td>Agua residual - BOG</td>
                                    <td>UNIVERSIDAD MARIANA</td>
                                    <td>12 Ago. 2025</td>
                                    <td>18:00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <small>1-2 de 2</small>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item disabled"><a class="page-link" href="#">‹</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item disabled"><a class="page-link" href="#">›</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
