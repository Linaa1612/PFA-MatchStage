import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom'
import FeaturePlaceholder from './components/FeaturePlaceholder.jsx'
import RegisterPage from './features/registration/RegisterPage.jsx'
import VerifyCodePage from './features/registration/VerifyCodePage.jsx'
import LoginPage from './features/login/LoginPage.jsx'
import OAuthPage from './features/oauth/OAuthPage.jsx'
import PasswordResetPage from './features/password-reset/PasswordResetPage.jsx'
import PhoneAuthPage from './features/phone-auth/PhoneAuthPage.jsx'
import './App.css'

function App() {
  return (
    <BrowserRouter>
      <div className="app-shell">
        <main className="main-content">
          <Routes>
            <Route path="/" element={<Navigate to="/login" replace />} />
            <Route path="/register" element={<RegisterPage />} />
            <Route path="/register/verify" element={<VerifyCodePage />} />
            <Route path="/login" element={<LoginPage />} />
            <Route path="/oauth" element={<OAuthPage />} />
            <Route path="/password-reset" element={<PasswordResetPage />} />
            <Route path="/phone-auth" element={<PhoneAuthPage />} />
            <Route
              path="*"
              element={<FeaturePlaceholder title="Page introuvable" />}
            />
          </Routes>
        </main>
      </div>
    </BrowserRouter>
  )
}

export default App
