<?php

namespace App\Handlers;

use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class ImageUploadHandler
{
    protected $allowed_ext = ['png', 'jpg', 'gif', 'jpeg'];

    public function save($file, $folder, $file_prefix, $max_width = false)
    {
        // 构建存储目录，如：uploads/images/topics/202612/08/
        $folder_name = "uploads/images/$folder/" . date('Ym/d', time());

        // 文件实际存储的物理路径
        $upload_path = public_path() . '/' . $folder_name;

        // 从剪贴板粘贴的图片可能没有后缀名，此处保证后缀存在
        $extension = strtolower($file->getClientOriginalExtension()) ?: 'png';

        // 拼接文件名，前缀用于区分不同模型或用户
        $filename = $file_prefix . '_' . time() . '_' . Str::random(10) . '.' . $extension;

        // 非图片文件终止上传
        if (!in_array($extension, $this->allowed_ext)) {
            return false;
        }

        // 移动文件到目标路径
        $file->move($upload_path, $filename);

        // 超过指定宽度则等比缩小（不放大）
        if ($max_width && $extension != 'gif') {
            $this->reduceSize($upload_path . '/' . $filename, $max_width);
        }

        return [
            'path' => config('app.url') . "/$folder_name/$filename",
        ];
    }

    public function reduceSize($file_path, $max_width)
    {
        // intervention/image 3.x 用 ImageManager 构造，scaleDown 等比缩小且不放大
        $image = ImageManager::gd()->read($file_path);
        $image->scaleDown($max_width);
        $image->save();
    }
}
