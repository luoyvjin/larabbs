<?php

namespace App\Observers;

use App\Models\User;

// creating, created, updating, updated, saving,
// saved,  deleting, deleted, restoring, restored

class UserObserver
{
    public function creating(User $user)
    {
        //
    }

    public function updating(User $user)
    {
        //
    }

    public function saving(User $user)
    {
        // User 模型有 avatar 访问器，空值时也会回退出内联 SVG，
        // 因此必须检查原始属性，否则默认头像永远不会写进数据库。
        if (empty($user->getAttributes()['avatar'])) {
            // 教程的 CDN 头像在本环境返回 403，改用与访问器一致的内联 SVG
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">'
                . '<rect width="200" height="200" fill="#e9ecef"/>'
                . '<circle cx="100" cy="78" r="36" fill="#adb5bd"/>'
                . '<path d="M38 180 c0-36 28-62 62-62 s62 26 62 62 z" fill="#adb5bd"/>'
                . '</svg>';

            $user->avatar = 'data:image/svg+xml;base64,' . base64_encode($svg);
        }
    }
}