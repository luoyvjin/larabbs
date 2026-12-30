<?php

return [
    // 允许使用的顶级域名（localhost 下不启用 sudo-su，避免注入 HTML 破坏 Nova 的 JS 响应）
    'allowed_tlds' => ['dev', 'local', 'test'],

    // 用户模型
    'user_model' => App\Models\User::class
];
