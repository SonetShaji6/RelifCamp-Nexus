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
                        <a class="nav-link" href="#inventory">Inventory</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#victims">Victims</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#co-worker">Co-Workers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#volunters">Volunteers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#messages">Messages</a>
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



