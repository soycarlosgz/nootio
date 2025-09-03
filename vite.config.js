// vite.config.js
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import fs from 'fs'
import path from 'path';

const inputEntries = {}

// Ruta base
const scriptsDir = path.resolve(__dirname, 'frontend/scripts');
const stylesDir = path.resolve(__dirname, 'frontend/styles');

// JS Files Search
if (fs.existsSync(scriptsDir)) {
  fs.readdirSync(scriptsDir).forEach(file => {
    if (file.endsWith('.js') && !file.startsWith('_')) {
      const name = path.basename(file, '.js');
      inputEntries[name] = path.join(scriptsDir, file);
    }
  });
}


// SCSS File search
if (fs.existsSync(stylesDir)) {
  fs.readdirSync(stylesDir).forEach(file => {
    if (file.endsWith('.scss') && !file.startsWith('_')) {
      const name = path.basename(file, '.scss');
      inputEntries[name + '.css'] = path.join(stylesDir, file);
    }
  });
}

if (Object.keys(inputEntries).length === 0) {
  throw new Error('❌ No files found on scripts/ nor styles/');
}

console.log('Files found:', inputEntries);

export default defineConfig({
  plugins: [vue()],
  root: 'frontend',
  build: {
    outDir: '../public/build',
    emptyOutDir: true,
    rollupOptions: {
      input: inputEntries,
      output: {
        entryFileNames: 'assets/[name].js',
        chunkFileNames: 'assets/[name].js',
        assetFileNames: 'assets/[name].css'
      }
    }
  },
  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'frontend')
    }
  }
});
