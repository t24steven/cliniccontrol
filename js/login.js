document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const data = {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value
    };

    console.log('🔐 Intentando login con:', data.email);

    try {
        const response = await fetch('http://localhost:5127/api/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        console.log('📡 Status:', response.status);

        if (!response.ok) {
            const error = await response.json();
            console.log('❌ Error:', error);
            alert('❌ ' + error.message);
            return;
        }

        const result = await response.json();
        console.log('✅ Respuesta exitosa:', result);
        
        if (result.success) {
            // Guardar información del usuario
            localStorage.setItem('userId', result.userId);
            localStorage.setItem('userEmail', result.email);
            localStorage.setItem('userRole', result.role);
            
            console.log('💾 Datos guardados en localStorage');
            console.log('👤 Rol:', result.role);
            
            alert('✅ Login exitoso! Bienvenido ' + result.email);
            
            // Redirigir según el rol
            if (result.role === 'admin') {
                console.log('🚀 Redirigiendo a admin dashboard...');
                window.location.href = 'dashboard-admin.html';
            } else if (result.role === 'doctor') {
                console.log('🚀 Redirigiendo a doctor dashboard...');
                window.location.href = 'dashboard-doctor.html';
            } else if (result.role === 'patient') {
                console.log('🚀 Redirigiendo a patient dashboard...');
                window.location.href = 'dashboard-patient.html';
            } else {
                console.log('🚀 Rol desconocido, redirigiendo a dashboard genérico...');
                window.location.href = 'dashboard.html';
            }
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        console.error('💥 Error completo:', error);
        alert('❌ Error de conexión: ' + error.message);
    }
});
