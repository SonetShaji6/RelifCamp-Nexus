document.addEventListener('DOMContentLoaded', function() {
    var header = `
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <a class="navbar-brand" href="#">ReliefCamp Nexus</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="login_page.html">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="requests.php">Camp Details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="donation.html">Donate</a>
                    </li>
                </ul>
            </div>
        </nav>
    `;
    document.getElementById('header').innerHTML = header;
});
