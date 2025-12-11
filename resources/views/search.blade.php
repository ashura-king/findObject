<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Results - Lost & Found</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('dashboard') }}">
        <i class="fas fa-search me-2"></i>Lost & Found
      </a>
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="nav-link" href="{{ route('items.create') }}">Report Item</a>
      </div>
    </div>
  </nav>

  <div class="search-header">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h1 class="display-5 fw-bold">Search Results</h1>

          <!-- Search Form -->
          <form action="{{ route('items.search') }}" method="GET" class="mt-4">
            <div class="row g-3">
              <div class="col-md-4">
                <input type="text" name="q" class="form-control form-control-lg" placeholder="Search items..."
                  value="{{ $query ?? '' }}">
              </div>
              <div class="col-md-3">
                <select name="type" class="form-select form-select-lg">
                  <option value="">All Types</option>
                  <option value="lost" {{ ($type ?? '') == 'lost' ? 'selected' : '' }}>Lost Items</option>
                  <option value="found" {{ ($type ?? '') == 'found' ? 'selected' : '' }}>Found Items</option>
                </select>
              </div>
              <div class="col-md-3">
                <select name="category" class="form-select form-select-lg">
                  <option value="">All Categories</option>
                  <option value="Electronics" {{ ($category ?? '') == 'Electronics' ? 'selected' : '' }}>Electronics
                  </option>
                  <option value="Jewelry" {{ ($category ?? '') == 'Jewelry' ? 'selected' : '' }}>Jewelry</option>
                  <option value="Documents" {{ ($category ?? '') == 'Documents' ? 'selected' : '' }}>Documents</option>
                  <option value="Clothing" {{ ($category ?? '') == 'Clothing' ? 'selected' : '' }}>Clothing</option>
                  <option value="Bags" {{ ($category ?? '') == 'Bags' ? 'selected' : '' }}>Bags & Wallets</option>
                  <option value="Keys" {{ ($category ?? '') == 'Keys' ? 'selected' : '' }}>Keys</option>
                  <option value="Books" {{ ($category ?? '') == 'Books' ? 'selected' : '' }}>Books</option>
                  <option value="Other" {{ ($category ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
              </div>
              <div class="col-md-2">
                <button type="submit" class="btn btn-light btn-lg w-100">
                  <i class="fas fa-search"></i> Search
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <!-- Search Statistics -->
    <div class="search-stats">
      <div class="row align-items-center">
        <div class="col-md-8">
          <h4 class="mb-0">
            @if($query || $type || $category)
            Found {{ $items->count() }} items matching your search
            @if($query)
            for "<strong>{{ $query }}</strong>"
            @endif
            @else
            Showing all {{ $items->count() }} items
            @endif
          </h4>
        </div>
        <div class="col-md-4 text-end">
          <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
          </a>
        </div>
      </div>
    </div>

    @if($items->count() > 0)
    <div class="row">
      @foreach($items as $item)
      <div class="col-lg-4 col-md-6">
        <div class="card item-card {{ $item->type }}">
          @if($item->image)
          <img src="{{ asset('storage/' . $item->image) }}" class="item-image" alt="{{ $item->title }}">
          @else
          <div class="item-image bg-light d-flex align-items-center justify-content-center">
            <i class="fas fa-image fa-3x text-muted"></i>
          </div>
          @endif
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <span class="badge {{ $item->type == 'lost' ? 'badge-lost' : 'badge-found' }} text-white">
                {{ ucfirst($item->type) }}
              </span>
              <span class="badge bg-secondary">{{ $item->category }}</span>
            </div>
            <h5 class="card-title">{{ $item->title }}</h5>
            <p class="card-text text-muted">
              {{ Str::limit($item->description, 100) }}
            </p>
            <div class="item-details">
              <small class="text-muted">
                <i class="fas fa-map-marker-alt me-1"></i>{{ $item->location }}<br>
                <i class="fas fa-calendar me-1"></i>{{ $item->date_lost_found->format('M d, Y') }}<br>
                <i class="fas fa-user me-1"></i>{{ $item->contact_name }}
              </small>
            </div>
            <div class="mt-3">
              <button class="btn btn-primary btn-sm w-100" data-bs-toggle="modal"
                data-bs-target="#itemModal{{ $item->id }}">
                <i class="fas fa-eye me-1"></i>View Details
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Item Modal -->
      <div class="modal fade" id="itemModal{{ $item->id }}" tabindex="-1"
        aria-labelledby="itemModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="itemModalLabel{{ $item->id }}">{{ $item->title }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6">
                  @if($item->image)
                  <img src="{{ asset('storage/' . $item->image) }}" class="img-fluid rounded" alt="{{ $item->title }}">
                  @else
                  <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="fas fa-image fa-3x text-muted"></i>
                  </div>
                  @endif
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <span class="badge bg-primary">{{ $item->category }}</span>
                    <span class="badge {{ $item->type == 'found' ? 'bg-success' : 'bg-danger' }} ms-1">
                      {{ $item->type == 'found' ? 'Found Item' : 'Lost Item' }}
                    </span>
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
                      <strong>Date {{ $item->type == 'found' ? 'Found' : 'Lost' }}:</strong>
                      {{ $item->date_lost_found->format('F d, Y') }}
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
              <a href="mailto:{{ $item->contact_email }}?subject=Regarding your {{ $item->type }} item: {{ $item->title }}"
                class="btn btn-primary">
                <i class="fas fa-envelope me-2"></i>Contact {{ $item->type == 'found' ? 'Finder' : 'Owner' }}
              </a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div class="text-center py-5">
      <i class="fas fa-search fa-4x text-muted mb-3"></i>
      <h3>No items found</h3>
      <p class="text-muted">
        @if($query || $type || $category)
        Try adjusting your search criteria or <a href="{{ route('items.search') }}">browse all items</a>.
        @else
        No items have been reported yet. <a href="{{ route('items.create') }}">Be the first to report an item!</a>
        @endif
      </p>
      <a href="{{ route('items.create') }}" class="btn btn-primary mt-3">
        <i class="fas fa-plus me-2"></i>Report New Item
      </a>
    </div>
    @endif
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Initialize modals
  document.addEventListener('DOMContentLoaded', function() {
    var modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
      new bootstrap.Modal(modal);
    });
  });
  </script>
</body>

</html>