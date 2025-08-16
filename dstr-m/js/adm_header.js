document.addEventListener('DOMContentLoaded', function() {
    var header = `
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <a class="navbar-brand" href="#" style="margin-right: 100px;">RelifeCamp Nexus</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#camps">Camps</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#officers">Officers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#donation">Donations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#requests">Requests</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#message">Messages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link logout" href="logout.php" style="border: 1px solid bisque; color: bisque;">Logout</a>
                    </li>
                </ul>
            </div>
        </nav>
    `;
    document.getElementById('header').innerHTML = header;
});
