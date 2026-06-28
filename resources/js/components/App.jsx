import React from 'react';
import Register from './Register';
import Login from './Login';
import Dashboard from './Dashboard';

function App() {

    const token = localStorage.getItem('token');

    return (
        <div style={{ padding: "30px" }}>

            <h1>Hotel Management System</h1>

            {!token ? (
                <>
                    <Register />
                    <hr />
                    <Login />
                </>
            ) : (
                <Dashboard />
            )}

        </div>
    );
}

export default App;