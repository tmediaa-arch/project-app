import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { AuthProvider } from '@/lib/auth';
import { AppRouter } from '@/router';

const container = document.getElementById('app');

if (container) {
  createRoot(container).render(
    <StrictMode>
      <AuthProvider>
        <AppRouter />
      </AuthProvider>
    </StrictMode>,
  );
}
