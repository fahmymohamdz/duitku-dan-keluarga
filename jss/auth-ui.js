
document.querySelectorAll('[data-toggle]').forEach(button => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.toggle);
        if (!input) return;

        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.textContent = show ? 'Sembunyikan' : 'Lihat';
    });
});

const registerForm = document.getElementById('registerForm');

if (registerForm) {
    registerForm.addEventListener('submit', e => {
        const pass = document.getElementById('registerPassword').value;
        const confirm = document.getElementById('confirmPassword').value;

        if (pass !== confirm) {
            e.preventDefault();
            document.getElementById('registerFeedback').textContent =
                'Konfirmasi password belum sama.';
        }
    });
}

document.getElementById('forgotLink')?.addEventListener('click', e => {
    e.preventDefault();
    document.getElementById('loginFeedback').textContent =
        'Fitur lupa password belum tersedia.';
});
