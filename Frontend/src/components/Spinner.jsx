function Spinner({ label = 'Chargement...' }) {
  return (
    <span className="spinner-wrap" role="status" aria-label={label}>
      <span className="spinner" aria-hidden="true" />
      <span>{label}</span>
    </span>
  )
}

export default Spinner
