
import react from '@vitejs/plugin-react'
import { defineConfig } from 'vite'

export default defineConfig({
  devtools: {
    apply: 'serve',
  },

  plugins: [react()],

  server: {
    host: '0.0.0.0',
    watch: {
      usePolling: true,
    },
  },
})
