<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use Intervention\Image\ImageManager;


class UsersController extends Controller
{
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->all();

        // 若上传了头像，裁剪为 200x200 的 JPEG 并转成 base64 data-url 存入数据库
        if ($request->hasFile('avatar')) {
            $image = ImageManager::gd()->read($request->file('avatar'));
            $image->cover(200, 200);
            $data['avatar'] = $image->toJpeg()->toDataUri();
        } else {
            // 未重新上传时保留原头像，避免被空值覆盖
            unset($data['avatar']);
        }

        $user->update($data);
        return redirect()->route('users.show', $user->id)->with('success', '个人资料更新成功！');
    }
}
