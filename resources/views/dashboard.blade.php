<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lost & Found - Find Your Belongings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
  <!-- Navigation -->
  <nav class=" navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="/">
        <i class="fas fa-search me-2"></i>Lost & Found
      </a>
      <div class="navbar-nav ms-auto">
        <a class="nav-link active" href="/">Home</a>
        <a class="nav-link" href="{{ route('items.create') }}">Report Item</a>
        <a class="nav-link" href="{{ route('items.search') }}">Search</a>
        @auth
        <!-- Show when user is logged in -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                  <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
              </form>
            </li>
          </ul>
        </li>
        @else
        <!-- Show when user is not logged in -->
        <a class="nav-link" href="/login">Login</a>
        <a class="nav-link" href="/register">Register</a>
        @endauth
      </div>
    </div>
  </nav>

  <!-- Search Section -->
  <div class="search-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="card">
            <div class="card-body p-4">
              <h5 class="card-title mb-3 text-center">
                <i class="fas fa-search me-2 text-primary"></i>Find Lost & Found Items
              </h5>
              <form action="{{ route('items.search') }}" method="GET">
                <div class="row g-3 align-items-end">
                  <div class="col-md-4">
                    <label class="form-label fw-bold">Search Items</label>
                    <input type="text" name="q" class="form-control" placeholder="Enter item name, description..."
                      value="{{ request('q') }}">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label fw-bold">Item Type</label>
                    <select name="type" class="form-select">
                      <option value="">All Types</option>
                      <option value="lost">Lost Items</option>
                      <option value="found">Found Items</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category" class="form-select">
                      <option value="">All Categories</option>
                      <option value="Electronics">Electronics</option>
                      <option value="Jewelry">Jewelry</option>
                      <option value="Documents">Documents</option>
                      <option value="Clothing">Clothing</option>
                      <option value="Bags">Bags & Wallets</option>
                      <option value="Keys">Keys</option>
                      <option value="Books">Books</option>
                      <option value="Other">Other</option>
                    </select>
                  </div>
                  <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                      <i class="fas fa-search me-1"></i> Search
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Hero Section -->
  <div class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 hero-content">
          <h1 class="hero-title display-4 fw-bold mb-4">Find What's Lost, Return What's Found</h1>
          <p class="lead mb-4">Join our community in helping reunite people with their lost belongings. Every item
            returned brings a smile back.</p>
          <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('items.create') }}" class="btn btn-report">
              <i class="fas fa-plus me-2"></i>Report an Item
            </a>
            <a href="#found-items" class="btn btn-outline-light">
              <i class="fas fa-search me-2"></i>Browse Found Items
            </a>
          </div>
        </div>
        <div class="col-lg-6 hero-content">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="stat-card lost">
                <div class="stat-number text-danger">
                  {{ $lostItems->count() }}
                </div>
                <div class="stat-label">Items Lost</div>
                <small class="text-muted">Waiting to be found</small>
                <div class="mt-3">
                  <i class="fas fa-search fa-2x text-danger"></i>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="stat-card found">
                <div class="stat-number text-success">
                  {{ $foundItems->count() }}
                </div>
                <div class="stat-label">Items Found</div>
                <small class="text-muted">Looking for owners</small>
                <div class="mt-3">
                  <i class="fas fa-check fa-2x text-success"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Found Items Section -->
  <div class="container" id="found-items">
    <div class="row mb-5">
      <div class="col-12">
        <h2 class="section-title">
          <i class="fas fa-check-circle me-2 text-success"></i>Recently Found Items
        </h2>
        <p class="text-muted mb-4">These items have been found and are waiting to be claimed by their owners.</p>

        @if($foundItems->count() > 0)
        <div class="row">
          @foreach($foundItems as $item)
          <div class="col-lg-4 col-md-6">
            <div class="card item-card found">
              <div class="item-image-container">
                @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" class="item-image" alt="{{ $item->title }}">
                @else
                <div class="item-image bg-light d-flex align-items-center justify-content-center">
                  <i class="fas fa-image fa-4x text-muted"></i>
                </div>
                @endif
                <div class="item-type-badge found">
                  <i class="fas fa-check me-1"></i>Found
                </div>
              </div>
              <div class="card-body">
                <span class="item-category">{{ $item->category }}</span>
                <h5 class="card-title">{{ Str::limit($item->title, 40) }}</h5>
                <p class="card-text text-muted">
                  {{ Str::limit($item->description, 120) }}
                </p>

                <div class="item-details">
                  <div class="item-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    <strong>Location:</strong> {{ $item->location }}
                  </div>
                  <div class="item-detail">
                    <i class="fas fa-calendar"></i>
                    <strong>Date Found:</strong> {{ $item->date_lost_found->format('M d, Y') }}
                  </div>
                  <div class="item-detail">
                    <i class="fas fa-user"></i>
                    <strong>Found by:</strong> {{ $item->contact_name }}
                  </div>
                </div>

                <a href="{{ route('items.show', $item->id) }}" class="btn btn-view">
                  <i class="fas fa-eye me-2"></i>View Details
                </a>
              </div>
            </div>
          </div>

          <!-- Item Modal -->
          <div class="modal fade" id="itemModal{{ $item->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">{{ $item->title }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
                    <div class="col-md-6">
                      @if($item->image)
                      <img src="{{ asset('storage/' . $item->image) }}" class="img-fluid rounded"
                        alt="{{ $item->title }}">
                      @else
                      <div class="bg-light rounded d-flex align-items-center justify-content-center"
                        style="height: 200px;">
                        <i class="fas fa-image fa-3x text-muted"></i>
                      </div>
                      @endif
                    </div>
                    <div class="col-md-6">
                      <div class="mb-3">
                        <span class="badge bg-primary">{{ $item->category }}</span>
                        <span class="badge bg-success ms-1">Found Item</span>
                      </div>
                      <p><strong>Description:</strong></p>
                      <p class="text-muted">{{ $item->description }}</p>

                      <div class="item-details mt-3">
                        <div class="item-detail">
                          <i class="fas fa-map-marker-alt"></i>
                          <strong>Location:</strong> {{ $item->location }}
                        </div>
                        <div class="item-detail">
                          <i class="fas fa-calendar"></i>
                          <strong>Date Found:</strong> {{ $item->date_lost_found->format('F d, Y') }}
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="contact-info mt-4 p-3 bg-light rounded">
                    <h6><i class="fas fa-user-circle me-2"></i>Contact Information</h6>
                    <div class="row">
                      <div class="col-md-6">
                        <strong>Name:</strong> {{ $item->contact_name }}
                      </div>
                      <div class="col-md-6">
                        <strong>Email:</strong> {{ $item->contact_email }}
                      </div>
                      @if($item->contact_phone)
                      <div class="col-md-6 mt-2">
                        <strong>Phone:</strong> {{ $item->contact_phone }}
                      </div>
                      @endif
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <a href="mailto:{{ $item->contact_email }}" class="btn btn-primary">
                    <i class="fas fa-envelope me-2"></i>Contact Finder
                  </a>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        @else
        <div class="no-items">
          <i class="fas fa-search"></i>
          <h3>No Found Items Yet</h3>
          <p class="mb-4">Be the first to report a found item and help someone reunite with their belongings.</p>
          <a href="{{ route('items.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus me-2"></i>Report First Found Item
          </a>
        </div>
        @endif
      </div>
    </div>

    <!-- Lost Items Section -->
    <div class="row mb-5">
      <div class="col-12">
        <h2 class="section-title">
          <i class="fas fa-search me-2 text-danger"></i>Recently Lost Items
        </h2>
        <p class="text-muted mb-4">Help these people find their lost belongings.</p>

        @if($lostItems->count() > 0)
        <div class="row">
          @foreach($lostItems->take(6) as $item)
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card item-card lost">
              <div class="item-image-container">
                @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" class="item-image" alt="{{ $item->title }}">
                @else
                <div class="item-image bg-light d-flex align-items-center justify-content-center">
                  <i class="fas fa-image fa-4x text-muted"></i>
                </div>
                @endif
                <div class="item-type-badge lost">
                  <i class="fas fa-search me-1"></i>Lost
                </div>
              </div>
              <div class="card-body">
                <span class="item-category">{{ $item->category }}</span>
                <h5 class="card-title">{{ Str::limit($item->title, 40) }}</h5>
                <p class="card-text text-muted">
                  {{ Str::limit($item->description, 100) }}
                </p>

                <div class="item-details">
                  <div class="item-detail">
                    <i class="fas fa-map-marker-alt"></i>
                    {{ $item->location }}
                  </div>
                  <div class="item-detail">
                    <i class="fas fa-calendar"></i>
                    {{ $item->date_lost_found->format('M d, Y') }}
                  </div>
                </div>

                <a href="{{ route('items.show', $item->id) }}" class="btn btn-view">
                  <i class="fas fa-eye me-2"></i>View Details
                </a>

              </div>
            </div>
          </div>
          @endforeach
        </div>
        @else
        <div class="no-items">
          <i class="fas fa-search"></i>
          <h3>No Lost Items Reported</h3>
          <p>If you've lost something, be the first to report it.</p>
        </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Features Section -->
  <div class="features-section">
    <div class="container">
      <div class="row text-center mb-5">
        <div class="col-12">
          <h2 class="section-title">How It Works</h2>
          <p class="text-muted">Simple steps to reunite with your belongings</p>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-plus"></i>
            </div>
            <h4>Report Item</h4>
            <p>Report your lost item or a found item with details and photos to help with identification.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-search"></i>
            </div>
            <h4>Search & Browse</h4>
            <p>Browse through found items or search for specific lost items in our community database.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-handshake"></i>
            </div>
            <h4>Get Reunited</h4>
            <p>Contact the finder or owner through provided contact information to arrange return.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light py-4">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h5><i class="fas fa-search me-2"></i>Lost & Found</h5>
          <p class="mb-0">Helping reunite people with their belongings since 2025.</p>
        </div>
        <div class="col-md-6 text-md-end">
          <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Report an Item
          </a>
        </div>
      </div>
      <hr class="my-3">
      <div class="text-center">
        <p class="mb-0">&copy; 2025 Lost & Found System. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });

  // Initialize all modals
  document.addEventListener('DOMContentLoaded', function() {
    var modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
      new bootstrap.Modal(modal);
    });
  });
  </script>
</body>

</html>