<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $item->title }} - Lost & Found</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  @vite(['resources/css/app.css', 'resources/js/app.js']);
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="/">
        <i class="fas fa-search me-2"></i>Lost & Found
      </a>
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="nav-link" href="{{ route('items.create') }}">Report Item</a>
        <a class="nav-link" href="{{ route('items.search') }}">Search</a>
      </div>
    </div>
  </nav>

  <div class="item-header">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-8">
          <h1 class="display-5 fw-bold">{{ $item->title }}</h1>
          <p class="lead mb-0">
            <span class="badge bg-{{ $item->type == 'found' ? 'success' : 'danger' }} me-2">
              {{ ucfirst($item->type) }} Item
            </span>
            <span class="badge bg-primary">{{ $item->category }}</span>
          </p>
        </div>
        <div class="col-md-4 text-end">
          <a href="{{ route('dashboard') }}" class="btn btn-light">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="container my-5">
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="detail-card">
          @if($item->image)
          <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}"
            style="max-height: 400px; object-fit: cover;">
          @else
          <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
            <i class="fas fa-image fa-5x text-muted"></i>
          </div>
          @endif
        </div>
      </div>

      <div class="col-lg-6">
        <div class="detail-card">
          <div class="card-body p-4">
            <h4 class="card-title mb-3">Item Details</h4>

            <div class="mb-4">
              <h5>Description</h5>
              <p class="text-muted">{{ $item->description }}</p>
            </div>

            <div class="row mb-4">
              <div class="col-md-6">
                <h6><i class="fas fa-map-marker-alt text-primary me-2"></i>Location</h6>
                <p class="text-muted">{{ $item->location }}</p>
              </div>
              <div class="col-md-6">
                <h6><i class="fas fa-calendar text-primary me-2"></i>Date
                  {{ $item->type == 'found' ? 'Found' : 'Lost' }}</h6>
                <p class="text-muted">{{ $item->date_lost_found->format('F j, Y') }}</p>
              </div>
            </div>

            <div class="contact-info bg-light p-4 rounded">
              <h5 class="mb-3">
                <i class="fas fa-user-circle text-primary me-2"></i>
                Contact Information
              </h5>
              <div class="row">
                <div class="col-md-6 mb-2">
                  <strong>Name:</strong><br>
                  {{ $item->contact_name }}
                </div>
                <div class="col-md-6 mb-2">
                  <strong>Email:</strong><br>
                  {{ $item->contact_email }}
                </div>
                @if($item->contact_phone)
                <div class="col-md-6 mb-2">
                  <strong>Phone:</strong><br>
                  {{ $item->contact_phone }}
                </div>
                @endif
              </div>
            </div>

            <div class="mt-4">
              <a href="mailto:{{ $item->contact_email }}?subject=Regarding your {{ $item->type }} item: {{ $item->title }}"
                class="btn btn-primary btn-lg me-3">
                <i class="fas fa-envelope me-2"></i>
                Contact {{ $item->type == 'found' ? 'Finder' : 'Owner' }}
              </a>
              <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-search me-2"></i>Browse More Items
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>