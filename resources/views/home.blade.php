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
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                <div>
                    <h4 class="mb-0 text-dark font-weight-bold">Informes</h4>
                    <small class="text-muted">Vista previa de tabla (demo)</small>
                </div>
                <div class="d-flex align-items-center mt-2 mt-md-0">
                    <button type="button" class="btn btn-outline-primary btn-sm mr-2"><i class="fas fa-download mr-1"></i> Descargar</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm mr-2"><i class="fas fa-share-alt mr-1"></i> Compartir</button>
                    <div class="dropdown">
                        <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Columnas</button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <span class="dropdown-item-text small text-muted">(Demo)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center mb-3">
                        <div class="input-group mr-2 mb-2" style="max-width: 360px;">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <input type="text" class="form-control" placeholder="Buscar en informes...">
                        </div>
                        <button type="button" class="btn btn-link btn-sm mb-2 mr-2">Gráfico</button>
                        <span class="badge badge-light text-dark border mb-2">Estado: Ago 29 – Sep 4</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="thead-light">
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
