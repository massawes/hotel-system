import './bootstrap';
import ReactDom from 'react-dom/client';
import App from  './component/App';
import React from 'react';


ReactDom.createRoot(document.getElementById('app')).render(
    <React.StrictMode>
        <app/>
    </React.StrictMode>



);