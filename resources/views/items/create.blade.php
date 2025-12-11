<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Report Item - Lost & Found</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<style>
:root {
  --primary-color: #3498db;
  --primary-dark: #2980b9;
  --secondary-color: #2c3e50;
  --success-color: #27ae60;
  --danger-color: #e74c3c;
}

body {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.navbar {
  background: var(--secondary-color) !important;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.navbar-brand {
  font-weight: 700;
  font-size: 1.5rem;
}

.form-container {
  background: white;
  border-radius: 20px;
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  margin: 2rem 0;
}

.form-header {
  background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
  color: white;
  padding: 2rem;
  text-align: center;
}

.form-header h3 {
  margin: 0;
  font-weight: 600;
}

.form-header i {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  display: block;
}

.form-body {
  padding: 2.5rem;
}

.form-label {
  font-weight: 600;
  color: var(--secondary-color);
  margin-bottom: 0.5rem;
}

.form-control,
.form-select {
  border: 2px solid #e9ecef;
  border-radius: 10px;
  padding: 0.75rem 1rem;
  transition: all 0.3s ease;
}

.form-control:focus,
.form-select:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.btn-primary {
  background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
  border: none;
  padding: 1rem 2rem;
  border-radius: 10px;
  font-weight: 600;
  font-size: 1.1rem;
  transition: all 0.3s ease;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

.btn-secondary {
  background: #6c757d;
  border: none;
  padding: 1rem 2rem;
  border-radius: 10px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-secondary:hover {
  background: #5a6268;
  transform: translateY(-2px);
}

.section-divider {
  border: none;
  height: 2px;
  background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
  margin: 2rem 0;
}

.contact-section h5 {
  color: var(--secondary-color);
  font-weight: 600;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
}

.contact-section h5 i {
  margin-right: 0.5rem;
  color: var(--primary-color);
}

.file-upload {
  position: relative;
  overflow: hidden;
}

.file-upload-label {
  display: block;
  padding: 1rem;
  border: 2px dashed #dee2e6;
  border-radius: 10px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
}

.file-upload-label:hover {
  border-color: var(--primary-color);
  background: rgba(52, 152, 219, 0.05);
}

.file-upload-label i {
  font-size: 2rem;
  color: var(--primary-color);
  margin-bottom: 0.5rem;
  display: block;
}

.file-input {
  position: absolute;
  left: -9999px;
}

.required-star {
  color: var(--danger-color);
}

.form-note {
  background: #f8f9fa;
  border-left: 4px solid var(--primary-color);
  padding: 1rem;
  border-radius: 5px;
  margin-bottom: 1.5rem;
}

.form-note p {
  margin: 0;
  color: #6c757d;
  font-size: 0.9rem;
}
</style>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('dashboard') }}">
        <i class="fas fa-search me-2"></i>Lost & Found
      </a>
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="{{ route('dashboard') }}">
          <i class="fas fa-home me-1"></i>Dashboard
        </a>
        <a class="nav-link active" href="{{ route('items.create') }}">
          <i class="fas fa-plus me-1"></i>Report Item
        </a>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="form-container">

          <div class="form-header">
            <i class="fas fa-plus-circle"></i>
            <h3>Report Lost or Found Item</h3>
            <p class="mb-0">Help reunite people with their belongings</p>
          </div>


          <div class="form-body">
            <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
              @csrf



              @if($errors->any())
              <div class="alert alert-danger">
                <h5><i class="fas fa-exclamation-triangle"></i> Validation Errors:</h5>
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
              @endif

              @if(session('error'))
              <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
              </div>
              @endif

              @if(session('success'))
              <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
              </div>
              @endif

              <!-- Item Type -->
              <div class="row mb-4">
                <div class="col-12">
                  <label for="type" class="form-label">
                    Item Type <span class="required-star">*</span>
                  </label>
                  <select class="form-select" id="type" name="type" required>
                    <option value="">Select whether you lost or found an item</option>
                    <option value="lost">🚨 I Lost an Item</option>
                    <option value="found">🎯 I Found an Item</option>
                  </select>
                </div>
              </div>

              <!-- Item Details -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="title" class="form-label">
                    Item Title <span class="required-star">*</span>
                  </label>
                  <input type="text" class="form-control" id="title" name="title"
                    placeholder="e.g., Black iPhone 13, Blue Wallet" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="category" class="form-label">
                    Category <span class="required-star">*</span>
                  </label>
                  <select class="form-select" id="category" name="category" required>
                    <option value="">Select Category</option>
                    <option value="Electronics">📱 Electronics</option>
                    <option value="Jewelry">💎 Jewelry</option>
                    <option value="Documents">📄 Documents</option>
                    <option value="Clothing">👕 Clothing</option>
                    <option value="Bags">🎒 Bags & Wallets</option>
                    <option value="Keys">🔑 Keys</option>
                    <option value="Books">📚 Books</option>
                    <option value="Other">📦 Other</option>
                  </select>
                </div>
              </div>

              <!-- Description -->
              <div class="mb-3">
                <label for="description" class="form-label">
                  Description <span class="required-star">*</span>
                </label>
                <textarea class="form-control" id="description" name="description" rows="4"
                  placeholder="Provide detailed description including brand, color, size, distinguishing features, contents, etc."
                  required></textarea>
              </div>

              <!-- Location & Date -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="location" class="form-label">
                    Location <span class="required-star">*</span>
                  </label>
                  <input type="text" class="form-control" id="location" name="location"
                    placeholder="e.g., Main Library, Building A, Parking Lot" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="date_lost_found" class="form-label">
                    Date Lost/Found <span class="required-star">*</span>
                  </label>
                  <input type="date" class="form-control" id="date_lost_found" name="date_lost_found" required>
                </div>
              </div>


              <div class="mb-4">
                <label class="form-label">Item Image</label>
                <div class="file-upload">
                  <input type="file" class="file-input" id="image" name="image" accept="image/*">
                  <label for="image" class="file-upload-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span class="fw-bold">Click to upload image</span>
                    <small class="d-block text-muted">JPEG, PNG, JPG, GIF (Max 2MB)</small>
                  </label>
                </div>
              </div>

              <hr class="section-divider">


              <div class="contact-section">
                <h5>
                  <i class="fas fa-user-circle"></i>
                  Contact Information
                </h5>

                <div class="form-note">
                  <p><i class="fas fa-info-circle me-1"></i> This information will be visible to others so they can
                    contact you about this item.</p>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="contact_name" class="form-label">
                      Your Name <span class="required-star">*</span>
                    </label>
                    <input type="text" class="form-control" id="contact_name" name="contact_name"
                      placeholder="Enter your full name" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="contact_email" class="form-label">
                      Email Address <span class="required-star">*</span>
                    </label>
                    <input type="email" class="form-control" id="contact_email" name="contact_email"
                      placeholder="your.email@example.com" required>
                  </div>
                </div>

                <div class="mb-4">
                  <label for="contact_phone" class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" id="contact_phone" name="contact_phone"
                    placeholder="+63 9123 456 789">
                </div>
              </div>


              <div class=" d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary me-md-2">
                  <i class="fas fa-arrow-left me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-paper-plane me-2"></i>Submit Report
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  document.getElementById('image').addEventListener('change', function(e) {
    const label = document.querySelector('.file-upload-label');
    const fileName = this.files[0] ? this.files[0].name : 'No file chosen';

    if (this.files[0]) {
      label.innerHTML = `
                    <i class="fas fa-check-circle text-success"></i>
                    <span class="fw-bold">${fileName}</span>
                    <small class="d-block text-muted">Click to change image</small>
                `;
      label.style.borderColor = '#28a745';
      label.style.background = 'rgba(40, 167, 69, 0.05)';
    }
  });


  document.getElementById('date_lost_found').valueAsDate = new Date();


  const form = document.querySelector('form');
  form.addEventListener('submit', function(e) {
    const requiredFields = form.querySelectorAll('[required]');
    let valid = true;

    requiredFields.forEach(field => {
      if (!field.value.trim()) {
        field.style.borderColor = '#e74c3c';
        valid = false;
      } else {
        field.style.borderColor = '#28a745';
      }
    });

    if (!valid) {
      e.preventDefault();
      alert('Please fill in all required fields marked with *');
    }
  });
  </script>
</body>

</html>