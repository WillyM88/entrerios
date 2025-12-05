<div class="row">
    <div class="col-12 col-xl-10 mx-auto">
        <h3 class="mb-3 text-center">Today's Attendance</h3>

        <div class="row gy-4">
            <div class="col-12 col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Currently inside</h5>
                        <?php if ($inside && $inside->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Employee</th>
                                            <th>Check-in</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php while ($row = $inside->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                                            <td><?= htmlspecialchars($row['check_in']) ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No one is currently inside.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Completed sessions (today)</h5>
                        <?php if ($today && $today->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Employee</th>
                                            <th>In</th>
                                            <th>Out</th>
                                            <th>Hours</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php while ($row = $today->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                                            <td><?= htmlspecialchars($row['check_in']) ?></td>
                                            <td><?= htmlspecialchars($row['check_out']) ?></td>
                                            <td><?= number_format($row['hours_worked'], 2) ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No completed sessions today.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
