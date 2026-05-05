const container = document.getElementById('container');
const registerBtn = document.getElementById('register');
const loginBtn = document.getElementById('login');

registerBtn.addEventListener('click', () => {
    container.classList.add("active");
});


// 1. Fitur Show/Hide Password
// Menambahkan icon mata secara dinamis ke input password
const passwordInput = document.getElementById('pass');
if (passwordInput) {
    // Bungkus input dalam div relatif untuk posisi icon
    const wrapper = document.createElement('div');
    wrapper.style.position = 'relative';
    wrapper.style.width = '100%';
    passwordInput.parentNode.insertBefore(wrapper, passwordInput);
    wrapper.appendChild(passwordInput);

    // Tambahkan icon
    const eyeIcon = document.createElement('i');
    eyeIcon.className = 'bi bi-eye-slash';
    eyeIcon.style.cssText = `
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
        z-index: 10;
    `;
    wrapper.appendChild(eyeIcon);

    eyeIcon.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.classList.toggle('bi-eye');
        eyeIcon.classList.toggle('bi-eye-slash');
    });
}

// 2. Loading State & Anti-Empty Validation
const loginForm = document.querySelector('form');
const loginBtnSubmit = loginForm.querySelector('button[name="login"]');

loginForm.addEventListener('submit', function(e) {
    const username = document.getElementById('username').value.trim();
    const password = passwordInput.value.trim();

    // Validasi sederhana sebelum kirim
    if (username === "" || password === "") {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Username dan Password tidak boleh kosong!',
            confirmButtonColor: '#4e73df'
        });
        return;
    }

    // Efek Loading pada tombol
    loginBtnSubmit.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...`;
    loginBtnSubmit.style.opacity = '0.5';
    loginBtnSubmit.style.pointerEvents = 'none';
});

// 3. Auto-Focus Username
window.onload = () => {
    document.getElementById('username').focus();
};

// Tambahkan partikel ke background secara dinamis
const createParticles = () => {
    const bg = document.querySelector('.toggle-container');
    for (let i = 0; i < 15; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        const size = Math.random() * 5 + 2 + 'px';
        particle.style.cssText = `
            position: absolute;
            width: ${size};
            height: ${size};
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            top: ${Math.random() * 100}%;
            left: ${Math.random() * 100}%;
            animation: float ${Math.random() * 10 + 5}s infinite ease-in-out;
            pointer-events: none;
        `;
        bg.appendChild(particle);
    }
};

// Tambahkan CSS Animasi ke Head
const style = document.createElement('style');
style.innerHTML = `
    @keyframes float {
        0%, 100% { transform: translateY(0) translateX(0); }
        50% { transform: translateY(-20px) translateX(10px); }
    }
    .input-error { border: 1px solid #e74a3b !important; animation: shake 0.2s; }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
`;
document.head.appendChild(style);
createParticles();

//efek shadow di box input
const inputs = document.querySelectorAll('input');

inputs.forEach(input => {
    input.addEventListener('input', () => {
        // Jika input tidak kosong, beri sedikit shadow biru
        if (input.value.trim() !== "") {
            input.style.boxShadow = "0 0 5px rgba(78, 115, 223, 0.5)";
            input.classList.remove('input-error');
        } else {
            input.style.boxShadow = "none";
        }
    });
});

// Efek pada Tombol (Hover & Click)
const allButtons = document.querySelectorAll('button');

allButtons.forEach(btn => {
    btn.addEventListener('mouseenter', () => {
        btn.style.transform = "scale(1.05)";
        btn.style.transition = "all 0.3s ease";
    });
    
    btn.addEventListener('mouseleave', () => {
        btn.style.transform = "scale(1)";
    });

    btn.addEventListener('mousedown', () => {
        btn.style.transform = "scale(0.95)";
    });
});

