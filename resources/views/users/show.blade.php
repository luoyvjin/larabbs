@extends('layouts.app')

@section('title', $user->name . ' 的个人中心')

@section('content')

    <div class="row">

        <div class="col-lg-3 d-none d-lg-block user-info">
            <div class="card">
                <div class="bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center py-5 rounded-top">
                    <i class="fas fa-user fa-5x text-secondary opacity-50"></i>
                </div>
                <div class="card-body">
                    <h5><strong>个人简介</strong></h5>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                    <hr>
                    <h5><strong>注册于</strong></h5>
                    <p>{{ $user->created_at->format('Y年m月d日') }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-9 col-12">
            <div class="card">
                <div class="card-body">
                    <h1 class="mb-0" style="font-size:22px;">{{ $user->name }} <small>{{ $user->email }}</small></h1>
                </div>
            </div>
            <hr>

            {{-- 用户发布的内容 --}}
            <div class="card">
                <div class="card-body">
                    暂无数据 ~_~
                </div>
            </div>

        </div>
    </div>
@endsection
