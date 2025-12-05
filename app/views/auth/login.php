<div class="row justify-content-center">
    <div class="col-12 col-sm-8 col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-center mb-3">Login</h5>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post" action="">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input
                          type="text"
                          name="username"
                          class="form-control"
                          required
                          autocomplete="username"
                        >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input
                          type="password"
                          name="password"
                          class="form-control"
                          required
                          autocomplete="current-password"
                        >
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        Sign in
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
