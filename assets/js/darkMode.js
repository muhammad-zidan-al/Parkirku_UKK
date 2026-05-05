const darkModeToggle = document.getElementById('darkModeToggle');
const darkModeIcon = document.getElementById('darkModeIcon');
const body = document.body;

// load awal
if (localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark-theme');
    darkModeIcon.classList.remove('fa-moon');
    darkModeIcon.classList.add('fa-sun');
}

// klik toggle
darkModeToggle.addEventListener('click', function (e) {
    e.preventDefault();

    body.classList.toggle('dark-theme');

    if (body.classList.contains('dark-theme')) {
        localStorage.setItem('theme', 'dark');

        darkModeIcon.classList.remove('fa-moon');
        darkModeIcon.classList.add('fa-sun');

    } else {
        localStorage.setItem('theme', 'light');

        darkModeIcon.classList.remove('fa-sun');
        darkModeIcon.classList.add('fa-moon');
    }
});