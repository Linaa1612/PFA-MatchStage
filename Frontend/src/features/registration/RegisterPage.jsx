import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import Alert from '../../components/Alert.jsx'
import Spinner from '../../components/Spinner.jsx'
import { registerUser } from './registrationApi.js'

function RegisterPage() {
  const navigate = useNavigate()
  const [contactType, setContactType] = useState('email')
  const [form, setForm] = useState({
    firstName: '',
    lastName: '',
    contact: '',
    password: '',
    role: 'ROLE_STAGIAIRE',
  })
  const [error, setError] = useState('')
  const [isSubmitting, setIsSubmitting] = useState(false)

  function updateForm(event) {
    const { name, value } = event.target
    setForm((current) => ({ ...current, [name]: value }))
  }

  async function handleSubmit(event) {
    event.preventDefault()
    setError('')
    setIsSubmitting(true)

    const payload = {
      firstName: form.firstName,
      lastName: form.lastName,
      password: form.password,
      role: form.role,
      [contactType]: form.contact.trim(),
    }

    try {
      await registerUser(payload)
      const query = new URLSearchParams({ [contactType]: form.contact.trim() })
      navigate(`/register/verify?${query.toString()}`)
    } catch (requestError) {
      setError(
        requestError.response?.data?.error ??
          requestError.response?.data?.message ??
          'L’inscription a échoué. Vérifiez les informations et réessayez.',
      )
    } finally {
      setIsSubmitting(false)
    }
  }

  return (
    <section className="form-card">
      <span className="eyebrow">Commencer avec MatchStage</span>
      <h1>Créer un compte</h1>
      <p className="form-intro">Inscrivez-vous pour continuer.</p>

      <Alert>{error}</Alert>

      <form className="auth-form" onSubmit={handleSubmit}>
        <div className="field-row">
          <label className="form-field">
            <span>Prénom</span>
            <input
              autoComplete="given-name"
              name="firstName"
              onChange={updateForm}
              required
              value={form.firstName}
            />
          </label>
          <label className="form-field">
            <span>Nom</span>
            <input
              autoComplete="family-name"
              name="lastName"
              onChange={updateForm}
              required
              value={form.lastName}
            />
          </label>
        </div>

        <label className="form-field">
          <span>Moyen de vérification</span>
          <select
            onChange={(event) => setContactType(event.target.value)}
            value={contactType}
          >
            <option value="email">Adresse e-mail</option>
            <option value="phone">Téléphone</option>
          </select>
        </label>

        <label className="form-field">
          <span>{contactType === 'email' ? 'Adresse e-mail' : 'Téléphone'}</span>
          <input
            autoComplete={contactType === 'email' ? 'email' : 'tel'}
            name="contact"
            onChange={updateForm}
            required
            type={contactType === 'email' ? 'email' : 'tel'}
            value={form.contact}
          />
        </label>

        <label className="form-field">
          <span>Mot de passe</span>
          <input
            autoComplete="new-password"
            minLength={8}
            name="password"
            onChange={updateForm}
            required
            type="password"
            value={form.password}
          />
        </label>

        <label className="form-field">
          <span>Type de compte</span>
          <select name="role" onChange={updateForm} value={form.role}>
            <option value="ROLE_STAGIAIRE">Étudiant</option>
            <option value="ROLE_ENTREPRISE">Entreprise</option>
          </select>
        </label>

        <button className="primary-button" disabled={isSubmitting} type="submit">
          {isSubmitting ? <Spinner label="Inscription..." /> : 'Créer mon compte'}
        </button>
      </form>

      <p className="form-footer">
        Vous avez déjà un compte ? <Link to="/login">Se connecter</Link>
      </p>
    </section>
  )
}

export default RegisterPage
