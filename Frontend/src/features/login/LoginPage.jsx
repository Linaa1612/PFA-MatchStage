import { useState } from 'react'
import { Link } from 'react-router-dom'
import Alert from '../../components/Alert.jsx'
import { loginUser } from './loginApi.js'
import './login.css'

const providers = ['Google', 'GitHub', 'Facebook', 'Apple']

function LoginPage() {
  const [identifier, setIdentifier] = useState('')
  const [password, setPassword] = useState('')
  const [showPassword, setShowPassword] = useState(false)
  const [error, setError] = useState('')
  const [message, setMessage] = useState('')
  const [isSubmitting, setIsSubmitting] = useState(false)

  async function handleSubmit(event) {
    event.preventDefault()
    setError('')
    setMessage('')
    setIsSubmitting(true)

    try {
      const result = await loginUser(identifier.trim(), password)
      if (result.token) {
        sessionStorage.setItem('matchstage_token', result.token)
      }
      setMessage('Connexion réussie. Vous êtes maintenant connecté.')
    } catch (requestError) {
      setError(
        requestError.response?.data?.message ??
          requestError.response?.data?.error ??
          'Connexion impossible. Vérifiez vos identifiants puis réessayez.',
      )
    } finally {
      setIsSubmitting(false)
    }
  }

  return (
    <section className="form-card login-card">
      <span className="eyebrow">MatchStage</span>
      <h1>Se connecter</h1>
      <p className="form-intro">Connectez-vous pour accéder à votre compte.</p>

      <Alert>{error}</Alert>
      <Alert variant="success">{message}</Alert>

      <form className="auth-form" onSubmit={handleSubmit}>
        <label className="form-field">
          <span>E-mail ou numéro de téléphone</span>
          <input
            autoComplete="username"
            onChange={(event) => setIdentifier(event.target.value)}
            placeholder="exemple@email.com ou +212..."
            required
            value={identifier}
          />
        </label>

        <label className="form-field">
          <span>Mot de passe</span>
          <span className="login-password-field">
            <input
              autoComplete="current-password"
              onChange={(event) => setPassword(event.target.value)}
              placeholder="Votre mot de passe"
              required
              type={showPassword ? 'text' : 'password'}
              value={password}
            />
            <button
              aria-label={showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'}
              className="login-password-toggle"
              onClick={() => setShowPassword((visible) => !visible)}
              type="button"
            >
              {showPassword ? 'Masquer' : 'Afficher'}
            </button>
          </span>
        </label>

        <div className="login-forgot">
          <Link to="/password-reset">Mot de passe oublié ?</Link>
        </div>

        <button className="primary-button" disabled={isSubmitting} type="submit">
          {isSubmitting ? 'Connexion en cours…' : 'Se connecter'}
        </button>
      </form>

      <div className="login-divider">
        <span />
        <span>Ou continuer avec</span>
        <span />
      </div>

      <div className="login-social" aria-label="Fournisseurs OAuth">
        {providers.map((provider) => (
          <button
            className="login-social-button"
            disabled
            key={provider}
            title="Connexion sociale pas encore configurée côté serveur"
            type="button"
          >
            {provider}
          </button>
        ))}
      </div>
      <p className="login-oauth-note">Les connexions sociales ne sont pas encore activées.</p>

      <p className="form-footer">
        Vous n’avez pas de compte ? <Link to="/register">S’inscrire</Link>
      </p>
    </section>
  )
}

export default LoginPage
