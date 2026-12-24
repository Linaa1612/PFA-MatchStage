import { NavLink } from 'react-router-dom'

const links = [
  { to: '/register', label: 'Inscription' },
  { to: '/login', label: 'Connexion' },
  { to: '/oauth', label: 'OAuth' },
  { to: '/password-reset', label: 'Mot de passe' },
  { to: '/phone-auth', label: 'Téléphone' },
]

function Navbar() {
  return (
    <header className="site-header">
      <NavLink className="brand" to="/register" aria-label="MatchStage, accueil">
        MatchStage
      </NavLink>
      <nav className="main-nav" aria-label="Navigation principale">
        {links.map(({ to, label }) => (
          <NavLink
            key={to}
            to={to}
            className={({ isActive }) => `nav-link${isActive ? ' active' : ''}`}
          >
            {label}
          </NavLink>
        ))}
      </nav>
    </header>
  )
}

export default Navbar
