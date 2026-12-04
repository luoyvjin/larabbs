@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> 编辑个人资料</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST" accept-charset="UTF-8"
                        enctype="multipart/form-data">
                        @method('PUT')
                        @csrf

                        @include('shared._error')

                        <div class="mb-3">
                            <label for="name-field">用户名</label>
                            <input class="form-control" type="text" name="name" id="name-field"
                                value="{{ old('name', $user->name) }}">
                        </div>
                        <div class="mb-3">
                            <label for="email-field">邮箱</label>
                            <input class="form-control" type="email" name="email" id="email-field"
                                value="{{ old('email', $user->email) }}">
                        </div>
                        <div class="mb-3">
                            <label for="introduction-field">个人简介</label>
                            <textarea name="introduction" id="introduction-field" class="form-control" rows="3">{{ old('introduction', $user->introduction) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="avatar-field" class="avatar-label form-label">用户头像</label>
                            <input type="file" name="avatar" id="avatar-field" class="form-control">
                            <br>
                            <img class="img-thumbnail" src="{{ $user->avatar }}" alt="当前头像" width="200">
                        </div>
                        <button type="submit" class="btn btn-primary">保存</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
