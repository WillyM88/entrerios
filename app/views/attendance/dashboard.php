<div class="row">
    <div class="col-12 col-lg-6 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3 text-center">
                    My Attendance
                </h5>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($openEntry): ?>
                    <p class="text-center">
                        You are currently <strong>checked in</strong> since
                        <strong><?= htmlspecialchars($openEntry['check_in']) ?></strong>.
                    </p>
                    <form method="post" class="d-grid gap-2">
                        <input type="hidden" name="action" value="check_out">
                        <button type="submit" class="btn btn-danger btn-lg">
                            Check Out
                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-center">
                        You are currently <strong>not checked in</strong>.
                    </p>
                    <form method="post" class="d-grid gap-2">
                        <input type="hidden" name="action" value="check_in">
                        <div class="mb-3">
                            <label class="form-label">Note (optional)</label>
                            <input
                              type="text"
                              name="note"
                              class="form-control"
                              placeholder="e.g. Morning shift"
                            >
                        </div>
                        <button type="submit" class="btn btn-success btn-lg">
                            Check In
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
