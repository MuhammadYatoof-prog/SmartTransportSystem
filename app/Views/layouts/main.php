<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Smart Transport System - Admin Panel' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    
    <?= $this->renderSection('head') ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('transport/dashboard') ?>">
                <i class="fas fa-bus"></i> Smart Transport Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_section ?? '') === 'dashboard' ? 'active' : '' ?>" 
                           href="<?= base_url('transport/dashboard') ?>">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_section ?? '') === 'routes' ? 'active' : '' ?>" 
                           href="<?= base_url('transport/routes') ?>">
                            <i class="fas fa-route"></i> Routes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_section ?? '') === 'drivers' ? 'active' : '' ?>" 
                           href="<?= base_url('transport/drivers') ?>">
                            <i class="fas fa-user-tie"></i> Drivers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_section ?? '') === 'buses' ? 'active' : '' ?>" 
                           href="<?= base_url('transport/buses') ?>">
                            <i class="fas fa-bus"></i> Buses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_section ?? '') === 'fuel' ? 'active' : '' ?>" 
                           href="<?= base_url('transport/fuel') ?>">
                            <i class="fas fa-gas-pump"></i> Fuel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_section ?? '') === 'live-map' ? 'active' : '' ?>" 
                           href="<?= base_url('transport/live-map') ?>">
                            <i class="fas fa-map-marked-alt"></i> Live Map
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> Admin
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid main-content">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Set base URL for JavaScript
        window.baseUrl = '<?= base_url() ?>';
        window.csrfToken = '<?= csrf_token() ?>';
        window.csrfHash = '<?= csrf_hash() ?>';
    </script>
    <script src="<?= base_url('assets/js/data.js') ?>?v=<?= time() ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>?v=<?= time() ?>"></script>
    <script src="<?= base_url('assets/js/map.js') ?>?v=<?= time() ?>"></script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
