<?php

return [
    // 允许使用的顶级域名（当前项目域名 localhost:8001，故加 localhost）
    'allowed_tlds' => ['dev', 'local', 'test', 'localhost'],

    // 用户模型
    'user_model' => App\Models\User::class
];
