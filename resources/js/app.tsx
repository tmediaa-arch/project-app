import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { AuthProvider } from '@/lib/auth';
import { I18nProvider } from '@/lib/i18n';
import { AppRouter } from '@/router';

const container = document.getElementById('app');

if (container) {
  createRoot(container).render(
    <StrictMode>
      <I18nProvider>
        <AuthProvider>
          <AppRouter />
        </AuthProvider>
      </I18nProvider>
    </StrictMode>,
  );
}
