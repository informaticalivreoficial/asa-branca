@extends('adminlte::page')

@section('title', 'Painel de Controle')

@section('content_header')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Painel de Controle</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Início</a></li>
            <li class="breadcrumb-item active">Painel de Controle</li>
        </ol>
    </div><!-- /.col -->
</div>
@stop

@section('content')
    <div class="row">
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-success"><a href="{{route('galerias.index')}}" title="Galerias"><i class="fa far fa-images"></i></a></span>

                <div class="info-box-content">
                    <span class="info-box-text"><b>Galerias</b></span>
                    <span class="info-box-text">Ativas: {{ $galeriasAvailable }}</span>
                    <span class="info-box-text">Inativas: {{ $galeriasUnavailable }}</span>
                    <span class="info-box-text">Fotos: {{ $galeriasImages }}</span>
                </div>            
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-info"><a href="" title="Vídeos"><i class="fa far fa-video"></i></a></span>

                <div class="info-box-content">
                    <span class="info-box-text"><b>Vídeos</b></span>
                    <span class="info-box-text">Publicado: </span>
                    <span class="info-box-text">Rascunho: </span>
                    <span class="info-box-text">Total: </span>
                </div>            
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-teal"><a href="" title="Eventos"><i class="fa far fa-newspaper"></i></a></span>

                <div class="info-box-content">
                    <span class="info-box-text"><b>Eventos</b></span>
                    <span class="info-box-text">Publicado: </span>
                    <span class="info-box-text">Rascunho: </span>
                    <span class="info-box-text">Total: </span>
                </div>
            </div>
        </div> 
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="info-box">
                <span class="info-box-icon bg-teal"><a href="{{route('listas')}}" title="Newsletter"><i class="fa far fa-envelope"></i></a></span>

                <div class="info-box-content">
                    <span class="info-box-text"><b>Newsletter</b></span>
                    <span class="info-box-text">Listas: {{ $listas }}</span>
                    <span class="info-box-text">Emails: {{ $emails }}</span>
                    <span class="info-box-text">Envios: {{ $emailsCount }}</span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>       
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            
        </div>
    </div>

    @if($analyticsError)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> {{ $analyticsError }}
        </div>
    @endif

    <div class="row">
        <section class="col-lg-6 connectedSortable">
            <div class="card card-teal">
                <div class="card-header">
                    <h3 class="card-title">Acessos/Últimos 6 meses</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    @if(count($analyticsMensal['labels']))
                        <div class="chart">
                            <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    @else
                        <p class="text-muted mb-0">Sem dados do Google Analytics para o período.</p>
                    @endif
                </div>
            </div>
        </section>
        <section class="col-lg-6 connectedSortable">
            <!-- DONUT CHART -->
            <div class="card card-teal">
                <div class="card-header">
                    <h3 class="card-title">Dispositivos/Últimos 6 meses</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    @if(count($analyticsDispositivos['labels']))
                        <canvas id="donutChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    @else
                        <p class="text-muted mb-0">Sem dados do Google Analytics para o período.</p>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <div class="row">
        <section class="col-12">
            <div class="card card-teal">
                <div class="card-header">
                    <h3 class="card-title">Páginas mais visitadas/Últimos 30 dias</h3>
                </div>
                <div class="card-body p-0">
                    @if($topPaginas->count())
                        <table class="table table-sm table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Página</th>
                                    <th>URL</th>
                                    <th class="text-right">Visualizações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topPaginas as $pagina)
                                    <tr>
                                        <td>{{ $pagina['pageTitle'] }}</td>
                                        <td>
                                            <a href="https://{{ $pagina['fullPageUrl'] }}" target="_blank" rel="noopener">
                                                {{ $pagina['fullPageUrl'] }}
                                            </a>
                                        </td>
                                        <td class="text-right">{{ number_format($pagina['screenPageViews'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted p-3 mb-0">Sem dados do Google Analytics para o período.</p>
                    @endif
                </div>
            </div>
        </section>
    </div>
@stop

@section('footer')
    <div class="pull-right hidden-xs">
        <b>Versão</b> {{env('VERSAO_SISTEMA')}}
    </div>
    <strong>Copyright © 2005 - {{date('Y')}} <a href="https://informaticalivre.com.br">Informática Livre</a>.</strong>
@endsection

@section('css')
<link rel="stylesheet" href="{{url(asset('backend/plugins/ekko-lightbox/ekko-lightbox.css'))}}">
<style>
    .info-box .info-box-content {   
        line-height: 120%;
    }
</style>
@endsection

@section('js')
<script src="{{url(asset('backend/plugins/ekko-lightbox/ekko-lightbox.min.js'))}}"></script>
<script>  
    $(function (){

        $(document).on('click', '[data-toggle="lightbox"]', function(event) {
            event.preventDefault();
            $(this).ekkoLightbox({
            alwaysShowClose: true
            });
        }); 

        var analyticsMensal = @json($analyticsMensal);
        var analyticsDispositivos = @json($analyticsDispositivos);

        if (typeof Chart !== 'undefined') {

            // Gráfico de acessos por mês
            if (analyticsMensal.labels.length && document.getElementById('barChart')) {
                new Chart(document.getElementById('barChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: analyticsMensal.labels,
                        datasets: [
                            {
                                label: 'Visitantes',
                                backgroundColor: 'rgba(60,141,188,0.8)',
                                borderColor: 'rgba(60,141,188,1)',
                                borderWidth: 1,
                                data: analyticsMensal.visitantes
                            },
                            {
                                label: 'Pageviews',
                                backgroundColor: 'rgba(210,214,222,0.9)',
                                borderColor: 'rgba(210,214,222,1)',
                                borderWidth: 1,
                                data: analyticsMensal.pageviews
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            yAxes: [{
                                ticks: { beginAtZero: true }
                            }]
                        }
                    }
                });
            }

            // Gráfico de dispositivos
            if (analyticsDispositivos.labels.length && document.getElementById('donutChart')) {
                new Chart(document.getElementById('donutChart').getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: analyticsDispositivos.labels,
                        datasets: [{
                            data: analyticsDispositivos.valores,
                            backgroundColor: ['#3c8dbc', '#00a65a', '#f39c12', '#dd4b39', '#605ca8', '#00c0ef']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: { position: 'bottom' }
                    }
                });
            }
        }

    }); 
</script>
@stop
