const eyes = document.querySelectorAll('.eye');
const password = document.querySelector('.password');

document.addEventListener('mousemove', (e) => {
    eyes.forEach(eye => {
        const rect = eye.getBoundingClientRect();
        const x = (e.clientX - rect.left) / 20;
        const y = (e.clientY - rect.top) / 20;
        eye.style.transform = `translate(${x}px, ${y}px)`;
    });
});

password.addEventListener('focus', () => {
    eyes.forEach(eye => eye.style.height = "5px");
});

password.addEventListener('blur', () => {
    eyes.forEach(eye => eye.style.height = "30px");
});
