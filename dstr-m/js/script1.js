document.getElementById('campLogin').style.display = 'block';
document.getElementById('adminLogin').style.display = 'none';

function showLoginOption(option) {
    document.getElementById('adminLogin').style.display = 'none';
    document.getElementById('campLogin').style.display = 'none';

    if (option === 'admin') {
        document.getElementById('adminLogin').style.display = 'block';
    } else if (option === 'camp') {
        document.getElementById('campLogin').style.display = 'block';
    }
}