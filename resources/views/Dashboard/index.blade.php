@extends('layouts.master')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/echarts@5.4.2/dist/echarts.min.js"></script>

    <!-- ECharts -->
    <script src="https://cdn.jsdelivr.net/npm/echarts@5.4.2/dist/echarts.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Link CSS -->
    <link rel="stylesheet" href="{{ asset('css/masterdashboard.css') }}">

    <div class="container-fluid px-4">

        <h1 class="mt-4"><span style="font-weight:normal">Hello, </span> <b style="background: linear-gradient(45deg, #ff0000, #ff7f00, #ffff00, #00ff00, #0000ff, #4b0082, #9400d3); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ Auth::user()->username }}</b></h1>

    </div>

@endsection
