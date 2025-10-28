import './bootstrap';

document.getElementById('contactForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    document.querySelectorAll('.error').forEach(el => el.textContent = '');
    document.getElementById('success-message').textContent = '';

    const formData = new FormData(this);

    try {
        const response = await axios.post("/contact", formData);

        document.getElementById('success-message').textContent = 'Форма успешно отправлена!';
        this.reset();
    } catch (error) {
        if (error.response && error.response.status === 422) {
            const errors = error.response.data.errors;
            for (let key in errors) {
                const el = document.getElementById(`error-${key}`);
                if (el) el.textContent = errors[key][0];
            }
        } else {
            alert('Произошла ошибка при отправке формы.');
        }
    }
});
