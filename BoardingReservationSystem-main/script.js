// ===== User Accounts =====
let users = [
    { username: "admin", password: "1234" }
];

// Load from localStorage if available
if(localStorage.getItem('users')) {
    users = JSON.parse(localStorage.getItem('users'));
}

// ===== Elements =====
const showLoginBtn = document.getElementById('showLoginBtn');
const showRegisterBtn = document.getElementById('showRegisterBtn');
const loginButtonSection = document.getElementById('loginButtonSection');

const loginFormSection = document.getElementById('loginFormSection');
const registerFormSection = document.getElementById('registerFormSection');
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const loginMessage = document.getElementById('loginMessage');
const registerMessage = document.getElementById('registerMessage');

const reservationSection = document.getElementById('reservationSection');
const reservationListSection = document.getElementById('reservationListSection');
const bookingForm = document.getElementById('bookingForm');
const reservationTable = document.getElementById('reservationTable').getElementsByTagName('tbody')[0];

const historySection = document.getElementById('historySection');
const historyTable = document.getElementById('historyTable').getElementsByTagName('tbody')[0];

const logoutSection = document.getElementById('logoutSection');
const logoutBtn = document.getElementById('logoutBtn');
const currentUserDisplay = document.getElementById('currentUserDisplay');

let currentUser = null;

// ===== Show Forms =====
showLoginBtn.addEventListener('click', () => {
    loginFormSection.style.display = 'block';
    registerFormSection.style.display = 'none';
    loginButtonSection.style.display = 'none';
});

showRegisterBtn.addEventListener('click', () => {
    registerFormSection.style.display = 'block';
    loginFormSection.style.display = 'none';
    loginButtonSection.style.display = 'none';
});

// ===== Handle Registration =====
registerForm.addEventListener('submit', function(e){
    e.preventDefault();
    const newUsername = document.getElementById('newUsername').value;
    const newPassword = document.getElementById('newPassword').value;

    if(users.find(u => u.username === newUsername)){
        registerMessage.textContent = "Username already exists!";
        return;
    }

    users.push({ username: newUsername, password: newPassword });
    localStorage.setItem('users', JSON.stringify(users));

    registerMessage.style.color = "green";
    registerMessage.textContent = "Account created! You can now login.";
    registerForm.reset();
});

// ===== Handle Login =====
loginForm.addEventListener('submit', function(e){
    e.preventDefault();
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    const user = users.find(u => u.username === username && u.password === password);
    if(user){
        loginMessage.textContent = "";
        currentUser = username;
        currentUserDisplay.textContent = currentUser;

        loginFormSection.style.display = 'none';
        registerFormSection.style.display = 'none';
        reservationSection.style.display = 'block';
        historySection.style.display = 'block';
        logoutSection.style.display = 'block';

        // Admin sees all reservations table
        if(currentUser === 'admin'){
            reservationListSection.style.display = 'block';
        }

        loadHistory();
        loadAllReservations();
    } else {
        loginMessage.textContent = "Invalid username or password!";
    }
});

// ===== Handle Booking =====
bookingForm.addEventListener('submit', function(e){
    e.preventDefault();
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const room = document.getElementById('room').value;
    const checkin = document.getElementById('checkin').value;
    const checkout = document.getElementById('checkout').value;

    // Save in localStorage
    let reservations = JSON.parse(localStorage.getItem('reservations') || '[]');
    reservations.push({
        user: currentUser,
        name,
        email,
        room,
        checkin,
        checkout
    });
    localStorage.setItem('reservations', JSON.stringify(reservations));

    bookingForm.reset();
    loadHistory();
    loadAllReservations();
});

// ===== Load User History =====
function loadHistory(){
    historyTable.innerHTML = '';
    let reservations = JSON.parse(localStorage.getItem('reservations') || '[]');
    let userReservations = reservations.filter(r => r.user === currentUser);

    userReservations.forEach(r => {
        const row = historyTable.insertRow();
        row.insertCell(0).textContent = r.room;
        row.insertCell(1).textContent = r.checkin;
        row.insertCell(2).textContent = r.checkout;
    });
}

// ===== Load All Reservations (Admin) =====
function loadAllReservations(){
    reservationTable.innerHTML = '';
    let reservations = JSON.parse(localStorage.getItem('reservations') || '[]');
    reservations.forEach(r => {
        const row = reservationTable.insertRow();
        row.insertCell(0).textContent = r.name;
        row.insertCell(1).textContent = r.email;
        row.insertCell(2).textContent = r.room;
        row.insertCell(3).textContent = r.checkin;
        row.insertCell(4).textContent = r.checkout;
        row.insertCell(5).textContent = r.user;
    });
}

// ===== Logout =====
logoutBtn.addEventListener('click', () => {
    currentUser = null;
    loginFormSection.style.display = 'none';
    registerFormSection.style.display = 'none';
    reservationSection.style.display = 'none';
    reservationListSection.style.display = 'none';
    historySection.style.display = 'none';
    logoutSection.style.display = 'none';
    loginButtonSection.style.display = 'block';
});
