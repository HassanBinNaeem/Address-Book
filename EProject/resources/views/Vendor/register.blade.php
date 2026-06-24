@extends('user.layout')

@section('content')
<div class="py-5" style="min-height: 100vh; background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <div class="card shadow-lg rounded-4 overflow-hidden border-0">
          <!-- Card Header with Branding -->
          <div class="card-header bg-white border-0 pt-4 pb-0">
            <div class="text-center mb-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#28a745" class="bi bi-shop" viewBox="0 0 16 16">
                <path d="M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.371 2.371 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976l2.61-3.045zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0zM1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1V9a.5.5 0 0 1 .5-.5zM4 15h3v-5H4v5zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3zm3 0h-2v3h2v-3z"/>
              </svg>
              <h2 class="mt-2 mb-0 fw-bold text-success">Vendor Portal</h2>
              <p class="text-muted">Manage your business with us</p>
            </div>

            <!-- Nav tabs -->
            <ul class="nav nav-pills nav-justified mb-4" role="tablist" style="background-color: #f1f8ff; border-radius: 50px; padding: 5px;">
              <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
                  <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">
                  <i class="bi bi-person-plus me-2"></i>Register
                </button>
              </li>
            </ul>
          </div>

          <!-- Card Body -->
          <div class="card-body px-4 px-md-5 pt-3 pb-4">
            <!-- Tab panes -->
            <div class="tab-content">
              <!-- Login Tab -->
              <div class="tab-pane fade show active" id="login" role="tabpanel">
                <form method="post" action="/vendorlogin">
                  @csrf
                  <div class="mb-3">
                    <label for="vendor_email" class="form-label fw-medium">Email address</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                      <input type="email" class="form-control" id="vendor_email" name="email" placeholder="your@email.com" required>
                    </div>
                  </div>
                  <div class="mb-4">
                    <label for="vendor_password" class="form-label fw-medium">Password</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                      <input type="password" class="form-control" id="vendor_password" name="password" placeholder="••••••••" required>
                      <button class="btn btn-outline-secondary toggle-password" type="button">
                        <i class="bi bi-eye"></i>
                      </button>
                    </div>
                    <div class="text-end mt-2">
                      <a href="#" class="text-decoration-none text-success small">Forgot password?</a>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-pill">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                  </button>
                </form>
                <div class="text-center mt-4">
                  <p class="text-muted mb-2">Or login with</p>
                  <div class="d-flex justify-content-center gap-3">
                    <button class="btn btn-outline-primary rounded-circle p-2">
                      <i class="bi bi-google"></i>
                    </button>
                    <button class="btn btn-outline-primary rounded-circle p-2">
                      <i class="bi bi-facebook"></i>
                    </button>
                    <button class="btn btn-outline-primary rounded-circle p-2">
                      <i class="bi bi-linkedin"></i>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Register Tab -->
              <div class="tab-pane fade" id="register" role="tabpanel">
                <form method="POST" action="/addvendor" enctype="multipart/form-data">
                  @csrf
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label for="name" class="form-label fw-medium">Vendor Name</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-shop text-muted"></i></span>
                        <input type="text" class="form-control" id="name" name="VendorName" placeholder="Your business name" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label for="email" class="form-label fw-medium">Email</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" class="form-control" id="email" name="VendorEmail" placeholder="business@email.com" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label for="phone" class="form-label fw-medium">Phone</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-phone text-muted"></i></span>
                        <input type="tel" class="form-control" id="phone" name="VendorPhone" placeholder="+92" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label for="password" class="form-label fw-medium">Password</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button">
                          <i class="bi bi-eye"></i>
                        </button>
                      </div>
                    </div>
                    <div class="col-12">
                      <label for="address" class="form-label fw-medium">Business Address</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-geo-alt text-muted"></i></span>
                        <input type="text" class="form-control" id="address" name="VendorAddress" placeholder="Street, building, etc." required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label for="city" class="form-label fw-medium">City</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-building text-muted"></i></span>
                        <input type="text" class="form-control" id="city" name="VendorCity" placeholder="Your city" required>
                      </div>
                    </div>
                                       <div class="col-md-6">
                      <label for="country" class="form-label fw-medium">Country</label>
                      <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-building text-muted"></i></span>
                        <input type="text" class="form-control" id="country" name="VendorCountry" placeholder="Your country" required>
                      </div>
                    </div>
                   
                    <div class="col-12">
                      <label for="profile" class="form-label fw-medium">Business Logo (Optional)</label>
                      <div class="input-group">
                        <input type="file" class="form-control" id="profile" name="VendorProfilePicture" accept="image/*">
                        <button class="btn btn-outline-secondary" type="button" id="clearFile">
                          <i class="bi bi-x-lg"></i> Clear
                        </button>
                      </div>
                      <div class="form-text">Max file size: 2MB (JPEG, PNG)</div>
                    </div>
                  </div>
                  
                  <div class="form-check mt-3 mb-4">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label small" for="terms">
                      I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                    </label>
                  </div>
                  
                  <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill">
                    <i class="bi bi-person-plus me-2"></i>Register Vendor
                  </button>
                  
                  <div class="alert alert-info mt-4" role="alert">
                    <div class="d-flex">
                      <div class="flex-shrink-0">
                        <i class="bi bi-info-circle-fill text-primary fs-5"></i>
                      </div>
                      <div class="flex-grow-1 ms-3">
                        <h5 class="alert-heading mb-2">Account Approval Required</h5>
                        <p class="mb-0 small">Your registration will be reviewed by our team. You'll receive an email notification once approved (typically within 1-2 business days).</p>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@section('scripts')
<script>
  // Toggle password visibility
  document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', function() {
      const input = this.parentElement.querySelector('input');
      const icon = this.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
      }
    });
  });

  // Clear file input
  document.getElementById('clearFile')?.addEventListener('click', function() {
    document.getElementById('profile').value = '';
  });

  // Phone number formatting
  document.getElementById('phone')?.addEventListener('input', function(e) {
    const x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
    e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
  });
</script>
@endsection
@endsection