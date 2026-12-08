import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/sass/app.scss', 'resources/js/app.js'],
      refresh: true,
    }),
  ],
  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    // 容器里监听 0.0.0.0，但浏览器要访问 localhost
    origin: 'http://localhost:5173',
    // 让 public/hot 写入 localhost，否则 @vite 会输出 0.0.0.0 导致浏览器加载不到模块
    hmr: {
      host: 'localhost',
    },
  },
});
