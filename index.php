<!DOCTYPE html>
<html>

<head>
  <title>Business Rating</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="assets/vendor/raty/jquery.raty.js"></script>

  <style>
    body {
      background-color: #f5f7fb;
    }

    .card {
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .table th {
      background-color: #f1f3f6;
    }

    .modal-content {
      border-radius: 10px;
    }

    h3 {
      font-weight: 600;
    }
  </style>
</head>

<body class="container py-5">

  <!-- HEADER -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Business Listing</h3>
    <button class="btn btn-primary px-4" id="addBusiness">+ Add Business</button>
  </div>

  <!-- CARD -->
  <div class="card p-3">
    <table class="table table-hover table-striped align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Address</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Rating</th>
          <th class="text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="businessTable"></tbody>
    </table>
  </div>

  <!-- BUSINESS MODAL -->
  <div class="modal fade" id="businessModal">
    <div class="modal-dialog modal-dialog-centered">
      <form id="businessForm" class="modal-content">
        <input type="hidden" name="id">

        <div class="modal-header">
          <h5 class="modal-title">Add Business</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input class="form-control mb-3" name="name" placeholder="Business Name" required>
          <input class="form-control mb-3" name="address" placeholder="Address">
          <input class="form-control mb-3" name="phone" placeholder="Phone" required maxlength="10">
          <input class="form-control mb-3" name="email" placeholder="Email" required>
        </div>

        <div class="modal-footer">
          <button class="btn btn-success w-100">Save Business</button>
        </div>
      </form>
    </div>
  </div>

  <!-- RATING MODAL -->
  <div class="modal fade" id="ratingModal">
    <div class="modal-dialog modal-dialog-centered">
      <form id="ratingForm" class="modal-content">
        <input type="hidden" name="business_id">

        <div class="modal-header">
          <h5 class="modal-title">Submit Rating</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input class="form-control mb-3" name="name" placeholder="Your Name" required>
          <input class="form-control mb-3" name="email" placeholder="Email" required>
          <input class="form-control mb-3" name="phone" placeholder="Phone" required maxlength="10">

          <label class="mb-2 fw-semibold">Rating:</label>
          <div id="userRating"></div>
          <!-- Hidden value -->
          <input type="hidden" id="rating_value" name="rating">


        </div>

        <div class="modal-footer">
          <button class="btn btn-primary w-100">Submit Rating</button>
        </div>
      </form>
    </div>
  </div>

  <script src="assets/js/business.js"></script>
  <script src="assets/js/rating.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>