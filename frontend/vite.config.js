import path, { dirname } from "path"
import { fileURLToPath } from "url";

import { defineConfig, loadEnv } from "vite";
import react from "@vitejs/plugin-react";
import tailwindcss from '@tailwindcss/vite'

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
  const __filename = fileURLToPath(import.meta.url);
  const __dirname = dirname(__filename);
  const root = __dirname;
  const env = loadEnv(mode, root, "");
  const backend = env.VITE_API_URL || "http://127.0.0.1:9000";

  return {
    plugins: [react(), tailwindcss()],
    resolve: {
      alias: {
        "@": path.resolve(__dirname, "./src"),
      },
    },
    server: {
      proxy: {
        // Forward API calls to the Laravel backend during dev to avoid CORS issues
        "/api": {
          target: backend,
          changeOrigin: true,
          // If Laravel is not at root, uncomment to rewrite: ^/api -> /api
          // rewrite: (path) => path.replace(/^\/api/, '/api'),
        },
        // Optionally proxy storage files served by Laravel
        "/storage": {
          target: backend,
          changeOrigin: true,
        },
      },
    },
  };
});