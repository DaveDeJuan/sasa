<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5 animate__animated animate__fadeInUp">
  <h2 class="text-center mb-4">Contact Me</h2>
  <div class="row justify-content-center">
    <div class="col-md-6">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea name="message" rows="4" class="form-control" required></textarea>
        </div>
        <button type="submit" name="send" class="btn btn-primary w-100">Send Message</button>
      </form>

      <?php
        if (isset($_POST['send'])) {
          $name = htmlspecialchars($_POST['name']);
          echo "<div class='alert alert-success mt-3'>Thank you, <b>$name</b>! Your message has been received.</div>";
        }
      ?>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
