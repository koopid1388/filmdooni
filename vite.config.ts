import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

// The preview proxy forwards a per-sandbox hostname; Vite appends
// `__VITE_ADDITIONAL_SERVER_ALLOWED_HOSTS` to `server.allowedHosts` on its own,
// so the sandbox host is supplied through the environment (see compose file)
// instead of being hardcoded here.
export default defineConfig({
  plugins: [react()],
  server: {
    host: '0.0.0.0',
    port: 3000,
    strictPort: true,
  },
});
