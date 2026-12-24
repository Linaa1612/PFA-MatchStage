import { useState } from 'react'
import { Link, useSearchParams } from 'react-router-dom'
import Alert from '../../components/Alert.jsx'
import { verifyRegistrationCode } from './registrationApi.js'

function VerifyCodePage() {
  const [searchParams] = useSearchParams()
  const initialEmail = searchParams.get('email') ?? ''
  const initialPhone = searchParams.get('phone') ?? ''
  const contactType = initialEmail ? 'email' : 'phone'
  const [contact, setContact] = useState(initialEmail || initialPhone)
  const [code, setCode] = useState('')
  const [error, setError] = useState('')
  const [success, setSuccess] = useState('')
  const [isSubmitting, setIsSubmitting] = useState(false)

  async function handleSubmit(event) {
    event.preventDefault()
    setError('')
    setSuccess('')
    setIsSubmitting(true)

    try {
      const result = await verifyRegistrationCode({
        [contactType]: contact.trim(),
        code: code.trim(),
      })
      setSuccess(result.message)
    } catch (requestError) {
      setError(
        requestError.response?.data?.error ??
          requestError.response?.data?.message ??
          'La vérification a échoué. Vérifiez le code et réessayez.',
      )
    } finally {
      setIsSubmitting(false)
    }
  }

  return (
    <section className="form-card">
      <span className="eyebrow">Dernière étape</span>
      <h1>Vérifier votre compte</h1>
      <p className="form-intro">Saisissez le code reçu par e-mail ou WhatsApp.</p>

      <Alert>{error}</Alert>
      <Alert variant="success">{success}</Alert>

      <form className="auth-form" onSubmit={handleSubmit}>
        <label className="form-field">
          <span>{contactType === 'email' ? 'Adresse e-mail' : 'Téléphone'}</span>
          <input
            autoComplete={contactType === 'email' ? 'email' : 'tel'}
            onChange={(event) => setContact(event.target.value)}
            required
            type={contactType === 'email' ? 'email' : 'tel'}
            value={contact}
          />
        </label>
        <label className="form-field">
          <span>Code de vérification</span>
          <input
            autoComplete="one-time-code"
            inputMode="numeric"
            onChange={(event) => setCode(event.target.value)}
            required
            value={code}
          />
        </label>
        <button className="primary-button" disabled={isSubmitting} type="submit">
          {isSubmitting ? 'Vérification...' : 'Vérifier le code'}
        </button>
      </form>

      {success && (
        <p className="form-footer">
          <Link to="/login">Continuer vers la connexion</Link>
        </p>
      )}
    </section>
  )
}

export default VerifyCodePage
