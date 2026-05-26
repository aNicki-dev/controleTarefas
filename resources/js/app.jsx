import React from 'react'
import ReactDOM from 'react-dom/client'

function App() {
    return (
        <div>
            <h1>Login</h1>

            <input type="email" placeholder="Email" />
            <br /><br />

            <input type="password" placeholder="Senha" />
            <br /><br />

            <button>Entrar</button>
        </div>
    )
}

ReactDOM.createRoot(document.getElementById('app')).render(
    <React.StrictMode>
        <App />
    </React.StrictMode>
)