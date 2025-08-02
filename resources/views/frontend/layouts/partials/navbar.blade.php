    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route ('frontend.index') }}">IrvAwareness</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route ('frontend.index') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route ('frontend.the-impact.index') }}">The Impact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route ('frontend.real-stories.index') }}">Real Stories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route ('frontend.parental-guide.index') }}">Parental Guide</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route ('frontend.taken-action.index') }}">Taken Action</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route ('frontend.contact-resources.index') }}">Contact/Resources</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>