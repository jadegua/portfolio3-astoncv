// Script to make the password visible when the user holds down the mouse button
document.addEventListener('DOMContentLoaded', () => {
    // Select the password input field and the toggle button
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    // When the mouse button is pressed and held, change the input type to text to show the password
    toggle.addEventListener('mousedown', () => {
        password.type = 'text';
    });
    // When the mouse button is released, change the input back to password to hide the password
    toggle.addEventListener('mouseup', () => {
        password.type = 'password';
    });
    // if the mouse cursor leaves the button area, even while the button is held, the password is hidden
    toggle.addEventListener('mouseleave', () => {
        password.type = 'password';
    });
});