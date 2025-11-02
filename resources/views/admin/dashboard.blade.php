@extends('admin.layout.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="overview-item overview-item--c1">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon"><i class="zmdi zmdi-account-o"></i></div>
                        <div class="text">
                            <h2>12</h2>
                            <span>Kasir Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="overview-item overview-item--c2">
                <div class="overview__inner">
                    <div class="overview-box clearfix">
                        <div class="icon"><i class="zmdi zmdi-shopping-cart"></i></div>
                        <div class="text">
                            <h2>58</h2>
                            <span>Transaksi Hari Ini</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>  
@endsection
